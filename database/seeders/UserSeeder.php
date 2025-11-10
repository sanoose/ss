<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
 
  
            $super = User::updateOrCreate(
            ['email' => 's'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('1'), // غيّرها في الإنتاج
                'phone' => '0911111111',
                'location' => 'المقر الرئيسي',
                'added_by' => null,
                'block' => 2,                // 2: not block
                'user_level' => 1,           // 1: super admin
                'company_id' => 1 ,        // لا يتبع شركة
            
                       'profile_photo_path' =>  'images/male.png' ,  
            ]
        );

        // 2) أدمن شركة يتبع company_id = 1
        User::updateOrCreate(
            ['email' => 's1'],
            [
                'name' => 'Company Admin 1',
                'password' => Hash::make('1'), // غيّرها
                'phone' => '0912222222',
                'location' => 'فرع الشركة 1',
                'added_by' => $super->id,   // أنشأه السوبر
                'block' => 2,               // غير محظور
                'user_level' => 3,          // 3: company_admin
                'company_id' => 2 ,
     
               'profile_photo_path' =>  'images/male.png' ,  
            ]
        );

 
    }
}
