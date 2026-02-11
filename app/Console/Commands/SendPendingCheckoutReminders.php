<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendPendingCheckoutReminders extends Command
{
    protected $signature = 'remind:pending-checkout';

    protected $description = 'Kirim pengingat ke pelanggan yang transaksi online-nya masih pending (>24 jam)';

    public function handle(): int
    {
        $threshold = Carbon::now()->subHours(24);

        $pending = Transaction::with('user')
            ->where('metode', 'online')
            ->where('status_pembayaran', 'pending')
            ->where('created_at', '<=', $threshold)
            ->get();

        foreach ($pending as $trx) {
            if (! $trx->user || ! $trx->user->email) {
                continue;
            }
            try {
                Mail::raw("Halo, transaksi #{$trx->kode_transaksi} Anda masih menunggu pembayaran. Klik laman transaksi untuk menyelesaikan.", function ($m) use ($trx) {
                    $m->to($trx->user->email)->subject('Pengingat: Selesaikan Pembayaran');
                });
            } catch (\Throwable $e) {
                Log::error('Gagal kirim reminder pending', ['trx' => $trx->id, 'e' => $e->getMessage()]);
            }
        }

        $this->info('Reminder pending checkout diproses: '.$pending->count());

        return self::SUCCESS;
    }
}
