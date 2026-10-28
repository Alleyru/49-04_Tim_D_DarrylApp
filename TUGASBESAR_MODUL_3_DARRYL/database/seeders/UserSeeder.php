<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@gudang.test',
            'password' => 'admin12345',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staf Gudang',
            'email' => 'staf@gudang.test',
            'password' => 'staf12345',
            'role' => 'user',
        ]);
    }
}
