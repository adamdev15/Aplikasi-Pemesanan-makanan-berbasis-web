@extends('website.layouts.app')

@section('title', 'Detail Pesanan')
@section('meta_description', 'Detail pesanan GHEZKA KUE beserta status pembayaran dan timeline pengiriman.')
@section('breadcrumb', true)

@section('content')
@include('website.components.dummy-data')

@php
    $invoice = 'INV-20260731-0012';
    $breadcrumb = ['Riwayat Pesanan' => url('/pesanan'), $invoice => null];

    $items = [
        ['produk' => $produkTerbaru[0], 'qty' => 6],
        ['produk' => $produkTerbaru[1], 'qty' => 4],
        ['produk' => $produkTerbaru[4], 'qty' => 1],
    ];
    $subtotal = collect($items)->sum(fn ($i) => $i['produk']['harga'] * $i['qty']);
    $ongkir = 10000;

    $timeline = [
        ['label' => 'Pesanan Dibuat',      'waktu' => '31 Jul 2026, 09:14', 'selesai' => true],
        ['label' => 'Pembayaran Diterima', 'waktu' => '31 Jul 2026, 09:21', 'selesai' => true],
        ['label' => 'Pesanan Diproses',    'waktu' => '31 Jul 2026, 10:05', 'selesai' => true],
        ['label' => 'Dikirim',             'waktu' => '31 Jul 2026, 12:40', 'selesai' => true],
        ['label' => 'Selesai',             'waktu' => 'Menunggu konfirmasi', 'selesai' => false],
    ];
@endphp

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="grid grid-cols-[minmax(0,1fr)_auto] items-start gap-4 sm:flex sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h1 class="truncate text-xl font-extrabold tracking-tight text-gray-900 sm:text-2xl">{{ $invoice }}</h1>
            <p class="mt-1 text-sm text-gray-500">Dibuat 31 Juli 2026, 09:14 WIB</p>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            @include('website.components.status-badge', ['status' => 'paid', 'label' => 'Lunas'])
            @include('website.components.status-badge', ['status' => 'dikirim', 'label' => 'Dikirim'])
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-6">
            {{-- Data pemesan --}}
            <section class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-base font-extrabold text-gray-900">Data Pemesan</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-xs text-gray-500">Nama Penerima</dt><dd class="mt-0.5 text-sm font-semibold text-gray-900">Rina Wulandari</dd></div>
                    <div><dt class="text-xs text-gray-500">Nomor WhatsApp</dt><dd class="mt-0.5 text-sm font-semibold text-gray-900">0812-3456-7890</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-500">Alamat Pengiriman</dt><dd class="mt-0.5 text-sm leading-relaxed text-gray-800">Jl. Cihampelas No. 128, RT 03/RW 05, Coblong, Kota Bandung, Jawa Barat 40131</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-500">Catatan</dt><dd class="mt-0.5 text-sm text-gray-800">Tolong titip ke satpam jika rumah kosong.</dd></div>
                </dl>
            </section>

            {{-- Daftar produk --}}
            <section class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <h2 class="border-b border-gray-100 px-6 py-4 text-base font-extrabold text-gray-900">Daftar Produk</h2>
                <ul class="divide-y divide-gray-100">
                    @foreach ($items as $i)
                        <li class="flex items-center gap-3 px-6 py-4">
                            <img src="{{ $i['produk']['foto'] }}" alt="{{ $i['produk']['nama'] }}" loading="lazy" class="h-14 w-14 shrink-0 rounded-2xl object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-gray-900">{{ $i['produk']['nama'] }}</p>
                                <p class="text-xs text-gray-500">{{ $i['qty'] }} &times; Rp {{ number_format($i['produk']['harga'], 0, ',', '.') }}</p>
                            </div>
                            <span class="shrink-0 text-sm font-extrabold text-gray-900">Rp {{ number_format($i['produk']['harga'] * $i['qty'], 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="space-y-3 bg-gray-50 px-6 py-5 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd class="font-semibold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Ongkir</dt><dd class="font-semibold text-gray-900">Rp {{ number_format($ongkir, 0, ',', '.') }}</dd></div>
                    <div class="flex items-baseline justify-between border-t border-dashed border-gray-200 pt-3">
                        <dt class="font-bold text-gray-900">Total</dt>
                        <dd class="text-xl font-extrabold text-orange-600">Rp {{ number_format($subtotal + $ongkir, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        {{-- Timeline --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <section class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-base font-extrabold text-gray-900">Riwayat Status</h2>
                <ol class="mt-5 space-y-0">
                    @foreach ($timeline as $t)
                        <li class="relative flex gap-4 pb-6 last:pb-0">
                            @unless ($loop->last)
                                <span class="absolute left-[11px] top-6 h-full w-0.5 {{ $t['selesai'] ? 'bg-orange-300' : 'bg-gray-200' }}"></span>
                            @endunless
                            <span class="relative z-10 mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $t['selesai'] ? 'bg-orange-500 text-white' : 'border-2 border-gray-200 bg-white' }}">
                                @if ($t['selesai'])
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-bold {{ $t['selesai'] ? 'text-gray-900' : 'text-gray-400' }}">{{ $t['label'] }}</span>
                                <span class="block text-xs text-gray-500">{{ $t['waktu'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-5 space-y-2 border-t border-dashed border-gray-200 pt-5">
                    <a href="{{ url('/pesanan/'.$invoice.'/invoice') }}"
                       class="block rounded-2xl border border-gray-200 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                        Download Invoice
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
                       class="block rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3 text-center text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.02]">
                        Hubungi Admin
                    </a>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
