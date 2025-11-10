<?php

namespace Database\Seeders;

use App\Models\Hotel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
              $company_id = 1;
        $user_id = 1;  

        // === الفنادق ===
        $hotels = [
            [
                'name' => 'فندق الإيمان رويال',
                'city' => 1, // مكة
                'stars' => 5,
                'distance_meters' => '300 متر من الحرم',
                'nearest_landmark' => 'بوابة الملك عبدالعزيز',
                'map_url' => 'https://maps.app.goo.gl/abcd1234',
            ],
            [
                'name' => 'فندق دار الإيمان إنتركونتننتال',
                'city' => 1,
                'stars' => 4,
                'distance_meters' => '450 متر من الحرم',
                'nearest_landmark' => 'شارع أجياد',
                'map_url' => 'https://maps.app.goo.gl/efgh5678',
            ],
            [
                'name' => 'فندق ميلينيوم العقيق',
                'city' => 2, // المدينة
                'stars' => 5,
                'distance_meters' => '150 متر من المسجد النبوي',
                'nearest_landmark' => 'بوابة عمر بن الخطاب',
                'map_url' => 'https://maps.app.goo.gl/hijk9012',
            ],
            [
                'name' => 'فندق أنوار المدينة موفنبيك',
                'city' => 2,
                'stars' => 4,
                'distance_meters' => '250 متر من المسجد النبوي',
                'nearest_landmark' => 'سوق التمور المركزي',
                'map_url' => 'https://maps.app.goo.gl/lmno3456',
            ],
            [
                'name' => 'فندق الشهداء',
                'city' => 1,
                'stars' => 3,
                'distance_meters' => '600 متر من الحرم',
                'nearest_landmark' => 'حي العزيزية',
                'map_url' => 'https://maps.app.goo.gl/pqrs7890',
            ],
        ];

        foreach ($hotels as $hotel) {
            Hotel::create(array_merge($hotel, [
                'company_id' => $company_id,
                'user_id' => $user_id,
            ]));
        }

    }
}
