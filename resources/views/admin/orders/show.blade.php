@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-primary transition-colors">
                <i class="ph ph-arrow-left text-2xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-dark">Detail Pesanan</h1>
        </div>
        <p class="text-gray-500 mt-1 ml-9">Invoice: <span class="font-bold text-primary">{{ $order->nomor_invoice }}</span></p>
    </div>
    
    <div class="flex items-center gap-3">
        @php
            $ordStatus = $order->status_pesanan;
            $ordColor = [
                'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                'diproses' => 'bg-blue-100 text-blue-700 border-blue-200',
                'sedang_dibuat' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                'siap_diambil' => 'bg-teal-100 text-teal-700 border-teal-200',
                'dikirim' => 'bg-purple-100 text-purple-700 border-purple-200',
                'selesai' => 'bg-green-100 text-green-700 border-green-200',
                'dibatalkan' => 'bg-red-100 text-red-700 border-red-200',
            ][$ordStatus];
        @endphp
        <span class="px-4 py-2 font-bold rounded-xl border {{ $ordColor }}">
            {{ ucwords(str_replace('_', ' ', $ordStatus)) }}
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Order Items & Notes -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Items -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-dark flex items-center">
                    <i class="ph ph-shopping-bag mr-2 text-primary"></i>
                    Daftar Produk
                </h3>
                <span class="text-sm font-semibold text-gray-500">{{ $order->order_items->count() }} Item</span>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($order->order_items as $item)
                <div class="p-6 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden shrink-0">
                        @if($item->produk && $item->produk->gambar_produks->count() > 0)
                            <img src="{{ Storage::url($item->produk->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <i class="ph ph-image text-2xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-dark">{{ $item->nama_produk }}</h4>
                        <div class="text-sm text-gray-500">{{ $item->jumlah }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Summary -->
            <div class="p-6 bg-gray-50/50 border-t border-gray-100 space-y-3">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal Produk</span>
                    <span class="font-semibold text-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Ongkos Kirim</span>
                    <span class="font-semibold text-dark">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                </div>
                <div class="pt-3 border-t border-gray-200 flex justify-between items-center">
                    <span class="font-bold text-dark">Total Pembayaran</span>
                    <span class="text-xl font-bold text-primary">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Notes -->
        @if($order->catatan)
        <div class="bg-yellow-50 rounded-2xl shadow-sm border border-yellow-100 p-6">
            <h3 class="text-sm font-bold text-yellow-800 flex items-center mb-2">
                <i class="ph ph-note-pencil mr-2 text-lg"></i>
                Catatan Pelanggan
            </h3>
            <p class="text-yellow-700 text-sm leading-relaxed">{{ $order->catatan }}</p>
        </div>
        @endif
    </div>

    <!-- Right Column: Customer & Payment Details -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-base font-bold text-dark flex items-center">
                    <i class="ph ph-user mr-2 text-primary"></i>
                    Informasi Pelanggan
                </h3>
            </div>
            <div class="p-5 space-y-4">
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nama Penerima</span>
                    <div class="font-medium text-dark">{{ $order->nama_penerima }}</div>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nomor WhatsApp</span>
                    <div class="font-medium text-dark flex items-center gap-2">
                        {{ $order->nomor_whatsapp }}
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->nomor_whatsapp) }}" target="_blank" class="text-green-500 hover:text-green-600">
                            <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Alamat Pengiriman</span>
                    <div class="font-medium text-gray-600 text-sm leading-relaxed">{{ $order->alamat_pengiriman }}</div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-base font-bold text-dark flex items-center">
                    <i class="ph ph-credit-card mr-2 text-primary"></i>
                    Informasi Pembayaran
                </h3>
            </div>
            <div class="p-5 space-y-4">
                @if($order->payment)
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Status Pembayaran</span>
                        @php
                            $payStatus = $order->payment->status_pembayaran;
                            $payColor = [
                                'pending' => 'text-yellow-600',
                                'settlement' => 'text-green-600',
                                'expire' => 'text-red-600',
                                'cancel' => 'text-red-600',
                            ][$payStatus] ?? 'text-gray-600';
                        @endphp
                        <div class="font-bold {{ $payColor }}">{{ strtoupper($payStatus) }}</div>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Metode Pembayaran</span>
                        <div class="font-medium text-dark">{{ ucwords(str_replace('_', ' ', $order->payment->metode_pembayaran ?? '-')) }}</div>
                    </div>
                    @if($order->payment->transaction_id)
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Transaction ID</span>
                        <div class="font-mono text-xs text-gray-600 break-all">{{ $order->payment->transaction_id }}</div>
                    </div>
                    @endif
                    @if($order->payment->waktu_pembayaran)
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Waktu Pembayaran</span>
                        <div class="font-medium text-dark text-sm">{{ \Carbon\Carbon::parse($order->payment->waktu_pembayaran)->format('d M Y, H:i') }}</div>
                    </div>
                    @endif
                @else
                    <div class="text-center py-4 text-gray-500">
                        <i class="ph ph-warning-circle text-3xl mb-2 text-yellow-500 block"></i>
                        Belum ada data pembayaran untuk pesanan ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
