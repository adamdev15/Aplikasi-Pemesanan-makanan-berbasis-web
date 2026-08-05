<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Produk;
use App\Models\User;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $produkAktif = Produk::where('status_produk', 'aktif')->count();
        $produkNonaktif = Produk::where('status_produk', 'nonaktif')->count();
        $totalKategori = Kategori::count();
        $totalPesanan = Order::count();
        $pesananHariIni = Order::whereDate('created_at', today())->count();
        
        $totalPenjualan = Order::where('status_pesanan', '!=', 'dibatalkan')->sum('total_bayar');
        $pendapatanHariIni = Order::whereDate('created_at', today())->where('status_pesanan', '!=', 'dibatalkan')->sum('total_bayar');
        $pendapatanBulanIni = Order::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->where('status_pesanan', '!=', 'dibatalkan')->sum('total_bayar');
        
        $totalUser = User::role('User')->count();
        $totalAdmin = User::role('Admin')->count();
        
        $produkHampirHabis = Produk::where('stok', '<=', 5)->take(5)->get();
        
        $pesananTerbaru = Order::with('user')->latest()->take(5)->get();
        $produkTerlaris = Produk::with('gambar_produks')->latest()->take(5)->get(); // Placeholder using latest

        $filter = request()->get('filter', 'bulan_ini'); // default bulan_ini
        $chartDates = [];
        $chartTotals = [];

        if ($filter == '7_hari') {
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $chartDates[] = $date->format('d M');
                $chartTotals[] = Order::whereDate('created_at', $date->format('Y-m-d'))->where('status_pesanan', '!=', 'dibatalkan')->sum('total_bayar');
            }
        } elseif ($filter == 'tahun_ini') {
            for ($i = 1; $i <= 12; $i++) {
                $chartDates[] = date('M', mktime(0, 0, 0, $i, 1));
                $chartTotals[] = Order::whereMonth('created_at', $i)
                                      ->whereYear('created_at', date('Y'))
                                      ->where('status_pesanan', '!=', 'dibatalkan')
                                      ->sum('total_bayar');
            }
        } else {
            // Default: bulan ini
            $daysInMonth = date('t');
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $date = date('Y-m-') . str_pad($i, 2, '0', STR_PAD_LEFT);
                $chartDates[] = $i;
                $chartTotals[] = Order::whereDate('created_at', $date)->where('status_pesanan', '!=', 'dibatalkan')->sum('total_bayar');
            }
        }

        return view('admin.dashboard', compact(
            'totalProduk', 'produkAktif', 'produkNonaktif',
            'totalKategori',
            'totalPesanan', 'pesananHariIni',
            'totalPenjualan', 'pendapatanHariIni', 'pendapatanBulanIni',
            'totalUser', 'totalAdmin',
            'produkHampirHabis',
            'pesananTerbaru',
            'produkTerlaris',
            'chartDates', 'chartTotals'
        ));
    }
}
