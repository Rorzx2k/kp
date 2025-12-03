<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Ms.x',
            'email' => 'apoteker@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'apoteker',
        ]);

        User::create([
            'name' => 'Mr.x',
            'email' => 'pegawai@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Daniel',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]);
    }
}
