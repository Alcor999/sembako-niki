<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::all();

        foreach ($suppliers as $supplier) {
            for ($i = 1; $i <= 2; $i++) {
                $status = ['draft', 'ordered'][$i % 2];

                $noPo = sprintf('PO-DEMO-%d-%02d', $supplier->id, $i);

                $po = Purchase::updateOrCreate(
                    ['no_po' => $noPo],
                    [
                        'supplier_id' => $supplier->id,
                        'tanggal_po' => now()->subDays($i + 3),
                        'tanggal_terima' => null,
                        'status' => $status,
                        'keterangan' => "Pembelian barang rutin dari {$supplier->nama_supplier}",
                        'total' => 0,
                    ]
                );

                $po->items()->delete();

                $supplierProducts = $supplier->products()->take(3)->get();
                if ($supplierProducts->count() === 0) {
                    continue;
                }

                $total = 0;
                foreach ($supplierProducts as $sp) {
                    $qty = 10 + ($i * 2);
                    $hpp = (float) $sp->pivot->hpp;
                    $subtotal = $qty * $hpp;
                    $total += $subtotal;

                    PurchaseItem::create([
                        'purchase_id' => $po->id,
                        'product_id' => $sp->id,
                        'qty' => $qty,
                        'hpp' => $hpp,
                        'subtotal' => $subtotal,
                    ]);
                }

                $po->update(['total' => $total]);
            }
        }
    }
}
