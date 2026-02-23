<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dumpPath = base_path('u160324411_sembako_db.sql');
        if (Schema::hasTable('products') && is_file($dumpPath)) {
            $handle = fopen($dumpPath, 'r');
            if ($handle !== false) {
                while (($line = fgets($handle)) !== false) {
                    $trimmedLine = ltrim($line);
                    if (! str_starts_with($trimmedLine, 'INSERT INTO `products`')) {
                        continue;
                    }

                    $statement = $trimmedLine;
                    while (! str_contains($statement, ';') && ($nextLine = fgets($handle)) !== false) {
                        $statement .= $nextLine;
                    }

                    $statement = str_replace('INSERT INTO `products`', 'INSERT IGNORE INTO `products`', $statement);
                    DB::unprepared($statement);
                }

                fclose($handle);
            }
        }

        $products = [
            // Beras & Makanan Pokok
            [
                'nama_produk' => 'Beras Premium 5kg',
                'kategori' => 'Beras & Makanan Pokok',
                'harga' => 65000,
                'stok' => 50,
                'satuan' => 'kg',
                'deskripsi' => 'Beras premium berkualitas tinggi',
                'gambar' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['nama_produk' => $product['nama_produk']], $product);
        }

        DB::table('products')
            ->whereIn('satuan', ['gr', 'gram', 'Gram', 'GRAM'])
            ->update(['satuan' => 'pcs']);
    }
}
