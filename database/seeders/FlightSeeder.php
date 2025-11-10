<?php

namespace Database\Seeders;

use App\Models\Flight;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                       $company_id = 1;
        $user_id = 1;  
        // === الرحلات ===
        $flights = [
            [
                'depart_at' => now()->addDays(3)->setTime(8, 0),
                'from_airport' => 'مطار معيتيقة الدولي',
                'to_airport' => 'مطار الملك عبدالعزيز جدة',
                'phone' => '+218911234567',
            ],
            [
                'depart_at' => now()->addDays(5)->setTime(9, 30),
                'from_airport' => 'مطار بنينة بنغازي',
                'to_airport' => 'مطار الأمير محمد بن عبدالعزيز المدينة',
                'phone' => '+218912345678',
            ],
            [
                'depart_at' => now()->addDays(7)->setTime(7, 15),
                'from_airport' => 'مطار سبها الدولي',
                'to_airport' => 'مطار جدة',
                'phone' => '+218913456789',
            ],
            [
                'depart_at' => now()->addDays(9)->setTime(10, 0),
                'from_airport' => 'مطار معيتيقة الدولي',
                'to_airport' => 'مطار المدينة المنورة',
                'phone' => '+218914567890',
            ],
            [
                'depart_at' => now()->addDays(12)->setTime(6, 45),
                'from_airport' => 'مطار بنغازي الدولي',
                'to_airport' => 'مطار جدة',
                'phone' => '+218915678901',
            ],
        ];

        foreach ($flights as $flight) {
            Flight::create(array_merge($flight, [
                'company_id' => $company_id,
                'user_id' => $user_id,
                'is_active' => 1,
            ]));
        }
    }
}
