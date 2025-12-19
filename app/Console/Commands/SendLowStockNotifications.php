<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\ForecastService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendLowStockNotifications extends Command
{
    protected $signature = 'notify:low-stock';
    protected $description = 'Kirim notifikasi stok menipis ke admin berdasarkan prediksi';

    public function handle(ForecastService $forecast): int
    {
        $adminEmail = config('mail.from.address');
        $predictions = $forecast->forecastDaysToStockout();

        $low = array_filter($predictions, function ($row) {
            $p = $row['product'];
            return ($p->stok <= $p->min_stok) || (($row['days_to_stockout'] ?? 9999) <= 7);
        });

        if (empty($low)) {
            $this->info('Tidak ada produk low stock.');
            return self::SUCCESS;
        }

        $lines = ["Produk,Stok,Min Stok,Avg Harian,Hari s/d Habis"]; 
        foreach ($low as $row) {
            $p = $row['product'];
            $lines[] = sprintf('%s,%d,%d,%.2f,%s', $p->nama_produk, $p->stok, $p->min_stok, $row['avg_daily_sold'], $row['days_to_stockout'] ?? '-');
        }
        $body = implode("\n", $lines);

        try {
            Mail::raw("Stok menipis/prediksi habis:\n\n".$body, function ($m) use ($adminEmail) {
                $m->to($adminEmail)->subject('Peringatan Stok Menipis');
            });
            $this->info('Email notifikasi low stock dikirim.');
        } catch (\Throwable $e) {
            Log::error('Gagal kirim notifikasi low stock', ['e' => $e->getMessage()]);
        }

        return self::SUCCESS;
    }
}


