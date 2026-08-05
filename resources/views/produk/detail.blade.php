@extends('website.layouts.app')

@section('title', 'Risol Mayo Smoked Beef')
@section('meta_description', 'Risol mayo smoked beef GHEZKA KUE, isi melimpah dan renyah. Dibuat fresh setiap hari.')
@section('breadcrumb', true)

@section('content')
@include('website.components.dummy-data')

@php
    $produk = $produkTerbaru[0];
    $breadcrumb = ['Produk' => url('/produk'), $produk['nama'] => null];
    $galeri = [
        $produk['foto'],
        'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=900&q=70',
        'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=900&q=70',
        'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=900&q=70',
    ];
    $terkait = array_slice($produkTerbaru, 1, 4);
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
     x-data="{
        foto: @js($galeri[0]),
        qty: 1,
        harga: {{ $produk['harga'] }},
        stok: {{ $produk['stok'] }},
        loading: false,
        get subtotal() { return this.qty * this.harga },
        tambah(n) { const v = this.qty + n; if (v >= 1 && v <= this.stok) this.qty = v },
        async keKeranjang(beli = false) {
            this.loading = true;
            try {
                await GK.post('{{ url('/keranjang/tambah') }}', { produk_id: {{ $produk['id'] }}, qty: this.qty });
                if (beli) { window.location = '{{ url('/checkout') }}'; return; }
                GK.toast.fire({ icon: 'success', title: 'Ditambahkan ke keranjang' });
            } catch (e) { GK.toast.fire({ icon: 'error', title: 'Gagal menambahkan' }) }
            this.loading = false;
        }
     }">

    <div class="grid gap-8 lg:grid-cols-2 lg:gap-12">
        {{-- Galeri --}}
        <div>
            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <img :src="foto" alt="{{ $produk['nama'] }}" class="aspect-square w-full object-cover transition duration-300">
            </div>
            <div class="mt-3 grid grid-cols-4 gap-3">
                @foreach ($galeri as $g)
                    <button type="button" @click="foto = @js($g)"
                            class="overflow-hidden rounded-2xl border-2 transition"
                            :class="foto === @js($g) ? 'border-orange-500' : 'border-transparent hover:border-orange-200'">
                        <img src="{{ $g }}" alt="Foto produk {{ $loop->iteration }}" loading="lazy" class="aspect-square w-full object-cover">
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Info --}}
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-600">{{ $produk['kategori'] }}</span>
                @if ($produk['terlaris'])
                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">Terlaris</span>
                @endif
            </div>

            <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">{{ $produk['nama'] }}</h1>

            <div class="mt-3 flex items-center gap-3">
                <div class="flex gap-0.5 text-amber-400">
                    @for ($i = 0; $i < 5; $i++)
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19z"/></svg>
                    @endfor
                </div>
                <span class="text-xs text-gray-500">4.9 &middot; {{ number_format($produk['terjual'], 0, ',', '.') }} terjual</span>
            </div>

            <p class="mt-5 text-3xl font-extrabold text-orange-600">Rp {{ number_format($produk['harga'], 0, ',', '.') }}
                <span class="text-sm font-medium text-gray-500">/ {{ $produk['satuan'] }}</span>
            </p>

            <dl class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-gray-50 p-3.5">
                    <dt class="text-xs text-gray-500">Stok</dt>
                    <dd class="mt-0.5 text-sm font-bold {{ $produk['stok'] > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                        {{ $produk['stok'] > 0 ? $produk['stok'].' tersedia' : 'Habis' }}
                    </dd>
                </div>
                <div class="rounded-2xl bg-gray-50 p-3.5">
                    <dt class="text-xs text-gray-500">Kategori</dt>
                    <dd class="mt-0.5 truncate text-sm font-bold text-gray-800">{{ $produk['kategori'] }}</dd>
                </div>
                <div class="col-span-2 rounded-2xl bg-gray-50 p-3.5 sm:col-span-1">
                    <dt class="text-xs text-gray-500">Pengiriman</dt>
                    <dd class="mt-0.5 text-sm font-bold text-gray-800">Hari ini</dd>
                </div>
            </dl>

            <div class="mt-6">
                <h2 class="text-sm font-bold text-gray-900">Deskripsi Produk</h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Risol dengan isian smoked beef premium, keju mozzarella, telur rebus, dan saus mayo creamy.
                    Digoreng dengan tepung panir kasar sehingga renyah di luar dan lembut di dalam.
                    Dibuat fresh setiap pagi tanpa bahan pengawet.
                </p>
            </div>

            {{-- Qty & subtotal --}}
            <div class="mt-7 rounded-3xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <span class="text-sm font-semibold text-gray-700">Jumlah pembelian</span>
                    <div class="flex items-center gap-1 rounded-xl border border-gray-200 p-1">
                        <button type="button" @click="tambah(-1)" aria-label="Kurangi" class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">&minus;</button>
                        <input type="number" x-model.number="qty" min="1" :max="stok" class="w-14 border-0 bg-transparent text-center text-sm font-bold text-gray-900 outline-none">
                        <button type="button" @click="tambah(1)" aria-label="Tambah" class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">+</button>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-dashed border-gray-200 pt-4">
                    <span class="text-sm text-gray-600">Subtotal</span>
                    <span class="text-xl font-extrabold text-orange-600" x-text="GK.rupiah(subtotal)"></span>
                </div>

                <div class="mt-5 grid gap-2.5 sm:grid-cols-2">
                    <button type="button" @click="keKeranjang(false)" :disabled="loading || stok < 1"
                            class="flex items-center justify-center gap-2 rounded-2xl border border-orange-300 bg-orange-50 px-5 py-3.5 text-sm font-bold text-orange-600 transition hover:bg-orange-100 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg x-show="loading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
                        Tambah Keranjang
                    </button>
                    <button type="button" @click="keKeranjang(true)" :disabled="loading || stok < 1"
                            class="rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.02] disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-300 disabled:shadow-none">
                        Beli Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Produk terkait --}}
    <section class="mt-16">
        <h2 class="text-xl font-extrabold tracking-tight text-gray-900 sm:text-2xl">Produk Terkait</h2>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
            @foreach ($terkait as $item)
                @include('website.components.product-card', ['produk' => $item])
            @endforeach
        </div>
    </section>
</div>
@endsection
