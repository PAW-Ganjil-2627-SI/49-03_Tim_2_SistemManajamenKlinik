<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@klinik.com'],
            ['name' => 'Admin Klinik', 'password' => 'password123', 'role' => 'admin']
        );

        User::updateOrCreate(
             ['email' => 'petugas@klinik.com'],
             ['name' => 'Petugas Klinik', 'password' => 'DemoPetugas#Klinik5', 'role' => 'petugas']
        );
    }
}