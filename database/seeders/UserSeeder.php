<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sembako.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'alamat' => 'Jl. Admin No. 123, Jakarta',
            'no_hp' => '08123456789',
        ]);

        // Kasir
        User::create([
            'name' => 'Kasir Toko',
            'email' => 'kasir@sembako.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'alamat' => 'Jl. Kasir No. 456, Jakarta',
            'no_hp' => '08198765432',
        ]);

        // Pelanggan 1
        User::create([
            'name' => 'Pelanggan Satu',
            'email' => 'pelanggan1@sembako.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'alamat' => 'Jl. Pelanggan No. 789, Jakarta',
            'no_hp' => '08234567890',
        ]);

        // Pelanggan 2
        User::create([
            'name' => 'Pelanggan Dua',
            'email' => 'pelanggan2@sembako.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'alamat' => 'Jl. Pelanggan No. 321, Jakarta',
            'no_hp' => '08345678901',
        ]);
    }
}
