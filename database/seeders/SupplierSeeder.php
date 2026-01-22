<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\SupplierProduct;
use App\Models\Product;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat 3 supplier
        $suppliers = [
            [
                'nama_supplier' => 'PT Mitra Logistik Indonesia',
                'kontak' => '0812-3456-7890',
                'alamat' => 'Jl. Gatot Subroto No. 456',
                'kota' => 'Jakarta',
                'email' => 'mitralogistik@gmail.com',
                'bank_account' => 'BCA 1234567890',
                'keterangan' => 'Supplier utama untuk produk makanan',
            ],
            [
                'nama_supplier' => 'CV Berkah Bersama',
                'kontak' => '0852-9876-5432',
                'alamat' => 'Jl. Ahmad Yani No. 123',
                'kota' => 'Surabaya',
                'email' => 'berkahbersama@yahoo.com',
                'bank_account' => 'Mandiri 9876543210',
                'keterangan' => 'Supplier minuman dan snack',
            ],
            [
                'nama_supplier' => 'Toko Sembako Maju',
                'kontak' => '0821-5555-6666',
                'alamat' => 'Jl. Diponegoro No. 789',
                'kota' => 'Bandung',
                'email' => 'sembakumaju@gmail.com',
                'bank_account' => 'BNI 5555666677',
                'keterangan' => 'Distributor resmi beras premium',
            ],
        ];

        foreach ($suppliers as $supplier_data) {
            Supplier::create($supplier_data);
        }

        // Ambil semua supplier dan product
        $suppliers = Supplier::all();
        $products = Product::all();

        // Attach products ke suppliers dengan harga berbeda
        // Supplier 1 (Mitra Logistik)
        $supplier1_products = [
            1 => ['hpp' => 2500, 'min_order' => 10, 'delivery_days' => 2],   // Mie Instan Indomie
            2 => ['hpp' => 3500, 'min_order' => 5, 'delivery_days' => 3],    // Air Mineral
            3 => ['hpp' => 2800, 'min_order' => 10, 'delivery_days' => 2],   // Mie Sedap Goreng
            4 => ['hpp' => 50000, 'min_order' => 2, 'delivery_days' => 4],   // Beras Premium
            5 => ['hpp' => 20000, 'min_order' => 3, 'delivery_days' => 2],   // Minyak Goreng
        ];

        foreach ($supplier1_products as $product_id => $data) {
            if (Product::find($product_id)) {
                $suppliers[0]->products()->attach($product_id, $data);
            }
        }

        // Supplier 2 (Berkah Bersama)
        $supplier2_products = [
            1 => ['hpp' => 2600, 'min_order' => 20, 'delivery_days' => 1],
            2 => ['hpp' => 3400, 'min_order' => 6, 'delivery_days' => 2],
            3 => ['hpp' => 2900, 'min_order' => 15, 'delivery_days' => 1],
            5 => ['hpp' => 21000, 'min_order' => 2, 'delivery_days' => 1],
        ];

        foreach ($supplier2_products as $product_id => $data) {
            if (Product::find($product_id)) {
                $suppliers[1]->products()->attach($product_id, $data);
            }
        }

        // Supplier 3 (Toko Sembako Maju)
        $supplier3_products = [
            4 => ['hpp' => 48000, 'min_order' => 5, 'delivery_days' => 3],
            5 => ['hpp' => 19500, 'min_order' => 4, 'delivery_days' => 2],
        ];

        foreach ($supplier3_products as $product_id => $data) {
            if (Product::find($product_id)) {
                $suppliers[2]->products()->attach($product_id, $data);
            }
        }
    }
}

