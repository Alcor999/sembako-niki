<?php

namespace Database\Seeders;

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
        $this->call(UserSeeder::class);

        $this->call(ProductSeeder::class);

        $this->call(SupplierSeeder::class);

        $this->call(PurchaseSeeder::class);

        $this->call(TransactionSeeder::class);

        $this->call(StokBarangSeeder::class);

        $this->call(ProductReviewSeeder::class);
    }
}
