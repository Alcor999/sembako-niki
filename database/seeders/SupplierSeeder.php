<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplierSeeds = [
            [
                'supplier' => [
                    'nama_supplier' => 'Wings',
                    'kontak' => '0812-1111-2222',
                    'alamat' => 'Jl. Industri Raya No. 12',
                    'kota' => 'Jakarta',
                    'email' => 'sales@wings.example',
                    'bank_account' => 'BCA 1010101010',
                    'keterangan' => 'Supplier produk kebutuhan rumah tangga dan makanan instan',
                ],
                'products' => [
                    ['nama_produk' => 'Mie Sedap Goreng', 'hpp' => 2900, 'min_order' => 20, 'delivery_days' => 2],
                    ['nama_produk' => 'Mie Sedaap Soto', 'hpp' => 2900, 'min_order' => 20, 'delivery_days' => 2],
                    ['nama_produk' => 'So Klin Detergent 800gr', 'hpp' => 16500, 'min_order' => 10, 'delivery_days' => 3],
                    ['nama_produk' => 'Daia Detergent 900gr', 'hpp' => 16000, 'min_order' => 10, 'delivery_days' => 3],
                    ['nama_produk' => 'GIV Sabun Mandi 3pcs', 'hpp' => 9800, 'min_order' => 12, 'delivery_days' => 3],
                    ['nama_produk' => 'Floridina Orange 360ml', 'hpp' => 3600, 'min_order' => 24, 'delivery_days' => 2],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'Indomarco',
                    'kontak' => '0813-3333-4444',
                    'alamat' => 'Jl. Distributor Utama No. 88',
                    'kota' => 'Jakarta',
                    'email' => 'order@indomarco.example',
                    'bank_account' => 'Mandiri 2020202020',
                    'keterangan' => 'Supplier distributor produk FMCG dan kebutuhan toko',
                ],
                'products' => [
                    ['nama_produk' => 'Mie Instan Indomie', 'hpp' => 2400, 'min_order' => 40, 'delivery_days' => 1],
                    ['nama_produk' => 'Indomie Goreng', 'hpp' => 2550, 'min_order' => 40, 'delivery_days' => 1],
                    ['nama_produk' => 'Indomie Kari Ayam', 'hpp' => 2550, 'min_order' => 40, 'delivery_days' => 1],
                    ['nama_produk' => 'Pop Mie Ayam Bawang', 'hpp' => 5200, 'min_order' => 24, 'delivery_days' => 2],
                    ['nama_produk' => 'Chitato Sapi Panggang 68gr', 'hpp' => 9800, 'min_order' => 20, 'delivery_days' => 2],
                    ['nama_produk' => 'Minyak Goreng Pouch 1L', 'hpp' => 15500, 'min_order' => 12, 'delivery_days' => 2],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'Mayora',
                    'kontak' => '0813-7777-8888',
                    'alamat' => 'Jl. Raya Pabrik No. 5',
                    'kota' => 'Tangerang',
                    'email' => 'cs@mayora.example',
                    'bank_account' => 'BNI 3030303030',
                    'keterangan' => 'Supplier snack, biskuit, dan minuman kemasan',
                ],
                'products' => [
                    ['nama_produk' => 'Kopiko Coffee Candy 150gr', 'hpp' => 11800, 'min_order' => 12, 'delivery_days' => 2],
                    ['nama_produk' => 'Roma Malkist 135gr', 'hpp' => 9800, 'min_order' => 12, 'delivery_days' => 2],
                    ['nama_produk' => 'Beng Beng 25gr', 'hpp' => 2400, 'min_order' => 30, 'delivery_days' => 2],
                    ['nama_produk' => 'Energen Cokelat 10 sachet', 'hpp' => 21500, 'min_order' => 10, 'delivery_days' => 3],
                    ['nama_produk' => 'Le Minerale 600ml', 'hpp' => 2700, 'min_order' => 24, 'delivery_days' => 1],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'Unilever',
                    'kontak' => '0812-9999-0000',
                    'alamat' => 'Jl. Jenderal Sudirman No. 200',
                    'kota' => 'Jakarta',
                    'email' => 'sales@unilever.example',
                    'bank_account' => 'BRI 4040404040',
                    'keterangan' => 'Supplier produk perawatan diri, rumah tangga, dan bumbu',
                ],
                'products' => [
                    ['nama_produk' => 'Rinso Detergent 900gr', 'hpp' => 19500, 'min_order' => 10, 'delivery_days' => 3],
                    ['nama_produk' => 'Sunlight Lemon 750ml', 'hpp' => 13500, 'min_order' => 12, 'delivery_days' => 2],
                    ['nama_produk' => 'Lifebuoy Sabun Mandi 110gr', 'hpp' => 3600, 'min_order' => 48, 'delivery_days' => 2],
                    ['nama_produk' => 'Pepsodent Pasta Gigi 225gr', 'hpp' => 15000, 'min_order' => 12, 'delivery_days' => 3],
                    ['nama_produk' => 'Royco Kaldu Ayam 230gr', 'hpp' => 13500, 'min_order' => 12, 'delivery_days' => 2],
                    ['nama_produk' => 'Kecap Manis Bango 600ml', 'hpp' => 14800, 'min_order' => 12, 'delivery_days' => 2],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'Arif Sales',
                    'kontak' => '0857-1111-2222',
                    'alamat' => 'Jl. Pasar Pagi No. 17',
                    'kota' => 'Semarang',
                    'email' => 'arif.sales@example.com',
                    'bank_account' => 'BCA 5050505050',
                    'keterangan' => 'Supplier harian untuk produk segar dan titipan pasar',
                ],
                'products' => [
                    ['nama_produk' => 'Telur Ayam Kampung 1kg', 'hpp' => 35500, 'min_order' => 5, 'delivery_days' => 1],
                    ['nama_produk' => 'Tahu Putih 10 pcs', 'hpp' => 9000, 'min_order' => 5, 'delivery_days' => 1],
                    ['nama_produk' => 'Tempe Bungkus 5 pcs', 'hpp' => 7500, 'min_order' => 5, 'delivery_days' => 1],
                    ['nama_produk' => 'Bawang Bombay 500gr', 'hpp' => 14500, 'min_order' => 6, 'delivery_days' => 1],
                    ['nama_produk' => 'Cabe Rawit Merah 250gr', 'hpp' => 12500, 'min_order' => 6, 'delivery_days' => 1],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'Daffa Group',
                    'kontak' => '0819-2222-3333',
                    'alamat' => 'Jl. Gudang Utama No. 9',
                    'kota' => 'Surabaya',
                    'email' => 'daffa.group@example.com',
                    'bank_account' => 'Mandiri 6060606060',
                    'keterangan' => 'Supplier kebutuhan pokok (beras, gula, tepung, minyak)',
                ],
                'products' => [
                    ['nama_produk' => 'Beras Medium 10kg', 'hpp' => 118000, 'min_order' => 2, 'delivery_days' => 3],
                    ['nama_produk' => 'Beras Premium 5kg', 'hpp' => 56000, 'min_order' => 4, 'delivery_days' => 3],
                    ['nama_produk' => 'Gula Pasir 1kg', 'hpp' => 12800, 'min_order' => 10, 'delivery_days' => 2],
                    ['nama_produk' => 'Tepung Terigu 1kg', 'hpp' => 10800, 'min_order' => 10, 'delivery_days' => 2],
                    ['nama_produk' => 'Minyak Goreng Pouch 1L', 'hpp' => 15000, 'min_order' => 12, 'delivery_days' => 2],
                    ['nama_produk' => 'Garam Beryodium 500gr', 'hpp' => 3500, 'min_order' => 12, 'delivery_days' => 2],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'ALJ Group',
                    'kontak' => '0818-4444-5555',
                    'alamat' => 'Jl. Logistik Sentral No. 21',
                    'kota' => 'Yogyakarta',
                    'email' => 'order@aljgroup.example',
                    'bank_account' => 'BNI 7070707070',
                    'keterangan' => 'Supplier kebutuhan toko (minuman, tisu, dan kebutuhan dapur)',
                ],
                'products' => [
                    ['nama_produk' => 'Air Mineral Galon 19L', 'hpp' => 17500, 'min_order' => 6, 'delivery_days' => 2],
                    ['nama_produk' => 'Teh Celup 25 pcs', 'hpp' => 8500, 'min_order' => 12, 'delivery_days' => 2],
                    ['nama_produk' => 'Kopi Bubuk 250gr', 'hpp' => 14200, 'min_order' => 10, 'delivery_days' => 2],
                    ['nama_produk' => 'Tisu Gulung 10 roll', 'hpp' => 23500, 'min_order' => 6, 'delivery_days' => 3],
                    ['nama_produk' => 'Gas LPG 3kg', 'hpp' => 18500, 'min_order' => 2, 'delivery_days' => 3],
                ],
            ],
            [
                'supplier' => [
                    'nama_supplier' => 'Tk. Joni Blora',
                    'kontak' => '0852-6666-7777',
                    'alamat' => 'Jl. Pemuda No. 3',
                    'kota' => 'Blora',
                    'email' => 'tk.joni.blora@example.com',
                    'bank_account' => 'BRI 8080808080',
                    'keterangan' => 'Supplier lokal Blora untuk kebutuhan harian dan jajanan',
                ],
                'products' => [
                    ['nama_produk' => 'Kerupuk Udang 250gr', 'hpp' => 11800, 'min_order' => 10, 'delivery_days' => 2],
                    ['nama_produk' => 'Beras Ramos 5kg', 'hpp' => 63500, 'min_order' => 4, 'delivery_days' => 2],
                    ['nama_produk' => 'Gula Merah 1kg', 'hpp' => 23500, 'min_order' => 6, 'delivery_days' => 2],
                    ['nama_produk' => 'Kacang Tanah 500gr', 'hpp' => 15500, 'min_order' => 6, 'delivery_days' => 2],
                    ['nama_produk' => 'Minyak Kelapa 1L', 'hpp' => 18500, 'min_order' => 6, 'delivery_days' => 2],
                ],
            ],
        ];

        foreach ($supplierSeeds as $seed) {
            $supplier = Supplier::firstOrCreate(
                ['nama_supplier' => $seed['supplier']['nama_supplier']],
                $seed['supplier']
            );

            foreach ($seed['products'] as $productSeed) {
                $product = Product::where('nama_produk', $productSeed['nama_produk'])->first();
                if (! $product) {
                    continue;
                }

                $alreadyAttached = $supplier->products()
                    ->where('products.id', $product->id)
                    ->exists();

                if ($alreadyAttached) {
                    continue;
                }

                $supplier->products()->attach($product->id, [
                    'hpp' => $productSeed['hpp'],
                    'min_order' => $productSeed['min_order'],
                    'delivery_days' => $productSeed['delivery_days'],
                ]);
            }

            $minProductsPerSupplier = 12;
            $currentCount = $supplier->products()->count();

            if ($currentCount >= $minProductsPerSupplier) {
                continue;
            }

            $needed = $minProductsPerSupplier - $currentCount;
            $candidates = Product::query()
                ->whereDoesntHave('suppliers', function ($query) use ($supplier) {
                    $query->where('suppliers.id', $supplier->id);
                })
                ->orderBy('id')
                ->limit($needed)
                ->get();

            foreach ($candidates as $i => $product) {
                $hppMultiplier = 0.65 + (($i % 6) * 0.02);
                $hpp = round(max(1000, ((float) $product->harga) * $hppMultiplier), 2);
                $minOrder = 5 + ($i % 10);
                $deliveryDays = 1 + (($i + (int) $supplier->id) % 5);

                $supplier->products()->attach($product->id, [
                    'hpp' => $hpp,
                    'min_order' => $minOrder,
                    'delivery_days' => $deliveryDays,
                ]);
            }
        }
    }
}
