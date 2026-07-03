<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UpsertCompanyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @var array<string, string>
     */
    private array $payload = [
        'name' => 'ТОВ Українська енергетична біржа',
        'edrpou' => '37027819',
        'address' => '01001, Україна, м. Київ, вул. Хрещатик, 44',
    ];

    public function test_creates_company_with_first_version(): void
    {
        $response = $this->postJson('/api/company', $this->payload);

        $company = Company::firstWhere('edrpou', '37027819');

        $response->assertOk()->assertExactJson([
            'status' => 'created',
            'company_id' => $company->id,
            'version' => 1,
        ]);

        $this->assertDatabaseHas('companies', $this->payload);
        $this->assertDatabaseHas('company_versions', $this->payload + [
            'company_id' => $company->id,
            'version_number' => 1,
        ]);
    }

    public function test_identical_data_is_duplicate_and_writes_nothing(): void
    {
        $this->postJson('/api/company', $this->payload);

        $response = $this->postJson('/api/company', $this->payload);

        $response->assertOk()->assertJson([
            'status' => 'duplicate',
            'version' => 1,
        ]);

        $this->assertDatabaseCount('companies', 1);
        $this->assertDatabaseCount('company_versions', 1);
    }

    public function test_changed_data_updates_company_and_records_new_version(): void
    {
        $this->postJson('/api/company', $this->payload);

        $changed = ['address' => '01001, Україна, м. Київ, вул. Хрещатик, 44, 4 поверх'] + $this->payload;
        $response = $this->postJson('/api/company', $changed);

        $response->assertOk()->assertJson([
            'status' => 'updated',
            'version' => 2,
        ]);

        $this->assertDatabaseCount('companies', 1);
        $this->assertDatabaseHas('companies', $changed);
        $this->assertDatabaseHas('company_versions', $changed + ['version_number' => 2]);
        // Перша версія зберігає старі дані.
        $this->assertDatabaseHas('company_versions', $this->payload + ['version_number' => 1]);
    }

    public function test_each_field_is_required(): void
    {
        foreach (['name', 'edrpou', 'address'] as $field) {
            $payload = $this->payload;
            unset($payload[$field]);

            $this->postJson('/api/company', $payload)
                ->assertUnprocessable()
                ->assertJsonValidationErrors($field);
        }

        $this->assertDatabaseCount('companies', 0);
    }

    public function test_rejects_name_longer_than_256_characters(): void
    {
        $this->postJson('/api/company', ['name' => Str::repeat('а', 257)] + $this->payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_rejects_edrpou_longer_than_10_characters(): void
    {
        $this->postJson('/api/company', ['edrpou' => '12345678901'] + $this->payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('edrpou');
    }

    public function test_returns_json_validation_error_without_accept_header(): void
    {
        $this->post('/api/company', [], ['Accept' => 'text/html'])
            ->assertUnprocessable()
            ->assertHeader('Content-Type', 'application/json');
    }
}
