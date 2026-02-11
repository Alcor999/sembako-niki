<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['supplier_id', 'no_po', 'tanggal_po', 'tanggal_terima', 'total', 'status', 'keterangan'];

    protected $casts = [
        'tanggal_po' => 'datetime',
        'tanggal_terima' => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
