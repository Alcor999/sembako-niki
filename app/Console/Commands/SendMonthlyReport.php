<?php

namespace App\Console\Commands;

use App\Mail\MonthlyReportMail;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendMonthlyReport extends Command
{
    protected $signature = 'report:monthly';

    protected $description = 'Kirim laporan penjualan bulanan (CSV) ke admin';

    public function handle(): int
    {
        $adminEmail = config('mail.from.address');

        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $transactions = Transaction::whereBetween('created_at', [$start, $end])->get();

        $totalRevenue = $transactions->sum('total_bayar');
        $countTransactions = $transactions->count();

        // Detail produk terjual
        $details = TransactionDetail::whereBetween('created_at', [$start, $end])
            ->selectRaw('product_id, SUM(qty) as qty, SUM(subtotal) as subtotal')
            ->groupBy('product_id')
            ->with('product')
            ->get();
        $totalProductSold = $details->sum('qty');

        // Harian (opsional, biasanya penjual suka)
        $daily = Transaction::whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as jumlah_transaksi, SUM(total_bayar) as pendapatan')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $periodLabel = $start->isoFormat('MMMM Y');

        $lines = [];
        $lines[] = ['Laporan Bulanan', $periodLabel];
        $lines[] = [];
        $lines[] = ['Ringkasan'];
        $lines[] = ['Total Transaksi', number_format($countTransactions, 0, ',', '.')];
        $lines[] = ['Total Produk Terjual', number_format($totalProductSold, 0, ',', '.')];
        $lines[] = ['Total Pendapatan', 'Rp '.number_format($totalRevenue, 0, ',', '.')];
        $lines[] = [];
        $lines[] = ['Rincian Produk'];
        $lines[] = ['No', 'Produk', 'Qty', 'Satuan', 'Subtotal'];

        $no = 1;
        foreach ($details as $d) {
            $product = $d->product;
            $lines[] = [
                $no++,
                $product ? $product->nama_produk : 'Produk #'.$d->product_id,
                number_format($d->qty, 0, ',', '.'),
                $product ? $product->satuan : '-',
                'Rp '.number_format($d->subtotal, 0, ',', '.'),
            ];
        }

        if (count($daily)) {
            $lines[] = [];
            $lines[] = ['Rincian Harian'];
            $lines[] = ['Tanggal', 'Jumlah Transaksi', 'Pendapatan'];
            foreach ($daily as $d) {
                $lines[] = [
                    $d->tanggal,
                    number_format($d->jumlah_transaksi, 0, ',', '.'),
                    'Rp '.number_format($d->pendapatan, 0, ',', '.'),
                ];
            }
        }

        // Convert ke CSV
        $csv = '';
        foreach ($lines as $row) {
            $csv .= implode(',', array_map(function ($v) {
                return '"'.str_replace('"', '""', $v).'"';
            }, $row))."\n";
        }

        $period = $start->format('Y-m');
        try {
            Mail::to($adminEmail)->send(new MonthlyReportMail($period, $csv));
            $this->info('Laporan bulanan terkirim.');
        } catch (\Throwable $e) {
            Log::error('Gagal kirim laporan bulanan', ['e' => $e->getMessage()]);
        }

        return self::SUCCESS;
    }
}
