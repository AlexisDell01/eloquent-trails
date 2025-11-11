<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Phone;

class PhoneSeeder extends Seeder
{

    public function run(): void
    {
        
        Phone::create([
            'prefix' => 52,
            'phone_number' => 6182307926,
            'user_id' => 1,
        ]);
    

        Phone::create([
            'prefix' => 55,
            'phone_number' => 1865478921,
            'user_id' => 1
        ]);
     
    }
}
