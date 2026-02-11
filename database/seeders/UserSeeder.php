<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@sembako.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'alamat' => 'Jl. Admin No. 123, Jakarta',
                'no_hp' => '08123456789',
            ]
        );

        // Kasir
        User::firstOrCreate(
            ['email' => 'kasir@sembako.com'],
            [
                'name' => 'Kasir Toko',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'alamat' => 'Jl. Kasir No. 456, Jakarta',
                'no_hp' => '08198765432',
            ]
        );

        // Pelanggan 1
        User::firstOrCreate(
            ['email' => 'pelanggan1@sembako.com'],
            [
                'name' => 'Pelanggan Satu',
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
                'alamat' => 'Jl. Pelanggan No. 789, Jakarta',
                'no_hp' => '08234567890',
            ]
        );

        // Pelanggan 2
        User::firstOrCreate(
            ['email' => 'pelanggan2@sembako.com'],
            [
                'name' => 'Pelanggan Dua',
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
                'alamat' => 'Jl. Pelanggan No. 321, Jakarta',
                'no_hp' => '08345678901',
            ]
        );
    }
}
