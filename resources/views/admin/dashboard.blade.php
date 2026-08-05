@extends('layouts.app')

@section('content')
<!-- Header Dashboard -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-dark flex items-center">
            Halo, {{ Auth::user()->nama }} 👋
        </h1>
        <p class="text-gray-500 mt-1 text-lg">Selamat datang kembali di Dashboard GHEZKA KUE</p>
    </div>
    <div class="bg-white px-5 py-3 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-primary">
            <i class="ph ph-calendar-blank text-xl"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Hari ini</p>
            <p class="text-sm font-bold text-dark">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>
</div>

<!-- Summary Cards (8 Cards) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Penjualan -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Total Penjualan</p>
                <h3 class="text-2xl font-bold text-dark">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-500 group-hover:scale-110 transition-transform">
                <i class="ph ph-money text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-500 font-semibold flex items-center"><i class="ph ph-trend-up mr-1"></i> +12.5%</span>
            <span class="text-gray-400 ml-2">dari bulan lalu</span>
        </div>
    </div>

    <!-- Total Pesanan -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Total Pesanan</p>
                <h3 class="text-2xl font-bold text-dark">{{ number_format($totalPesanan, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                <i class="ph ph-shopping-bag text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-500 font-semibold flex items-center"><i class="ph ph-trend-up mr-1"></i> +8.2%</span>
            <span class="text-gray-400 ml-2">dari bulan lalu</span>
        </div>
    </div>

    <!-- Produk -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Total Produk</p>
                <h3 class="text-2xl font-bold text-dark">{{ number_format($totalProduk, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                <i class="ph ph-package text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-500 font-semibold flex items-center"><i class="ph ph-trend-up mr-1"></i> +5.7%</span>
            <span class="text-gray-400 ml-2">dari bulan lalu</span>
        </div>
    </div>

    <!-- Pelanggan -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Total Pelanggan</p>
                <h3 class="text-2xl font-bold text-dark">{{ number_format($totalUser, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-500 group-hover:scale-110 transition-transform">
                <i class="ph ph-users text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-500 font-semibold flex items-center"><i class="ph ph-trend-up mr-1"></i> +15.3%</span>
            <span class="text-gray-400 ml-2">dari bulan lalu</span>
        </div>
    </div>
    
    <!-- Pendapatan Hari Ini -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Pendapatan Hari Ini</p>
                <h3 class="text-2xl font-bold text-dark">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center text-teal-500 group-hover:scale-110 transition-transform">
                <i class="ph ph-wallet text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-gray-500"><span class="font-bold text-dark">{{ $pesananHariIni }}</span> Pesanan hari ini</span>
        </div>
    </div>
    
    <!-- Pendapatan Bulan Ini -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Pendapatan Bulan Ini</p>
                <h3 class="text-2xl font-bold text-dark">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform">
                <i class="ph ph-chart-line-up text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-gray-500">Bulan {{ now()->translatedFormat('F Y') }}</span>
        </div>
    </div>
    
    <!-- Kategori -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Kategori Produk</p>
                <h3 class="text-2xl font-bold text-dark">{{ $totalKategori }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center text-yellow-600 group-hover:scale-110 transition-transform">
                <i class="ph ph-squares-four text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-gray-500">Kategori aktif</span>
        </div>
    </div>
    
    <!-- Produk Hampir Habis (Summary) -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm font-semibold text-gray-500 mb-1">Produk Hampir Habis</p>
                <h3 class="text-2xl font-bold text-dark">{{ count($produkHampirHabis) }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-500 group-hover:scale-110 transition-transform">
                <i class="ph ph-warning-circle text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-red-500 font-semibold">Perlu restock!</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Grafik Penjualan -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col" style="height: 480px;">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-dark">Grafik Penjualan</h3>
            <form action="{{ route('admin.dashboard') }}" method="GET" id="chartFilterForm">
                <select name="filter" onchange="document.getElementById('chartFilterForm').submit()" class="border-gray-200 rounded-lg focus:ring-primary focus:border-primary text-sm text-gray-600 bg-gray-50">
                    <option value="bulan_ini" {{ request('filter') == 'bulan_ini' || !request('filter') ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="7_hari" {{ request('filter') == '7_hari' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="tahun_ini" {{ request('filter') == 'tahun_ini' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </form>
        </div>
        <div class="flex-1 relative w-full h-full">
            <canvas id="salesChart"></canvas>
        </div>
    </div>
    
    <div class="flex flex-col gap-8">
        <!-- Produk Terlaris -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex-1">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-dark">Produk Terlaris</h3>
                <a href="{{ route('admin.produk.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @forelse($produkTerlaris as $p)
                <div class="flex items-center group cursor-pointer">
                    <div class="w-12 h-12 rounded-xl bg-gray-100 overflow-hidden border border-gray-200 flex-shrink-0">
                        @if($p->gambar_produks->count() > 0)
                            <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="ph ph-image text-xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-bold text-dark truncate">{{ $p->nama_produk }}</p>
                        <p class="text-xs text-gray-500 truncate">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right ml-2 flex-shrink-0">
                        <p class="text-xs font-semibold text-gray-700">Terjual 300+</p>
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-500 py-4 text-sm">Belum ada data</div>
                @endforelse
            </div>
        </div>

        <!-- Stok Hampir Habis -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex-1">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-dark">Stok Hampir Habis</h3>
                <a href="{{ route('admin.produk.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                @forelse($produkHampirHabis as $p)
                <div class="flex items-center justify-between">
                    <div class="flex items-center min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden border border-gray-200 flex-shrink-0">
                            @if($p->gambar_produks->count() > 0)
                                <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="ph ph-image"></i>
                                </div>
                            @endif
                        </div>
                        <div class="ml-3 truncate">
                            <p class="text-sm font-bold text-dark truncate">{{ $p->nama_produk }}</p>
                        </div>
                    </div>
                    <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-lg text-xs font-bold border border-red-100 flex-shrink-0">Stok {{ $p->stok }}</span>
                </div>
                @empty
                <div class="text-center text-gray-500 py-4 text-sm">Stok produk aman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Pesanan Terbaru -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-dark">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider font-semibold border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Invoice</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Pembayaran</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pesananTerbaru as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-dark text-sm">#INV-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">
                            {{ $order->user->nama ?? 'Guest' }}
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-dark">
                            Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($order->status_pembayaran == 'dibayar')
                                <span class="bg-green-100 text-green-700 px-2 py-1 text-xs font-bold rounded-md">Dibayar</span>
                            @elseif($order->status_pembayaran == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 text-xs font-bold rounded-md">Menunggu</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 text-xs font-bold rounded-md">Gagal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($order->status_pesanan == 'dibuat')
                                <span class="bg-blue-50 text-blue-600 px-2 py-1 text-xs font-bold rounded-md border border-blue-100">Dibuat</span>
                            @elseif($order->status_pesanan == 'diproses')
                                <span class="bg-indigo-50 text-indigo-600 px-2 py-1 text-xs font-bold rounded-md border border-indigo-100">Diproses</span>
                            @elseif($order->status_pesanan == 'dikirim')
                                <span class="bg-purple-50 text-purple-600 px-2 py-1 text-xs font-bold rounded-md border border-purple-100">Dikirim</span>
                            @else
                                <span class="bg-green-50 text-green-600 px-2 py-1 text-xs font-bold rounded-md border border-green-100">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada pesanan terbaru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik & Quick Action -->
    <div class="flex flex-col gap-6">
        <!-- Statistik -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-dark mb-4">Statistik Sistem</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Produk Aktif</span>
                    <span class="font-bold text-dark">{{ $produkAktif }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $totalProduk > 0 ? ($produkAktif / $totalProduk * 100) : 0 }}%"></div>
                </div>
                
                <div class="flex justify-between items-center pt-2">
                    <span class="text-sm text-gray-600">Produk Nonaktif</span>
                    <span class="font-bold text-dark">{{ $produkNonaktif }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-gray-400 h-2 rounded-full" style="width: {{ $totalProduk > 0 ? ($produkNonaktif / $totalProduk * 100) : 0 }}%"></div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-6 pt-4 border-t border-gray-100">
                    <div class="bg-gray-50 p-3 rounded-xl text-center">
                        <p class="text-xs text-gray-500 font-semibold mb-1">Total Admin</p>
                        <p class="text-xl font-bold text-dark">{{ $totalAdmin }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-xl text-center">
                        <p class="text-xs text-gray-500 font-semibold mb-1">Total User</p>
                        <p class="text-xl font-bold text-dark">{{ $totalUser }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="mt-12 text-center text-sm text-gray-500 border-t border-gray-200 pt-6">
    <p>&copy; 2026 GHEZKA KUE. All Rights Reserved.</p>
    <p class="mt-1 text-xs">Version 1.0 &bull; Developed with Laravel 12 & Tailwind CSS</p>
</footer>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        // Data passed from controller
        const labels = {!! json_encode($chartDates) !!};
        const dataValues = {!! json_encode($chartTotals) !!};

        // Create gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(249, 115, 22, 0.5)'); // primary orange with opacity
        gradient.addColorStop(1, 'rgba(249, 115, 22, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dataValues,
                    borderColor: '#F97316', // primary color
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#F97316',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4 // curve
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 12,
                        titleFont: { size: 13, family: "'Poppins', sans-serif" },
                        bodyFont: { size: 14, family: "'Poppins', sans-serif", weight: 'bold' },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#F1F5F9',
                            drawBorder: false
                        },
                        ticks: {
                            font: { family: "'Poppins', sans-serif", size: 11 },
                            color: '#94A3B8',
                            callback: function(value) {
                                if(value === 0) return '0';
                                if(value >= 1000000) return (value/1000000) + 'jt';
                                if(value >= 1000) return (value/1000) + 'k';
                                return value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: { family: "'Poppins', sans-serif", size: 11 },
                            color: '#94A3B8'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    });
</script>
@endpush
@endsection
