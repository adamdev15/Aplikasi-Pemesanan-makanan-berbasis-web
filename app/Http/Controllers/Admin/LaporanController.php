<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query()->where('status_pesanan', '!=', 'dibatalkan');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $orders = $query->latest()->get();
        
        $totalPendapatan = $orders->sum('total_bayar');
        $totalTransaksi = $orders->count();
        $produkTerjual = $orders->sum(function($order) {
            return $order->order_items->sum('jumlah');
        });

        return view('admin.laporan.index', compact('orders', 'totalPendapatan', 'totalTransaksi', 'produkTerjual'));
    }

    public function exportPdf(Request $request)
    {
        $query = Order::query()->where('status_pesanan', '!=', 'dibatalkan');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $orders = $query->latest()->get();
        
        $totalPendapatan = $orders->sum('total_bayar');
        $totalTransaksi = $orders->count();
        $produkTerjual = $orders->sum(function($order) {
            return $order->order_items->sum('jumlah');
        });

        return view('admin.laporan.print', compact('orders', 'totalPendapatan', 'totalTransaksi', 'produkTerjual', 'request'));
    }

    public function exportExcel(Request $request)
    {
        $query = Order::query()->where('status_pesanan', '!=', 'dibatalkan');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }
        
        $orders = $query->latest()->get();
        
        $filename = "laporan_penjualan_" . date('Ymd_His') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];
        
        $callback = function() use($orders) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['ID Pesanan', 'Tanggal', 'Pelanggan', 'Metode Pembayaran', 'Total Harga', 'Status']);
            
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id_pesanan,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->user->nama ?? '-',
                    strtoupper($order->metode_pembayaran),
                    $order->total_bayar,
                    $order->status_pesanan
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
