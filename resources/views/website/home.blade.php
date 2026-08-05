@extends('layouts.website')

@section('content')
<!-- Hero Section -->
<section class="relative bg-orange-50 overflow-hidden">
<div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8 py-10 lg:py-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-dark leading-tight mb-6">
                    Makanan & Cemilan <span class="text-primary">Berkualitas</span> Untuk Anda
                </h1>
                <p class="text-lg text-gray-600 mb-8 max-w-lg">
                    Nikmati berbagai pilihan makanan dan cemilan lezat dengan bahan berkualitas, dibuat setiap hari.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('katalog.index') }}" class="bg-primary hover:bg-orange-600 text-white font-semibold px-8 py-4 rounded-xl shadow-lg shadow-orange-200 transition-colors">
                        Belanja Sekarang
                    </a>
                    <a href="{{ route('katalog.index') }}" class="bg-white hover:bg-gray-50 text-dark border border-gray-200 font-semibold px-8 py-4 rounded-xl shadow-sm transition-colors">
                        Lihat Produk
                    </a>
                </div>
            </div>
            
            <div class="relative flex justify-center items-center">
                <img src="{{ asset('images/hero_floating.png') }}" alt="Makanan Nusantara" class="relative z-10 w-full max-w-xl scale-110 lg:scale-125 lg:-ml-10">
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="flex items-center space-x-4">
                <div class="text-primary text-3xl">
                    <i class="ph ph-cooking-pot"></i>
                </div>
                <div>
                    <h4 class="font-bold text-dark">Produk Fresh</h4>
                    <p class="text-xs text-gray-500">Dibuat setiap hari</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-primary text-3xl">
                    <i class="ph ph-medal"></i>
                </div>
                <div>
                    <h4 class="font-bold text-dark">Bahan Pilihan</h4>
                    <p class="text-xs text-gray-500">Kualitas terbaik</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-primary text-3xl">
                    <i class="ph ph-tag"></i>
                </div>
                <div>
                    <h4 class="font-bold text-dark">Harga Terjangkau</h4>
                    <p class="text-xs text-gray-500">Paling bersahabat</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-primary text-3xl">
                    <i class="ph ph-shield-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-dark">Pembayaran Aman</h4>
                    <p class="text-xs text-gray-500">Terjamin 100%</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Populer -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-2xl font-bold text-dark mb-2">KATEGORI POPULER</h2>
                <div class="w-16 h-1 bg-primary rounded"></div>
            </div>
            <a href="{{ route('katalog.index') }}" class="text-sm font-semibold text-primary hover:text-orange-700 flex items-center">
                Lihat Semua <i class="ph ph-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($kategoris->take(6) as $kat)
                <a href="{{ route('katalog.index', ['kategori' => $kat->slug]) }}" class="rounded-2xl p-6 text-center hover:shadow-md hover:border-primary group">
                    <div class="w-16 h-16 mx-auto bg-orange-50 text-primary rounded-full flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors overflow-hidden">
                        @if($kat->gambar)
                            <img src="{{ Storage::url($kat->gambar) }}" alt="{{ $kat->nama_kategori }}" class="w-full h-full object-cover">
                        @else
                            <i class="ph ph-cookie text-3xl"></i>
                        @endif
                    </div>
                    <h3 class="font-semibold text-dark text-sm">{{ $kat->nama_kategori }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Produk Terlaris / Unggulan -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-2xl font-bold text-dark mb-2">PRODUK UNGGULAN</h2>
                <div class="w-16 h-1 bg-primary rounded"></div>
            </div>
            <a href="{{ route('katalog.index') }}" class="text-sm font-semibold text-primary hover:text-orange-700 flex items-center">
                Lihat Semua <i class="ph ph-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($produkUnggulan as $p)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow border border-gray-100 group flex flex-col h-full">
                    <a href="{{ route('katalog.show', $p->slug) }}" class="block relative overflow-hidden aspect-[4/3]">
                        @if($p->gambar_produks->count() > 0)
                            <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <i class="ph ph-image text-4xl"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3 flex flex-col gap-2">
                            <span class="bg-secondary text-dark text-xs font-bold px-3 py-1 rounded-full shadow-sm">Unggulan</span>
                            @if($p->stok <= 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Habis</span>
                            @endif
                        </div>
                    </a>
                    
                    <div class="p-5 flex flex-col flex-1">
                        <div class="mb-1">
                            <a href="{{ route('katalog.index', ['kategori' => $p->kategori->slug]) }}" class="text-xs text-gray-500 hover:text-primary font-medium">{{ $p->kategori->nama_kategori }}</a>
                        </div>
                        <a href="{{ route('katalog.show', $p->slug) }}" class="font-bold text-dark hover:text-primary text-lg mb-2 line-clamp-1 transition-colors">
                            {{ $p->nama_produk }}
                        </a>
                        <div class="flex items-center text-yellow-400 text-sm mb-4">
                            <i class="ph ph-star-fill"></i>
                            <i class="ph ph-star-fill"></i>
                            <i class="ph ph-star-fill"></i>
                            <i class="ph ph-star-fill"></i>
                            <i class="ph ph-star-half-fill"></i>
                            <span class="text-gray-400 text-xs ml-1">(120)</span>
                        </div>
                        <div class="mt-auto">
                            <div class="font-bold text-primary text-xl mb-4">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </div>
                            @if($p->stok > 0)
                                <form action="{{ route('keranjang.store', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="jumlah" value="1">
                                    <button type="submit" class="w-full bg-white border border-gray-200 hover:border-primary text-dark hover:text-primary hover:bg-orange-50 font-semibold py-2.5 rounded-xl transition-all flex items-center justify-center">
                                        <i class="ph ph-shopping-cart-simple mr-2 text-lg"></i> + Keranjang
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full bg-gray-100 text-gray-400 font-semibold py-2.5 rounded-xl cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Banner Diskon -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 rounded-3xl overflow-hidden shadow-xl relative">
            <div class="grid grid-cols-1 md:grid-cols-2 relative z-10">
                <div class="p-12 md:p-16 flex flex-col justify-center">
                    <span class="inline-block bg-primary/20 text-primary rounded-full px-4 py-1 font-semibold tracking-wider mb-4 text-sm w-fit border border-primary/30">PROMO TERBATAS</span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                        Diskon Akhir Pekan!
                    </h2>
                    <p class="text-gray-300 mb-8 max-w-md text-lg">
                        Dapatkan produk pilihan kue basah Nusantara kami dengan penawaran spesial. Pastikan Anda tidak kehabisan stok yang tersedia hari ini.
                    </p>
                    <div>
                        <a href="{{ route('katalog.index') }}" class="inline-block bg-primary text-white font-bold px-8 py-4 rounded-xl shadow-md hover:bg-orange-600 transition-colors">
                            Lihat Promo
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex items-center justify-end relative h-full">
                    <img src="{{ asset('images/cta.png') }}" alt="Promo Spesial" class="h-full object-cover max-h-[28rem] mix-blend-luminosity hover:mix-blend-normal transition-all duration-500">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
