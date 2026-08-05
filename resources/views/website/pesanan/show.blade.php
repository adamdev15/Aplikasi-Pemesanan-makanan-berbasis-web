@extends('layouts.website')

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('pesanan.index') }}" class="hover:text-primary"><i class="ph ph-arrow-left mr-1"></i> Kembali ke Riwayat</a></li>
            </ol>
        </nav>

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-8 relative overflow-hidden">
            <!-- Decorative accent -->
            <div class="absolute top-0 left-0 w-full h-2 bg-primary"></div>
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-100 pb-6 mb-6">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Nomor Invoice</p>
                    <h2 class="text-2xl font-bold text-dark">{{ $order->nomor_invoice }}</h2>
                    <p class="text-xs text-gray-400 mt-1"><i class="ph ph-calendar-blank mr-1"></i> {{ $order->created_at->format('d F Y, H:i') }}</p>
                </div>
                
                <div class="mt-4 md:mt-0 text-right">
                    @php
                        $ordStatus = $order->status_pesanan;
                        $ordColor = [
                            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                            'diproses' => 'bg-blue-100 text-blue-700',
                            'sedang_dibuat' => 'bg-indigo-100 text-indigo-700',
                            'siap_diambil' => 'bg-teal-100 text-teal-700',
                            'dikirim' => 'bg-purple-100 text-purple-700',
                            'selesai' => 'bg-green-100 text-green-700',
                            'dibatalkan' => 'bg-red-100 text-red-700',
                        ][$ordStatus];
                    @endphp
                    <span class="inline-block px-4 py-2 text-sm font-bold rounded-lg {{ $ordColor }}">
                        {{ ucwords(str_replace('_', ' ', $ordStatus)) }}
                    </span>
                    
                    @if($order->status_pesanan == 'menunggu_pembayaran')
                        <div class="mt-3 flex flex-wrap gap-2 justify-end">
                            <form action="{{ route('pesanan.cancel', $order->nomor_invoice) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="inline-block bg-white hover:bg-red-50 text-red-600 border border-red-200 font-semibold px-4 py-2 rounded-xl transition-all text-sm shadow-sm">
                                    Batalkan Pesanan
                                </button>
                            </form>
                            @if(isset($order->payment) && $order->payment->status_pembayaran == 'pending' && $order->payment->checkout_url)
                                <a href="{{ $order->payment->checkout_url }}" class="inline-block bg-primary hover:bg-orange-600 text-white font-semibold px-6 py-2 rounded-xl shadow-lg shadow-orange-200 transition-all text-sm">
                                    Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tracking Section (Only visible after payment is paid/confirmed and not cancelled) -->
            @if($order->payment && in_array($order->payment->status_pembayaran, ['settlement', 'paid']) && $order->status_pesanan != 'dibatalkan')
                @php
                    $statusSteps = [
                        'diproses' => 1,
                        'sedang_dibuat' => 2,
                        'siap_diambil' => 3,
                        'dikirim' => 3,
                        'selesai' => 4
                    ];
                    $currentStep = $statusSteps[$order->status_pesanan] ?? 1;
                    
                    // Illustration mapping
                    $illustration = [
                        'diproses' => ['icon' => 'ph-receipt', 'title' => 'Pesanan Diproses', 'desc' => 'Pembayaran dikonfirmasi, admin sedang memproses pesanan Anda.'],
                        'sedang_dibuat' => ['icon' => 'ph-cake', 'title' => 'Kue Sedang Dibuat', 'desc' => 'Dapur kami sedang memproduksi pesanan lezat Anda.'],
                        'siap_diambil' => ['icon' => 'ph-package', 'title' => 'Siap Diambil', 'desc' => 'Pesanan Anda sudah selesai dan siap diambil di toko.'],
                        'dikirim' => ['icon' => 'ph-truck', 'title' => 'Pesanan Dikirim', 'desc' => 'Kurir sedang mengantarkan pesanan ke alamat Anda.'],
                        'selesai' => ['icon' => 'ph-check-circle', 'title' => 'Pesanan Selesai', 'desc' => 'Terima kasih! Pesanan telah berhasil diterima.'],
                    ][$order->status_pesanan] ?? ['icon' => 'ph-receipt', 'title' => 'Pesanan Diproses', 'desc' => 'Pesanan sedang diproses.'];
                @endphp
                
                <div class="mb-10 rounded-2xl p-6 border" style="background-color: rgba(255, 247, 237, 0.5); border-color: #ffedd5;">
                    <div class="flex flex-col md:flex-row items-center gap-6 mb-8">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shrink-0 shadow-sm" style="background-color: #ffedd5; color: #ea580c;">
                            <i class="ph-fill {{ $illustration['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-dark">{{ $illustration['title'] }}</h3>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $illustration['desc'] }}</p>
                        </div>
                    </div>

                    <!-- Stepper -->
                    <div class="relative flex items-center justify-between w-full">
                        <!-- Progress Bar Line background -->
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-gray-200 z-0 rounded-full"></div>
                        <!-- Active Progress Bar Line -->
                        @php
                            $percentage = [
                                1 => '0%',
                                2 => '33.33%',
                                3 => '66.66%',
                                4 => '100%'
                            ][$currentStep] ?? '0%';
                        @endphp
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 z-0 rounded-full transition-all duration-500" style="width: {{ $percentage }}; background-color: #ea580c;"></div>

                        <!-- Step 1: Diproses -->
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all duration-300"
                                 style="{{ $currentStep >= 1 ? 'background-color: #ea580c; border-color: #ea580c; color: #ffffff; box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2);' : 'background-color: #ffffff; border-color: #cbd5e1; color: #94a3b8;' }}">
                                1
                            </div>
                            <span class="text-xs font-bold mt-2" style="color: {{ $currentStep >= 1 ? '#c2410c' : '#94a3b8' }}">Diproses</span>
                        </div>

                        <!-- Step 2: Dibuat -->
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all duration-300"
                                 style="{{ $currentStep >= 2 ? 'background-color: #ea580c; border-color: #ea580c; color: #ffffff; box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2);' : 'background-color: #ffffff; border-color: #cbd5e1; color: #94a3b8;' }}">
                                2
                            </div>
                            <span class="text-xs font-bold mt-2" style="color: {{ $currentStep >= 2 ? '#c2410c' : '#94a3b8' }}">Dibuat</span>
                        </div>

                        <!-- Step 3: Siap / Dikirim -->
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all duration-300"
                                 style="{{ $currentStep >= 3 ? 'background-color: #ea580c; border-color: #ea580c; color: #ffffff; box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2);' : 'background-color: #ffffff; border-color: #cbd5e1; color: #94a3b8;' }}">
                                3
                            </div>
                            <span class="text-xs font-bold mt-2" style="color: {{ $currentStep >= 3 ? '#c2410c' : '#94a3b8' }}">
                                {{ $order->status_pesanan == 'siap_diambil' ? 'Siap Diambil' : 'Dikirim' }}
                            </span>
                        </div>

                        <!-- Step 4: Selesai -->
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all duration-300"
                                 style="{{ $currentStep >= 4 ? 'background-color: #ea580c; border-color: #ea580c; color: #ffffff; box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2);' : 'background-color: #ffffff; border-color: #cbd5e1; color: #94a3b8;' }}">
                                4
                            </div>
                            <span class="text-xs font-bold mt-2" style="color: {{ $currentStep >= 4 ? '#c2410c' : '#94a3b8' }}">Selesai</span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h4 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider text-gray-400">Informasi Pengiriman</h4>
                    <p class="text-dark">Nama: {{ $order->nama_penerima }}</p>
                    <p class="text-dark mt-1">Nomor: 0{{ $order->nomor_whatsapp }}</p>
                    <p class="text-dark mt-2 leading-relaxed">Alamat: {{ $order->alamat_pengiriman }}</p>
                    
                    @if($order->catatan)
                        <div class="mt-4 bg-yellow-50 p-3 rounded-lg border border-yellow-100 text-sm">
                            <span class="font-semibold text-yellow-800">Catatan:</span>
                            <span class="text-yellow-700">{{ $order->catatan }}</span>
                        </div>
                    @endif
                </div>
                
                <div>
                    <h4 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider text-gray-400">Informasi Pembayaran</h4>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <div class="flex justify-between mb-2 text-sm">
                            <span class="text-gray-500">Metode</span>
                            <span class="font-medium text-dark">{{ isset($order->payment) ? strtoupper($order->payment->metode_pembayaran) : 'Tripay Payment' }}</span>
                        </div>
                        <div class="flex justify-between mb-2 text-sm">
                            <span class="text-gray-500">Status Pembayaran</span>
                            @php
                                $payStatus = $order->payment->status_pembayaran ?? 'pending';
                                $payColor = [
                                    'pending' => 'text-yellow-600',
                                    'paid' => 'text-green-600',
                                    'settlement' => 'text-green-600',
                                    'capture' => 'text-green-600',
                                    'failed' => 'text-red-600',
                                    'expire' => 'text-red-600',
                                    'cancel' => 'text-red-600',
                                    'deny' => 'text-red-600',
                                    'failure' => 'text-red-600',
                                ][$payStatus] ?? 'text-gray-600';

                                $payLabel = [
                                    'pending' => 'Belum Dibayar',
                                    'paid' => 'Sudah Dibayar',
                                    'settlement' => 'Sudah Dibayar',
                                    'capture' => 'Sudah Dibayar',
                                    'failed' => 'Gagal',
                                    'expire' => 'Kadaluarsa',
                                    'cancel' => 'Dibatalkan',
                                    'deny' => 'Ditolak',
                                    'failure' => 'Gagal',
                                ][$payStatus] ?? 'Belum Dibayar';
                            @endphp
                            <span class="font-bold {{ $payColor }}">{{ $payLabel }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <h4 class="font-bold text-dark mb-4 text-sm uppercase tracking-wider text-gray-400">Detail Produk</h4>
            <div class="border border-gray-100 rounded-xl overflow-hidden mb-6">
                <table class="w-full text-left whitespace-nowrap text-sm">
                    <thead class="bg-gray-50 text-gray-500 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Produk</th>
                            <th class="px-6 py-3 font-semibold text-center">Harga</th>
                            <th class="px-6 py-3 font-semibold text-center">Qty</th>
                            <th class="px-6 py-3 font-semibold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->order_items as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 overflow-hidden mr-3">
                                            @if($item->produk && $item->produk->gambar_produks->count() > 0)
                                                <img src="{{ Storage::url($item->produk->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <span class="font-bold text-dark">{{ $item->nama_produk }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center font-medium">{{ $item->jumlah }}</td>
                                <td class="px-6 py-4 text-right font-bold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="flex justify-end">
                <div class="w-full md:w-1/2 space-y-3">
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>Subtotal Produk</span>
                        <span class="font-semibold text-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>Ongkos Kirim</span>
                        <span class="font-semibold text-dark">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-dashed border-gray-200 pt-3 mt-3 flex justify-between items-center">
                        <span class="font-bold text-dark">Total Pembayaran</span>
                        <span class="font-bold text-primary text-xl">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</div>
@endsection
