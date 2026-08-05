@extends('layouts.website')

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-dark mb-8">Riwayat Pesanan</h1>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-dark">Daftar Transaksi</h3>
            </div>
            
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-gray-50/50 text-gray-500 text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Invoice / Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Total Pembayaran</th>
                            <th class="px-6 py-4 font-semibold">Status Pembayaran</th>
                            <th class="px-6 py-4 font-semibold">Status Pesanan</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-dark">{{ $order->nomor_invoice }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-primary">
                                    Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $payStatus = $order->payment->status_pembayaran ?? 'pending';
                                        $payColor = [
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'paid' => 'bg-green-100 text-green-700',
                                            'settlement' => 'bg-green-100 text-green-700',
                                            'capture' => 'bg-green-100 text-green-700',
                                            'failed' => 'bg-red-100 text-red-700',
                                            'expire' => 'bg-red-100 text-red-700',
                                            'cancel' => 'bg-red-100 text-red-700',
                                            'deny' => 'bg-red-100 text-red-700',
                                            'failure' => 'bg-red-100 text-red-700',
                                        ][$payStatus] ?? 'bg-gray-100 text-gray-700';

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
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $payColor }}">
                                        {{ $payLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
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
                                    <span class="px-3 py-1 text-xs font-bold rounded-lg border {{ $ordColor }}">
                                        {{ ucwords(str_replace('_', ' ', $ordStatus)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('pesanan.show', $order->nomor_invoice) }}" class="inline-flex items-center text-sm font-semibold text-primary hover:text-orange-700 bg-orange-50 hover:bg-orange-100 px-4 py-2 rounded-lg transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                        <i class="ph ph-receipt text-3xl"></i>
                                    </div>
                                    <p class="text-gray-500 font-medium">Belum ada riwayat pesanan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($orders->hasPages())
                <div class="p-6 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
        
    </div>
</div>
@endsection
