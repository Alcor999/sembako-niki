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
        // Seed Dummy Users
        $this->call(UserSeeder::class);
        
        // Seed Dummy Products
        $this->call(ProductSeeder::class);

        // Seed Dummy Suppliers
        $this->call(SupplierSeeder::class);
    }
}
