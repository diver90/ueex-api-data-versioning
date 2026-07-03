<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Seed companies with realistic version history:
     * every company gets version 1, some get an update with version 2.
     */
    public function run(): void
    {
        $ueex = Company::firstOrCreate(
            ['edrpou' => '37027819'],
            [
                'name' => 'ТОВ Українська енергетична біржа',
                'address' => '01001, Україна, м. Київ, вул. Хрещатик, 44',
            ]
        );

        if ($ueex->latestVersionNumber() === 0) {
            $ueex->recordVersion();
        }

        Company::factory()
            ->count(5)
            ->create()
            ->each(function (Company $company, int $index) {
                $company->recordVersion();

                // Половині компаній додаємо другу версію з оновленою адресою.
                if ($index % 2 === 0) {
                    $company->update(['address' => fake()->address()]);
                    $company->recordVersion();
                }
            });
    }
}
