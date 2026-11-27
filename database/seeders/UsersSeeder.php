<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UsersSeeder extends Seeder

{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Ademin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        for ($i = 1; $i <= 15; $i++) {

        User::create([

        'name' => 'Penonton'. $i,

        'email' => 'penonton'. $i. '@gmail.com',

        'password' => Hash::make('password123'),

        'role' => 'penonton',

        ]);

        }
    }
}
