<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $cities = [
            ['id' => 1, 'name' => 'طرابلس'],
            ['id' => 2, 'name' => 'بنغازي'],
            ['id' => 3, 'name' => 'مصراتة'],
            ['id' => 4, 'name' => 'سبها'],
            ['id' => 5, 'name' => 'البيضاء'],
            ['id' => 6, 'name' => 'زليتن'],
            ['id' => 7, 'name' => 'غريان'],
            ['id' => 8, 'name' => 'الخمس'],
            ['id' => 9, 'name' => 'درنة'],
            ['id' => 10, 'name' => 'اجدابيا'],
        ];

        foreach ($cities as $c) {
            City::updateOrCreate(['id' => $c['id']], ['name' => $c['name']]);
        }
    }
}
