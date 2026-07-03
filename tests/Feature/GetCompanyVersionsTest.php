<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetCompanyVersionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_all_versions_ordered_by_version_number(): void
    {
        $company = Company::factory()->create(['edrpou' => '37027819']);
        $company->recordVersion();
        $company->update(['address' => 'нова адреса']);
        $company->recordVersion();

        $response = $this->getJson('/api/company/37027819/versions');

        $response->assertOk()->assertJsonCount(2);

        $versions = $response->json();
        $this->assertSame(1, $versions[0]['version_number']);
        $this->assertSame(2, $versions[1]['version_number']);
        $this->assertSame('нова адреса', $versions[1]['address']);

        foreach (['version_number', 'name', 'edrpou', 'address', 'created_at'] as $key) {
            $this->assertArrayHasKey($key, $versions[0]);
        }
    }

    public function test_returns_404_for_unknown_edrpou(): void
    {
        $this->getJson('/api/company/00000000/versions')->assertNotFound();
    }

    public function test_returns_404_for_edrpou_longer_than_10_characters(): void
    {
        Company::factory()->create(['edrpou' => '37027819']);

        $this->getJson('/api/company/12345678901/versions')->assertNotFound();
    }
}
