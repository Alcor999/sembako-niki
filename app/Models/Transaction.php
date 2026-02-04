<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'kode_transaksi',
        'tanggal_transaksi',
        'total_harga',
        'ongkir',
        'total_bayar',
        'metode_pembayaran',
        'tipe_pengiriman',
        'status_pembayaran',
        'status_pengiriman',
        'alamat_pengiriman',
        'resi_pengiriman',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'ongkir' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'tanggal_transaksi' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
