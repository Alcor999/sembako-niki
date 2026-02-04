<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBarang extends Model
{
    protected $table = 'stok_barang';
    public $timestamps = false;
    
    protected $fillable = [
        'product_id',
        'tipe',
        'jumlah',
        'keterangan',
        'tanggal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tanggal' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
