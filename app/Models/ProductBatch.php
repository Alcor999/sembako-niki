<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    protected $fillable = [
        'product_id',
        'supplier_id',
        'purchase_id',
        'purchase_item_id',
        'batch_code',
        'expired_at',
        'received_at',
        'qty_received',
        'qty_remaining',
    ];

    protected $casts = [
        'expired_at' => 'date',
        'received_at' => 'datetime',
        'qty_received' => 'integer',
        'qty_remaining' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function purchaseItem()
    {
        return $this->belongsTo(PurchaseItem::class);
    }
}
