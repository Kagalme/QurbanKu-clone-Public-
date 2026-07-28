<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@simqurban.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Panitia user
        User::factory()->create([
            'name' => 'Panitia Qurban',
            'email' => 'panitia@simqurban.com',
            'password' => bcrypt('password'),
            'role' => 'panitia',
        ]);

        // Petugas RW 01
        User::factory()->create([
            'name' => 'Petugas RW 01',
            'email' => 'petugas.rw01@simqurban.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'rw' => '01',
        ]);

        // Petugas RW 02
        User::factory()->create([
            'name' => 'Petugas RW 02',
            'email' => 'petugas.rw02@simqurban.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'rw' => '02',
        ]);

        // Petugas RW 03
        User::factory()->create([
            'name' => 'Petugas RW 03',
            'email' => 'petugas.rw03@simqurban.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'rw' => '03',
        ]);

        // Petugas RW 04
        User::factory()->create([
            'name' => 'Petugas RW 04',
            'email' => 'petugas.rw04@simqurban.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'rw' => '04',
        ]);
    }
}

