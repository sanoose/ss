<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
      public function run(): void
    {
        // شركتان مربوطتان بمدينتين معرفاتهما 1 و 2
        $companies = [
            [
                'id' => 1,
                'name' => 'رحاب المدينة ',
                'manager_name' => 'مدير 1',
                'phone' => '0910000001',
                'email' => 'company1@example.com',
                'city_id' => 1,               // طرابلس
                'location' => 'طرابلس - السراج',
                'is_active' => 1,
                'company_logo' =>  "/logo/logo.png",
            ],
            [
                'id' => 2,
                'name' => 'الشركة الثانية  ',
                'manager_name' => 'مدير 2',
                'phone' => '0910000002',
                'email' => 'company2@example.com',
                'city_id' => 2,               // بنغازي
                'location' => 'بنغازي - الفويهات',
                'is_active' => 1,
                 'company_logo' =>  "/logo/logo.png",
            ],
        ];

        foreach ($companies as $co) {
            Company::updateOrCreate(['id' => $co['id']], $co);
        }
    }
}
