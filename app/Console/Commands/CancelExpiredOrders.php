<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CancelExpiredOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel pending orders that have not been paid within 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredThreshold = Carbon::now()->subHours(24);

        $expiredOrders = Transaction::where('status_pembayaran', 'pending')
            ->where('created_at', '<', $expiredThreshold)
            ->get();

        $count = $expiredOrders->count();

        if ($count === 0) {
            $this->info('No expired orders found.');
            return 0;
        }

        foreach ($expiredOrders as $order) {
            $order->update([
                'status_pembayaran' => 'failed',
            ]);

            $this->line("Cancelled order: {$order->kode_transaksi} (created: {$order->created_at})");
            
            \Log::info("Order auto-cancelled due to expiry", [
                'kode_transaksi' => $order->kode_transaksi,
                'created_at' => $order->created_at,
                'user_id' => $order->user_id,
            ]);
        }

        $this->info("Successfully cancelled {$count} expired orders.");

        return 0;
    }
}
