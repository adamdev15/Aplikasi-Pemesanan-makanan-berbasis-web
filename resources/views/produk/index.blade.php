@extends('website.layouts.app')

@section('title', 'Katalog Produk')
@section('meta_description', 'Katalog lengkap makanan dan cemilan rumahan GHEZKA KUE: risol, pastel, lemper, kue basah, snack box, dan minuman.')
@section('breadcrumb', true)

@php $breadcrumb = ['Produk' => url('/produk')]; @endphp

@section('content')
@include('website.components.dummy-data')

@php
    $produkList = array_merge($produkTerbaru, $produkTerbaru); // data contoh
    $kategoriAktif = request('kategori');
    $sortAktif = request('sort', 'terbaru');
@endphp

<div id="katalog" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="mb-8">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Katalog Produk</h1>
        <p class="mt-1.5 text-sm text-gray-500">{{ count($produkList) }} produk siap dipesan hari ini.</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
        {{-- Sidebar filter --}}
        <aside x-data="{ open: false }" class="lg:sticky lg:top-24 lg:self-start">
            <button @click="open = !open" class="mb-3 flex w-full items-center justify-between rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 lg:hidden">
                Filter &amp; Urutkan
                <svg class="h-5 w-5 transition" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m6 9 6 6 6-6"/></svg>
            </button>

            <form method="GET" action="{{ url('/produk') }}" x-show="open || window.innerWidth >= 1024" x-cloak
                  class="space-y-5 rounded-3xl border border-gray-100 bg-white p-5 shadow-sm">
                <div>
                    <label for="q" class="text-xs font-bold uppercase tracking-wider text-gray-500">Cari</label>
                    <div class="relative mt-2">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                        <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama produk..."
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                    </div>
                </div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Kategori</span>
                    <div class="mt-2 space-y-1">
                        <label class="flex cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-sm transition hover:bg-orange-50">
                            <input type="radio" name="kategori" value="" @checked(!$kategoriAktif) class="accent-orange-500">
                            <span class="text-gray-700">Semua Kategori</span>
                        </label>
                        @foreach ($kategoriList as $kat)
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2 text-sm transition hover:bg-orange-50">
                                <input type="radio" name="kategori" value="{{ $kat['slug'] }}" @checked($kategoriAktif === $kat['slug']) class="accent-orange-500">
                                <span class="min-w-0 flex-1 truncate text-gray-700">{{ $kat['nama'] }}</span>
                                <span class="shrink-0 text-xs text-gray-400">{{ $kat['jumlah'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="sort" class="text-xs font-bold uppercase tracking-wider text-gray-500">Urutkan</label>
                    <select id="sort" name="sort" class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm outline-none focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                        <option value="terbaru" @selected($sortAktif === 'terbaru')>Terbaru</option>
                        <option value="termurah" @selected($sortAktif === 'termurah')>Harga Termurah</option>
                        <option value="termahal" @selected($sortAktif === 'termahal')>Harga Tertinggi</option>
                        <option value="terlaris" @selected($sortAktif === 'terlaris')>Terlaris</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-1">
                    <a href="{{ url('/produk') }}" class="rounded-xl border border-gray-200 py-2.5 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50">Reset</a>
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 py-2.5 text-sm font-semibold text-white shadow-lg shadow-orange-500/20 transition hover:scale-[1.03]">Terapkan</button>
                </div>
            </form>
        </aside>

        {{-- Grid produk --}}
        <div>
            @if (count($produkList))
                <div class="grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($produkList as $produk)
                        @include('website.components.product-card', ['produk' => $produk])
                    @endforeach
                </div>

                {{-- Pagination (ganti dengan {{ $produk->links() }} pada implementasi Laravel) --}}
                <nav aria-label="Pagination" class="mt-10 flex justify-center">
                    <ul class="flex items-center gap-1.5">
                        <li><span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-300">&larr;</span></li>
                        @foreach ([1, 2, 3] as $page)
                            <li>
                                <a href="?page={{ $page }}"
                                   class="flex h-10 w-10 items-center justify-center rounded-xl text-sm font-semibold transition {{ $page === 1 ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-lg shadow-orange-500/25' : 'border border-gray-200 bg-white text-gray-600 hover:border-orange-300 hover:text-orange-600' }}">
                                    {{ $page }}
                                </a>
                            </li>
                        @endforeach
                        <li><a href="?page=2" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 transition hover:border-orange-300 hover:text-orange-600">&rarr;</a></li>
                    </ul>
                </nav>
            @else
                @include('website.components.empty-state', [
                    'judul' => 'Produk tidak ditemukan',
                    'pesan' => 'Coba ubah kata kunci pencarian atau pilih kategori lain.',
                    'aksiLabel' => 'Lihat semua produk',
                    'aksiUrl' => url('/produk'),
                ])
            @endif
        </div>
    </div>
</div>
@endsection
