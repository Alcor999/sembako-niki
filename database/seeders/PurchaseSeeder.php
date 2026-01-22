<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        foreach ($suppliers as $supplier) {
            // Create 2-3 purchase orders per supplier
            for ($i = 0; $i < 2; $i++) {
                $status = ['draft', 'ordered', 'received'][$i % 3];
                
                $po = Purchase::create([
                    'supplier_id' => $supplier->id,
                    'no_po' => 'PO-' . now()->subDays($i)->format('YmdHis') . '-' . $supplier->id,
                    'tanggal_po' => now()->subDays($i + 5),
                    'tanggal_terima' => $status === 'received' ? now()->subDays($i) : null,
                    'status' => $status,
                    'keterangan' => "Pembelian barang rutin dari " . $supplier->nama_supplier,
                    'total' => 0,
                ]);

                // Add 2-3 items to each PO
                $total = 0;
                $itemCount = rand(2, 4);
                $supplierProducts = $supplier->products()->take($itemCount)->get();

                foreach ($supplierProducts as $sp) {
                    $qty = rand(5, 20);
                    $hpp = $sp->pivot->hpp;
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

                // Update total
                $po->update(['total' => $total]);

                // If status is received, increment product stock
                if ($status === 'received') {
                    foreach ($po->items as $item) {
                        $item->product->increment('stok', $item->qty);
                    }
                }
            }
        }

        echo "✓ Dummy purchase orders created successfully\n";
    }
}
