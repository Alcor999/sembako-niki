<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'nama_supplier',
        'kontak',
        'alamat',
        'kota',
        'email',
        'bank_account',
        'keterangan',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'supplier_products')
            ->withPivot('hpp', 'min_order', 'delivery_days')
            ->withTimestamps();
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
