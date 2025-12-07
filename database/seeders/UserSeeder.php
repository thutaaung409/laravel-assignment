<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'mg mg',
            'email' => "mgmg@gmail.com",
            'password' => Hash::make('password'),
            'phone' => '09786543234',
            'gender'=> 'male'
        ]);
         User::create([
            'name' => 'may amay',
            'email' => "may@gmail.com",
            'password' => Hash::make('password'),
            'phone' => '09786543234',
            'gender'=> 'female'
         ]);
    }
}
