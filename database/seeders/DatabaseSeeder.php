<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Hash;
use Illuminate\Database\Seeder;
use Illuminate\Testing\Fluent\Concerns\Has;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'pengguna' => 'Admin',
            'password' => Hash::make('00000000'),
            'is_tugas' => false,
        ]);

         User::create([
            'nama' => 'sakhwa',
            'email' => 'sakhwa@gmail.com',
            'pengguna' => 'Admin',
            'password' => Hash::make('00000000'),
            'is_tugas' => false,
        ]);

         User::create([
            'nama' => 'afifah',
            'email' => 'afifah@gmail.com',
            'pengguna' => 'Mahasiswa',
            'password' => Hash::make('00000000'),
            'is_tugas' => false,
        ]);

         User::create([
            'nama' => 'budi',
            'email' => 'budi@gmail.com',
            'pengguna' => 'Mahasiswa',
            'password' => Hash::make('00000000'),
            'is_tugas' => false,
        ]);
    }
}
