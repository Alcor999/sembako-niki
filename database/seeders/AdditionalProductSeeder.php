<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdditionalProductSeeder extends Seeder
{
    /**
     * Tambahan data produk sembako untuk demo.
     */
    public function run(): void
    {
        $products = [
            // Beras & Makanan Pokok
            [
                'nama_produk' => 'Beras IR64 10kg',
                'kategori' => 'Beras & Makanan Pokok',
                'harga' => 120000,
                'stok' => 35,
                'satuan' => 'karung',
                'deskripsi' => 'Beras IR64 kualitas super, cocok untuk konsumsi sehari-hari',
            ],
            [
                'nama_produk' => 'Beras Pandan Wangi 5kg',
                'kategori' => 'Beras & Makanan Pokok',
                'harga' => 75000,
                'stok' => 28,
                'satuan' => 'kg',
                'deskripsi' => 'Beras pandan wangi aroma harum alami',
            ],
            [
                'nama_produk' => 'Tepung Terigu Segitiga Biru 1kg',
                'kategori' => 'Beras & Makanan Pokok',
                'harga' => 12000,
                'stok' => 65,
                'satuan' => 'kg',
                'deskripsi' => 'Tepung terigu serbaguna untuk kue dan gorengan',
            ],
            [
                'nama_produk' => 'Tepung Beras Rose Brand 500gr',
                'kategori' => 'Beras & Makanan Pokok',
                'harga' => 8500,
                'stok' => 45,
                'satuan' => 'pcs',
                'deskripsi' => 'Tepung beras untuk membuat kue tradisional',
            ],

            // Minyak & Lemak
            [
                'nama_produk' => 'Minyak Goreng Tropical 1L',
                'kategori' => 'Minyak & Lemak',
                'harga' => 18000,
                'stok' => 85,
                'satuan' => 'liter',
                'deskripsi' => 'Minyak goreng kelapa sawit berkualitas',
            ],
            [
                'nama_produk' => 'Minyak Goreng Sania 2L',
                'kategori' => 'Minyak & Lemak',
                'harga' => 32000,
                'stok' => 55,
                'satuan' => 'liter',
                'deskripsi' => 'Minyak goreng 2x penyaringan',
            ],
            [
                'nama_produk' => 'Mentega Blue Band 200gr',
                'kategori' => 'Minyak & Lemak',
                'harga' => 15000,
                'stok' => 40,
                'satuan' => 'pcs',
                'deskripsi' => 'Margarin untuk olesan roti dan kue',
            ],

            // Bumbu & Penyedap
            [
                'nama_produk' => 'Royco Penyedap Rasa 230gr',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 8500,
                'stok' => 75,
                'satuan' => 'pcs',
                'deskripsi' => 'Penyedap rasa ayam untuk masakan lezat',
            ],
            [
                'nama_produk' => 'Masako Sapi 250gr',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 12000,
                'stok' => 60,
                'satuan' => 'pcs',
                'deskripsi' => 'Penyedap rasa sapi asli',
            ],
            [
                'nama_produk' => 'Lada Putih Bubuk 50gr',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 15000,
                'stok' => 50,
                'satuan' => 'pcs',
                'deskripsi' => 'Lada putih bubuk untuk masakan',
            ],
            [
                'nama_produk' => 'Merica Bubuk Cap Jempol 40gr',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 5500,
                'stok' => 65,
                'satuan' => 'pcs',
                'deskripsi' => 'Merica bubuk wangi dan pedas',
            ],
            [
                'nama_produk' => 'Ketumbar Bubuk 50gr',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 4000,
                'stok' => 55,
                'satuan' => 'pcs',
                'deskripsi' => 'Ketumbar bubuk untuk bumbu masak',
            ],
            [
                'nama_produk' => 'Saus Tiram Lee Kum Kee 255gr',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 28000,
                'stok' => 35,
                'satuan' => 'botol',
                'deskripsi' => 'Saus tiram premium untuk tumisan',
            ],
            [
                'nama_produk' => 'Saus Tomat ABC 335ml',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 12000,
                'stok' => 70,
                'satuan' => 'botol',
                'deskripsi' => 'Saus tomat untuk gorengan dan mie',
            ],
            [
                'nama_produk' => 'Cuka Makan 650ml',
                'kategori' => 'Bumbu & Penyedap',
                'harga' => 8000,
                'stok' => 45,
                'satuan' => 'botol',
                'deskripsi' => 'Cuka makan untuk acar dan masakan asam',
            ],

            // Makanan Instan
            [
                'nama_produk' => 'Sarimi Rasa Ayam Bawang',
                'kategori' => 'Makanan Instan',
                'harga' => 2500,
                'stok' => 120,
                'satuan' => 'pcs',
                'deskripsi' => 'Mie instan ekonomis',
            ],
            [
                'nama_produk' => 'Pop Mie Goreng',
                'kategori' => 'Makanan Instan',
                'harga' => 5500,
                'stok' => 80,
                'satuan' => 'pcs',
                'deskripsi' => 'Mie cup praktis siap saji',
            ],
            [
                'nama_produk' => 'Sarden ABC 155gr',
                'kategori' => 'Makanan Instan',
                'harga' => 13500,
                'stok' => 55,
                'satuan' => 'kaleng',
                'deskripsi' => 'Ikan sarden dalam saus tomat',
            ],
            [
                'nama_produk' => 'Kornet Pronas 198gr',
                'kategori' => 'Makanan Instan',
                'harga' => 28000,
                'stok' => 30,
                'satuan' => 'kaleng',
                'deskripsi' => 'Kornet sapi siap saji',
            ],

            // Susu & Minuman
            [
                'nama_produk' => 'Susu Kental Manis Frisian Flag 370gr',
                'kategori' => 'Susu & Minuman',
                'harga' => 12500,
                'stok' => 65,
                'satuan' => 'kaleng',
                'deskripsi' => 'Susu kental manis untuk minuman dan kue',
            ],
            [
                'nama_produk' => 'Susu Bubuk Dancow 400gr',
                'kategori' => 'Susu & Minuman',
                'harga' => 48000,
                'stok' => 25,
                'satuan' => 'kotak',
                'deskripsi' => 'Susu bubuk bergizi untuk keluarga',
            ],
            [
                'nama_produk' => 'Teh Celup SariWangi isi 25',
                'kategori' => 'Susu & Minuman',
                'harga' => 6500,
                'stok' => 90,
                'satuan' => 'kotak',
                'deskripsi' => 'Teh celup aroma melati',
            ],
            [
                'nama_produk' => 'Kopi Kapal Api Special 165gr',
                'kategori' => 'Susu & Minuman',
                'harga' => 18000,
                'stok' => 55,
                'satuan' => 'pcs',
                'deskripsi' => 'Kopi bubuk asli pilihan',
            ],
            [
                'nama_produk' => 'Sirup Marjan Cocopandan 460ml',
                'kategori' => 'Susu & Minuman',
                'harga' => 22000,
                'stok' => 40,
                'satuan' => 'botol',
                'deskripsi' => 'Sirup rasa cocopandan untuk es',
            ],

            // Minuman
            [
                'nama_produk' => 'Teh Botol Sosro 450ml',
                'kategori' => 'Minuman',
                'harga' => 5000,
                'stok' => 100,
                'satuan' => 'botol',
                'deskripsi' => 'Teh manis botol siap minum',
            ],
            [
                'nama_produk' => 'Coca Cola 390ml',
                'kategori' => 'Minuman',
                'harga' => 6000,
                'stok' => 80,
                'satuan' => 'botol',
                'deskripsi' => 'Minuman bersoda menyegarkan',
            ],
            [
                'nama_produk' => 'Sprite 390ml',
                'kategori' => 'Minuman',
                'harga' => 6000,
                'stok' => 75,
                'satuan' => 'botol',
                'deskripsi' => 'Minuman soda lemon lime',
            ],
            [
                'nama_produk' => 'Pocari Sweat 500ml',
                'kategori' => 'Minuman',
                'harga' => 8500,
                'stok' => 60,
                'satuan' => 'botol',
                'deskripsi' => 'Minuman isotonik pengganti ion',
            ],

            // Sayuran (kering/olahan)
            [
                'nama_produk' => 'Kentang 1kg',
                'kategori' => 'Sayuran',
                'harga' => 18000,
                'stok' => 50,
                'satuan' => 'kg',
                'deskripsi' => 'Kentang segar untuk goreng dan sup',
            ],
            [
                'nama_produk' => 'Wortel 500gr',
                'kategori' => 'Sayuran',
                'harga' => 8000,
                'stok' => 45,
                'satuan' => 'pcs',
                'deskripsi' => 'Wortel segar berkualitas',
            ],
            [
                'nama_produk' => 'Cabai Merah 250gr',
                'kategori' => 'Sayuran',
                'harga' => 15000,
                'stok' => 35,
                'satuan' => 'pcs',
                'deskripsi' => 'Cabai merah segar pedas',
            ],
            [
                'nama_produk' => 'Cabai Rawit 100gr',
                'kategori' => 'Sayuran',
                'harga' => 8000,
                'stok' => 40,
                'satuan' => 'pcs',
                'deskripsi' => 'Cabai rawit extra pedas',
            ],

            // Protein Hewani
            [
                'nama_produk' => 'Ikan Teri Medan 250gr',
                'kategori' => 'Protein Hewani',
                'harga' => 35000,
                'stok' => 25,
                'satuan' => 'pcs',
                'deskripsi' => 'Ikan teri kering asin',
            ],
            [
                'nama_produk' => 'Ebi Kering 100gr',
                'kategori' => 'Protein Hewani',
                'harga' => 25000,
                'stok' => 30,
                'satuan' => 'pcs',
                'deskripsi' => 'Udang kering untuk bumbu masak',
            ],
            [
                'nama_produk' => 'Bakso Sapi 500gr',
                'kategori' => 'Protein Hewani',
                'harga' => 38000,
                'stok' => 20,
                'satuan' => 'pcs',
                'deskripsi' => 'Bakso sapi siap masak',
            ],
            [
                'nama_produk' => 'Sosis Ayam So Nice isi 10',
                'kategori' => 'Protein Hewani',
                'harga' => 22000,
                'stok' => 35,
                'satuan' => 'pcs',
                'deskripsi' => 'Sosis ayam siap goreng',
            ],
            [
                'nama_produk' => 'Nugget Fiesta 500gr',
                'kategori' => 'Protein Hewani',
                'harga' => 42000,
                'stok' => 25,
                'satuan' => 'pcs',
                'deskripsi' => 'Nugget ayam beku siap goreng',
            ],

            // Kebutuhan Dapur
            [
                'nama_produk' => 'Sabun Cuci Piring Sunlight 800ml',
                'kategori' => 'Kebutuhan Dapur',
                'harga' => 18000,
                'stok' => 60,
                'satuan' => 'botol',
                'deskripsi' => 'Sabun cuci piring anti bakteri',
            ],
            [
                'nama_produk' => 'Spons Cuci Piring 3in1',
                'kategori' => 'Kebutuhan Dapur',
                'harga' => 5000,
                'stok' => 80,
                'satuan' => 'pcs',
                'deskripsi' => 'Spons cuci piring serbaguna',
            ],
            [
                'nama_produk' => 'Plastik Wrap 30m',
                'kategori' => 'Kebutuhan Dapur',
                'harga' => 12000,
                'stok' => 45,
                'satuan' => 'roll',
                'deskripsi' => 'Plastik pembungkus makanan',
            ],
            [
                'nama_produk' => 'Aluminium Foil 8m',
                'kategori' => 'Kebutuhan Dapur',
                'harga' => 15000,
                'stok' => 35,
                'satuan' => 'roll',
                'deskripsi' => 'Aluminium foil untuk memanggang',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        DB::table('products')
            ->whereIn('satuan', ['gr', 'gram', 'Gram', 'GRAM'])
            ->update(['satuan' => 'pcs']);
    }
}
