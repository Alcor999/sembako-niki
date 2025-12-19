<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
            [
                'nama_produk' => 'Mie Instan Indomie',
                'kategori' => 'Makanan Instan',
                'harga' => 3000,
                'stok' => 100,
                'satuan' => 'pcs',
                'deskripsi' => 'Mie instan rasa Ayam Bawang',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Minyak Goreng Bimoli 2L',
                'kategori' => 'Minyak & Lemak',
                'harga' => 35000,
                'stok' => 75,
                'satuan' => 'liter',
                'deskripsi' => 'Minyak goreng berkualitas',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Gula Pasir 1kg',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 15000,
                'stok' => 80,
                'satuan' => 'kg',
                'deskripsi' => 'Gula pasir putih kristal',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Garam Halus 1kg',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 5000,
                'stok' => 90,
                'satuan' => 'kg',
                'deskripsi' => 'Garam halus untuk masakan',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Bawang Merah 1kg',
                'kategori' => 'Sayuran',
                'harga' => 25000,
                'stok' => 60,
                'satuan' => 'kg',
                'deskripsi' => 'Bawang merah segar',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Bawang Putih 250gr',
                'kategori' => 'Sayuran',
                'harga' => 15000,
                'stok' => 70,
                'satuan' => 'gr',
                'deskripsi' => 'Bawang putih kualitas baik',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Telur Ayam Ras 1kg',
                'kategori' => 'Protein Hewani',
                'harga' => 28000,
                'stok' => 100,
                'satuan' => 'kg',
                'deskripsi' => 'Telur ayam ras segar',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Ayam Potong 1kg',
                'kategori' => 'Protein Hewani',
                'harga' => 45000,
                'stok' => 50,
                'satuan' => 'kg',
                'deskripsi' => 'Ayam potong segar',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Kecap Manis Bango 600ml',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 18000,
                'stok' => 80,
                'satuan' => 'botol',
                'deskripsi' => 'Kecap manis Bango',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Kecap Asin 200ml',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 8000,
                'stok' => 85,
                'satuan' => 'botol',
                'deskripsi' => 'Kecap asin',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Sambal ABC Extra Pedas',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 7000,
                'stok' => 90,
                'satuan' => 'botol',
                'deskripsi' => 'Sambal ABC extra pedas',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Mie Sedap Goreng',
                'kategori' => 'Makanan Instan',
                'harga' => 3500,
                'stok' => 95,
                'satuan' => 'pcs',
                'deskripsi' => 'Mie sedap goreng',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Susu UHT Frisian Flag',
                'kategori' => 'Susu & Minuman',
                'harga' => 12000,
                'stok' => 100,
                'satuan' => 'pcs',
                'deskripsi' => 'Susu UHT rasa cokelat',
                'gambar' => null,
            ],
            [
                'nama_produk' => 'Air Mineral Aqua 1,5L',
                'kategori' => 'Minuman',
                'harga' => 5000,
                'stok' => 200,
                'satuan' => 'botol',
                'deskripsi' => 'Air mineral Aqua',
                'gambar' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
