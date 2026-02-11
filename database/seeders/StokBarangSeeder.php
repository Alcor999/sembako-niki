<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StokBarang;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StokBarangSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::orderBy('id')->limit(10)->get();
        if ($products->isEmpty()) {
            return;
        }

        $now = Carbon::now();

        foreach ($products as $index => $product) {
            $tanggal = $now->copy()
                ->subDays(1 + ($index % 10))
                ->setTime(9, 0, 0);

            $keterangan = 'Restock Demo - '.$product->id.' - '.$tanggal->format('Ymd');
            $exists = StokBarang::where('product_id', $product->id)
                ->where('tipe', 'masuk')
                ->where('keterangan', $keterangan)
                ->exists();

            if ($exists) {
                continue;
            }

            $jumlah = 10 + ($index * 2);

            StokBarang::create([
                'product_id' => $product->id,
                'tipe' => 'masuk',
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'tanggal' => $tanggal,
            ]);

            $product->receiveManualStock($jumlah, null, $tanggal);
        }
    }
}
