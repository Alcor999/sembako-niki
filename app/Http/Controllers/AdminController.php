<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ForecastService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    //

    public function dashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_transactions' => Transaction::count(),
            'total_revenue' => Transaction::where('status_pembayaran', 'paid')->sum('total_bayar'),
            'pending_transactions' => Transaction::where('status_pembayaran', 'pending')->count(),
        ];

        $recent_transactions = Transaction::with('user')->orderBy('created_at', 'desc')->limit(10)->get();
        $top_products = Product::select('products.id', 'products.nama_produk', 'products.kategori', 'products.harga', 'products.stok', 'products.satuan', DB::raw('SUM(transaction_details.qty) as total_sold'))
            ->join('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.status_pembayaran', 'paid')
            ->groupBy('products.id', 'products.nama_produk', 'products.kategori', 'products.harga', 'products.stok', 'products.satuan')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Data untuk grafik revenue harian (30 hari terakhir)
        $revenue_data = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_bayar) as total')
        )
            ->where('status_pembayaran', 'paid')
            ->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Format data untuk chart
        $revenue_dates = $revenue_data->map(fn ($item) => \Carbon\Carbon::parse($item->date)->format('d M'))->toArray();
        $revenue_amounts = $revenue_data->map(fn ($item) => $item->total)->toArray();

        return view('admin.dashboard', compact('stats', 'recent_transactions', 'top_products', 'revenue_dates', 'revenue_amounts'));
    }

    public function products()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function editProduct(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        } else {
            unset($validated['gambar']);
        }

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus');
    }

    public function transactions()
    {
        $transactions = Transaction::with('user')->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.transactions', compact('transactions'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        // Laporan Penjualan Harian
        $daily_sales = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_bayar) as total'),
            DB::raw('COUNT(*) as count')
        )
            ->where('status_pembayaran', 'paid')
            ->where('created_at', '>=', \Carbon\Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        // Laporan Produk Terlaris
        $best_sellers = Product::select(
            'products.id',
            'products.nama_produk',
            'products.kategori',
            'products.harga',
            'products.stok',
            'products.satuan',
            'products.gambar',
            DB::raw('SUM(transaction_details.qty) as total_sold')
        )
            ->join('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.status_pembayaran', 'paid')
            ->groupBy('products.id', 'products.nama_produk', 'products.kategori', 'products.harga', 'products.stok', 'products.satuan', 'products.gambar')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports', compact('daily_sales', 'best_sellers'));
    }

    public function prediksiStok(ForecastService $forecastService)
    {
        $predictions = $forecastService->forecastDaysToStockout();

        return view('admin.prediksi-stok', compact('predictions'));
    }

    public function profitReport()
    {
        // Get all products dengan profit calculation
        $products = Product::with('suppliers')
            ->get()
            ->map(function ($product) {
                // Get sales data
                $sales = DB::table('transaction_details')
                    ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
                    ->where('transaction_details.product_id', $product->id)
                    ->where('transactions.status_pembayaran', 'paid')
                    ->select(
                        DB::raw('COUNT(*) as total_terjual'),
                        DB::raw('SUM(transaction_details.qty) as total_qty'),
                        DB::raw('SUM(transaction_details.subtotal) as total_revenue')
                    )
                    ->first();

                // Get cheapest supplier
                $cheapest_supplier = $product->suppliers()
                    ->orderBy('hpp', 'asc')
                    ->first();

                $product->total_terjual = $sales->total_terjual ?? 0;
                $product->total_qty = $sales->total_qty ?? 0;
                $product->total_revenue = $sales->total_revenue ?? 0;
                $product->hpp_modal = $cheapest_supplier ? $cheapest_supplier->pivot->hpp : 0;
                $product->total_hpp = $product->total_qty * $product->hpp_modal;
                $product->total_profit = $product->total_revenue - $product->total_hpp;
                $product->profit_margin = $product->total_revenue > 0 ? round(($product->total_profit / $product->total_revenue) * 100, 2) : 0;

                return $product;
            });

        // Summary profit data
        $summary = [
            'total_revenue' => $products->sum('total_revenue'),
            'total_cost' => $products->sum('total_hpp'),
            'total_profit' => $products->sum('total_profit'),
        ];
        $summary['profit_margin'] = $summary['total_revenue'] > 0 ? round(($summary['total_profit'] / $summary['total_revenue']) * 100, 2) : 0;

        return view('admin.profit-report', compact('products', 'summary'));
    }

    public function expiredStock(Request $request)
    {
        if (! Schema::hasTable('product_batches')) {
            return redirect()->route('admin.dashboard')->with('error', 'Fitur batch stok belum aktif. Jalankan migrasi terlebih dahulu.');
        }

        $days = (int) $request->query('days', 30);
        if ($days <= 0) {
            $days = 30;
        }

        $status = $request->query('status', 'all');
        $today = Carbon::today();
        $nearUntil = $today->copy()->addDays($days);

        $query = ProductBatch::query()
            ->with(['product', 'supplier', 'purchase'])
            ->where('qty_remaining', '>', 0)
            ->whereNotNull('expired_at');

        if ($status === 'expired') {
            $query->where('expired_at', '<', $today->toDateString());
        } elseif ($status === 'near') {
            $query->whereBetween('expired_at', [$today->toDateString(), $nearUntil->toDateString()]);
        }

        $batches = $query
            ->orderBy('expired_at')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $summary = [
            'expired_count' => ProductBatch::query()
                ->where('qty_remaining', '>', 0)
                ->whereNotNull('expired_at')
                ->where('expired_at', '<', $today->toDateString())
                ->count(),
            'near_count' => ProductBatch::query()
                ->where('qty_remaining', '>', 0)
                ->whereNotNull('expired_at')
                ->whereBetween('expired_at', [$today->toDateString(), $nearUntil->toDateString()])
                ->count(),
        ];

        return view('admin.expired-stock', compact('batches', 'days', 'status', 'summary'));
    }
}
