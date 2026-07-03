<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanyVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasVersionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_version_model_class_follows_naming_convention(): void
    {
        $this->assertSame(CompanyVersion::class, (new Company)->versionModelClass());
    }

    public function test_latest_version_number_is_zero_without_versions(): void
    {
        $company = Company::factory()->create();

        $this->assertSame(0, $company->latestVersionNumber());
    }

    public function test_record_version_snapshots_versioned_attributes_and_increments_number(): void
    {
        $company = Company::factory()->create(['name' => 'ТОВ Тест']);

        $first = $company->recordVersion();
        $company->update(['name' => 'ТОВ Тест 2']);
        $second = $company->recordVersion();

        $this->assertSame(1, $first->version_number);
        $this->assertSame(2, $second->version_number);
        $this->assertSame('ТОВ Тест', $first->name);
        $this->assertSame('ТОВ Тест 2', $second->name);
        $this->assertSame(2, $company->latestVersionNumber());
        $this->assertCount(2, $company->versions);
    }

    public function test_has_changed_attributes_detects_differences(): void
    {
        $company = Company::factory()->create();
        $current = $company->only('name', 'edrpou', 'address');

        $this->assertFalse($company->hasChangedAttributes($current));
        $this->assertTrue($company->hasChangedAttributes(['name' => 'Інша назва'] + $current));
    }
}
