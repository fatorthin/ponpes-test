<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin
        $admin = \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@ponpes.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Buat user ustadz
        $ustadz = \App\Models\User::create([
            'name' => 'Ustadz Ahmad',
            'email' => 'ustadz@ponpes.com',
            'password' => bcrypt('password'),
            'role' => 'ustadz',
            'is_active' => true,
        ]);

        // Buat user santri
        $santri = \App\Models\User::create([
            'name' => 'Santri Muhammad',
            'email' => 'santri@ponpes.com',
            'password' => bcrypt('password'),
            'role' => 'santri',
            'is_active' => true,
        ]);

        // Buat user orang tua
        $orangTua = \App\Models\User::create([
            'name' => 'Orang Tua',
            'email' => 'ortu@ponpes.com',
            'password' => bcrypt('password'),
            'role' => 'orang_tua',
            'is_active' => true,
        ]);
    }
}
