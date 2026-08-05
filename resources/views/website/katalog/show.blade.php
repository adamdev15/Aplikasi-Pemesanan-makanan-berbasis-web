@extends('layouts.website')

@section('content')
<div class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-primary"><i class="ph ph-house"></i></a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('katalog.index') }}" class="hover:text-primary">Katalog Produk</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="font-semibold text-dark">{{ $produk->nama_produk }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">
            <!-- Product Images -->
            <div class="space-y-4">
                <div class="aspect-[4/3] rounded-2xl overflow-hidden border border-gray-100 shadow-sm bg-gray-50">
                    @if($produk->gambar_produks->count() > 0)
                        <img src="{{ Storage::url($produk->gambar_produks->first()->path_gambar) }}" id="main-image" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <i class="ph ph-image text-6xl"></i>
                        </div>
                    @endif
                </div>
                
                @if($produk->gambar_produks->count() > 1)
                <div class="grid grid-cols-4 gap-4">
                    @foreach($produk->gambar_produks as $img)
                        <div class="aspect-square rounded-xl overflow-hidden border-2 cursor-pointer hover:border-primary transition-colors thumbnail" onclick="document.getElementById('main-image').src='{{ Storage::url($img->path_gambar) }}'">
                            <img src="{{ Storage::url($img->path_gambar) }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="flex flex-col">
                <div class="mb-4 flex items-center space-x-3">
                    <span class="bg-orange-50 text-primary text-xs font-bold px-3 py-1 rounded-full">{{ $produk->kategori->nama_kategori }}</span>
                    @if($produk->produk_unggulan)
                        <span class="bg-secondary text-dark text-xs font-bold px-3 py-1 rounded-full">Unggulan</span>
                    @endif
                </div>
                
                <h1 class="text-3xl md:text-4xl font-bold text-dark mb-4">{{ $produk->nama_produk }}</h1>
                
                <div class="flex items-center space-x-4 mb-6 pb-6 border-b border-gray-100">
                    <div class="flex items-center text-yellow-400">
                        <i class="ph ph-star-fill text-lg"></i>
                        <span class="font-bold text-dark ml-1 mt-0.5">4.8</span>
                        <span class="text-gray-400 text-sm ml-1 mt-0.5">(150 ulasan)</span>
                    </div>
                    <div class="text-gray-300">|</div>
                    <div class="text-sm text-gray-500">
                        Terjual <span class="font-bold text-dark">500+</span>
                    </div>
                </div>

                <div class="text-3xl font-bold text-primary mb-8">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>
                
                <div class="prose prose-sm text-gray-600 mb-8 max-w-none">
                    <h3 class="font-bold text-dark text-lg mb-2">Deskripsi Produk</h3>
                    <p>{{ $produk->deskripsi }}</p>
                </div>
                
                <div class="flex items-center space-x-6 mb-8 text-sm text-gray-600">
                    <div class="flex items-center">
                        <i class="ph ph-package text-xl text-primary mr-2"></i>
                        <span>Berat: <b>{{ $produk->berat ?? 0 }} gr</b></span>
                    </div>
                    <div class="flex items-center">
                        <i class="ph ph-stack text-xl text-primary mr-2"></i>
                        <span>Stok: <b>{{ $produk->stok }} tersedia</b></span>
                    </div>
                </div>

                <div class="mt-auto bg-gray-50 p-6 rounded-2xl border border-gray-100">
                    @if($produk->stok > 0)
                        <form action="{{ route('keranjang.store', $produk->id) }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                            @csrf
                            <div class="flex items-center border border-gray-300 rounded-xl bg-white w-32 h-12">
                                <button type="button" onclick="decreaseQty()" class="w-10 h-full flex items-center justify-center text-gray-500 hover:text-primary hover:bg-gray-50 rounded-l-xl transition-colors">
                                    <i class="ph ph-minus font-bold"></i>
                                </button>
                                <input type="number" name="jumlah" id="qty" value="1" min="1" max="{{ $produk->stok }}" class="w-full h-full text-center border-none focus:ring-0 font-bold p-0 text-dark">
                                <button type="button" onclick="increaseQty({{ $produk->stok }})" class="w-10 h-full flex items-center justify-center text-gray-500 hover:text-primary hover:bg-gray-50 rounded-r-xl transition-colors">
                                    <i class="ph ph-plus font-bold"></i>
                                </button>
                            </div>
                            <div class="flex-1 flex flex-col sm:flex-row gap-3">
                                <button type="button" onclick="addToCart(event, 'form-cart-main')" class="flex-1 bg-white border-2 border-primary text-primary hover:bg-orange-50 font-semibold h-12 rounded-xl transition-all flex items-center justify-center transform hover:-translate-y-0.5">
                                    <i class="ph ph-shopping-cart-simple mr-2 text-xl"></i> + Keranjang
                                </button>
                                <button type="submit" class="flex-1 bg-primary hover:bg-orange-600 text-white font-semibold h-12 rounded-xl shadow-lg shadow-orange-200 transition-all flex items-center justify-center transform hover:-translate-y-0.5">
                                    Beli Sekarang
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="bg-red-50 text-red-600 p-4 rounded-xl flex items-center justify-center font-semibold">
                            <i class="ph ph-warning-circle mr-2 text-xl"></i> Maaf, stok produk sedang habis.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($produkTerkait->count() > 0)
        <div class="border-t border-gray-100 pt-16">
            <div class="flex justify-between items-end mb-8">
                <h2 class="text-2xl font-bold text-dark">Produk Serupa</h2>
                <a href="{{ route('katalog.index', ['kategori' => $produk->kategori->slug]) }}" class="text-sm font-semibold text-primary hover:text-orange-700 flex items-center">
                    Lihat Semua <i class="ph ph-arrow-right ml-1"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($produkTerkait as $p)
                    <!-- Copy product card structure from index -->
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group flex flex-col h-full">
                        <a href="{{ route('katalog.show', $p->slug) }}" class="block relative overflow-hidden aspect-[4/3]">
                            @if($p->gambar_produks->count() > 0)
                                <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                    <i class="ph ph-image text-4xl"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-5 flex flex-col flex-1">
                            <a href="{{ route('katalog.show', $p->slug) }}" class="font-bold text-dark hover:text-primary text-lg mb-2 line-clamp-1 transition-colors">
                                {{ $p->nama_produk }}
                            </a>
                            <div class="mt-auto pt-4 border-t border-gray-100 border-dashed">
                                <div class="font-bold text-primary text-xl mb-4">
                                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </div>
                                @if($p->stok > 0)
                                    <div class="flex gap-2">
                                        <form action="{{ route('keranjang.store', $p->id) }}" method="POST" id="form-cart-terkait-{{ $p->id }}" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="button" onclick="addToCart(event, 'form-cart-terkait-{{ $p->id }}')" class="w-full bg-white border border-gray-200 hover:border-primary text-dark hover:text-primary hover:bg-orange-50 font-semibold py-2 rounded-xl transition-all flex items-center justify-center text-xs">
                                                <i class="ph ph-shopping-cart-simple mr-1 text-base"></i> + Keranjang
                                            </button>
                                        </form>
                                        <form action="{{ route('keranjang.store', $p->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-semibold py-2 rounded-xl transition-all flex items-center justify-center text-xs shadow-sm">
                                                Beli Sekarang
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <button disabled class="w-full bg-gray-100 text-gray-400 font-semibold py-2.5 rounded-xl cursor-not-allowed text-sm">
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
        
    </div>
</div>

<script>
    function increaseQty(max) {
        let input = document.getElementById('qty');
        if(parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }
    function decreaseQty() {
        let input = document.getElementById('qty');
        if(parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
</script>
@endsection
