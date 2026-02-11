<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'min_stok',
        'satuan',
        'deskripsi',
        'gambar',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'min_stok' => 'integer',
    ];

    protected $appends = [
        'gambar_url',
    ];

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function stokBarangs()
    {
        return $this->hasMany(StokBarang::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'supplier_products')
            ->withPivot('hpp', 'min_order', 'delivery_days')
            ->withTimestamps();
    }

    public function batches()
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function availableStock(?Carbon $at = null): int
    {
        $at = $at ?: Carbon::now();

        if (! Schema::hasTable('product_batches')) {
            return (int) $this->stok;
        }

        if (! $this->batches()->exists()) {
            return (int) $this->stok;
        }

        return (int) $this->batches()
            ->where('qty_remaining', '>', 0)
            ->where(function ($q) use ($at) {
                $q->whereNull('expired_at')->orWhere('expired_at', '>=', $at->toDateString());
            })
            ->sum('qty_remaining');
    }

    public function consumeStock(int $qty, ?Carbon $at = null): void
    {
        if ($qty <= 0) {
            return;
        }

        $at = $at ?: Carbon::now();

        if (! Schema::hasTable('product_batches')) {
            $this->decrement('stok', $qty);

            return;
        }

        DB::transaction(function () use ($qty, $at) {
            $this->refresh();

            if (! $this->batches()->exists() && $this->stok > 0) {
                ProductBatch::create([
                    'product_id' => $this->id,
                    'batch_code' => 'INIT-'.$this->id.'-'.$at->format('YmdHis'),
                    'expired_at' => null,
                    'received_at' => $this->created_at ?: $at,
                    'qty_received' => (int) $this->stok,
                    'qty_remaining' => (int) $this->stok,
                ]);
            }

            $batches = $this->batches()
                ->where('qty_remaining', '>', 0)
                ->where(function ($q) use ($at) {
                    $q->whereNull('expired_at')->orWhere('expired_at', '>=', $at->toDateString());
                })
                ->orderByRaw('CASE WHEN expired_at IS NULL THEN 1 ELSE 0 END')
                ->orderBy('expired_at')
                ->orderBy('received_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $remainingToConsume = $qty;
            foreach ($batches as $batch) {
                if ($remainingToConsume <= 0) {
                    break;
                }

                $take = min($batch->qty_remaining, $remainingToConsume);
                if ($take <= 0) {
                    continue;
                }

                $batch->decrement('qty_remaining', $take);
                $remainingToConsume -= $take;
            }

            if ($remainingToConsume > 0) {
                throw new \RuntimeException('Stok batch tidak mencukupi untuk '.$this->nama_produk);
            }

            $this->decrement('stok', $qty);
        });
    }

    public function receiveManualStock(int $qty, ?Carbon $expiredAt = null, ?Carbon $receivedAt = null): void
    {
        if ($qty <= 0) {
            return;
        }

        $receivedAt = $receivedAt ?: Carbon::now();

        if (! Schema::hasTable('product_batches')) {
            $this->increment('stok', $qty);

            return;
        }

        DB::transaction(function () use ($qty, $expiredAt, $receivedAt) {
            ProductBatch::create([
                'product_id' => $this->id,
                'batch_code' => 'MANUAL-'.$this->id.'-'.$receivedAt->format('YmdHis'),
                'expired_at' => $expiredAt?->toDateString(),
                'received_at' => $receivedAt,
                'qty_received' => $qty,
                'qty_remaining' => $qty,
            ]);

            $this->increment('stok', $qty);
        });
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }

        return Storage::url($this->gambar);
    }
}
