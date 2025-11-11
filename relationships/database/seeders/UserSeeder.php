<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        User::create([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example1.com',
            'password' => Hash::make('123456')
            ]);
            
        User::create([
            'id' => 2,
            'name' => 'Test User',
            'email' => 'test@example2.com',
            'password' => Hash::make('123456')
            ]);

        User::create([
            'id' => 3,
            'name' => 'Test User',
            'email' => 'test@example3.com',
            'password' => Hash::make('123456')
            ]);

    }

}