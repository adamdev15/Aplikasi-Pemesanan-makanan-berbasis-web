@extends('layouts.website')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-primary"><i class="ph ph-house"></i></a></li>
                <li><span class="mx-2">/</span></li>
                <li class="font-semibold text-dark">Katalog Produk</li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filter -->
            <div class="w-full lg:w-1/4">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                    <h3 class="font-bold text-lg text-dark mb-4 border-b pb-4">Filter Pencarian</h3>
                    
                    <form action="{{ route('katalog.index') }}" method="GET" class="space-y-6">
                        <!-- Search Box -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama</label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 pl-10 text-sm" placeholder="Contoh: Risol...">
                                <i class="ph ph-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-lg"></i>
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Kategori</label>
                            <div class="space-y-2">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="kategori" value="" {{ request('kategori') == '' ? 'checked' : '' }} class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                    <span class="ml-2 text-sm text-gray-600">Semua Kategori</span>
                                </label>
                                @foreach($kategoris as $k)
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="kategori" value="{{ $k->slug }}" {{ request('kategori') == $k->slug ? 'checked' : '' }} class="text-primary focus:ring-primary h-4 w-4 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-600">{{ $k->nama_kategori }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Urutkan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Urutkan Berdasarkan</label>
                            <select name="sort" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20 text-sm">
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                                <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">
                            Terapkan Filter
                        </button>
                        
                        @if(request()->hasAny(['search', 'kategori', 'sort']))
                            <a href="{{ route('katalog.index') }}" class="block text-center w-full bg-gray-100 hover:bg-gray-200 text-gray-600 font-semibold py-3 rounded-xl transition-colors mt-2 text-sm">
                                Reset Filter
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="w-full lg:w-3/4">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-dark">Daftar Produk</h2>
                    <span class="text-sm text-gray-500">Menampilkan {{ $produks->total() }} produk</span>
                </div>

                @if($produks->isEmpty())
                    <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                            <i class="ph ph-package text-4xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-dark mb-2">Produk Tidak Ditemukan</h3>
                        <p class="text-gray-500">Maaf, kami tidak dapat menemukan produk yang sesuai dengan filter Anda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($produks as $p)
                            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group flex flex-col h-full">
                                <a href="{{ route('katalog.show', $p->slug) }}" class="block relative overflow-hidden aspect-[4/3]">
                                    @if($p->gambar_produks->count() > 0)
                                        <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                            <i class="ph ph-image text-4xl"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                                        @if($p->produk_unggulan)
                                            <span class="bg-secondary text-dark text-xs font-bold px-3 py-1 rounded-full shadow-sm">Unggulan</span>
                                        @endif
                                        @if($p->stok <= 0)
                                            <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">Habis</span>
                                        @endif
                                    </div>
                                </a>
                                
                                <div class="p-5 flex flex-col flex-1">
                                    <div class="mb-1">
                                        <span class="text-xs text-gray-500 font-medium">{{ $p->kategori->nama_kategori }}</span>
                                    </div>
                                    <a href="{{ route('katalog.show', $p->slug) }}" class="font-bold text-dark hover:text-primary text-lg mb-2 line-clamp-2 transition-colors">
                                        {{ $p->nama_produk }}
                                    </a>
                                    
                                    <div class="mt-auto pt-4 border-t border-gray-100 border-dashed">
                                        <div class="font-bold text-primary text-xl mb-4">
                                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                                        </div>
                                        @if($p->stok > 0)
                                    <div class="flex gap-2">
                                        <form action="{{ route('keranjang.store', $p->id) }}" method="POST" id="form-cart-{{ $p->id }}" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="button" onclick="addToCart(event, 'form-cart-{{ $p->id }}')" class="w-full bg-white border border-gray-200 hover:border-primary text-dark hover:text-primary hover:bg-orange-50 font-semibold py-2 rounded-xl transition-all flex items-center justify-center text-xs">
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

                    <div class="mt-8">
                        {{ $produks->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
