@extends('layouts.website')

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-dark mb-8">Keranjang Belanja</h1>

        @if(!$keranjang || $keranjang->keranjang_items->isEmpty())
            <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-gray-100 max-w-2xl mx-auto mt-10">
                <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
                    <i class="ph ph-shopping-cart text-5xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-3">Keranjang Masih Kosong</h3>
                <p class="text-gray-500 mb-8">Anda belum menambahkan produk apapun ke dalam keranjang. Yuk belanja makanan enak sekarang!</p>
                <a href="{{ route('katalog.index') }}" class="inline-block bg-primary hover:bg-orange-600 text-white font-semibold px-8 py-4 rounded-xl shadow-lg shadow-orange-200 transition-all transform hover:-translate-y-1">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <h3 class="font-bold text-dark">Daftar Produk ({{ $keranjang->keranjang_items->count() }} item)</h3>
                        </div>
                        
                        <div class="divide-y divide-gray-100">
                            @foreach($keranjang->keranjang_items as $item)
                                <div class="p-6 flex flex-col sm:flex-row items-center gap-6 group hover:bg-gray-50/50 transition-colors">
                                    <div class="w-24 h-24 rounded-xl overflow-hidden border border-gray-100 bg-gray-100 flex-shrink-0">
                                        @if($item->produk->gambar_produks->count() > 0)
                                            <img src="{{ Storage::url($item->produk->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <i class="ph ph-image text-3xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="flex-1 w-full text-center sm:text-left">
                                        <a href="{{ route('katalog.show', $item->produk->slug) }}" class="font-bold text-dark hover:text-primary text-lg transition-colors block mb-1">
                                            {{ $item->produk->nama_produk }}
                                        </a>
                                        <p class="text-sm text-gray-500 mb-3">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }} / porsi</p>
                                        
                                        <div class="flex items-center justify-center sm:justify-start">
                                            <form action="{{ route('keranjang.update', $item->id) }}" method="POST" class="flex items-center border border-gray-300 rounded-lg bg-white h-10 w-28">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" name="jumlah" value="{{ $item->jumlah - 1 }}" class="w-8 h-full flex items-center justify-center text-gray-500 hover:text-primary hover:bg-gray-50 rounded-l-lg" {{ $item->jumlah <= 1 ? 'disabled' : '' }}>
                                                    <i class="ph ph-minus font-bold"></i>
                                                </button>
                                                <input type="number" readonly value="{{ $item->jumlah }}" class="w-full h-full text-center border-none text-sm font-bold p-0 text-dark focus:ring-0">
                                                <button type="submit" name="jumlah" value="{{ $item->jumlah + 1 }}" class="w-8 h-full flex items-center justify-center text-gray-500 hover:text-primary hover:bg-gray-50 rounded-r-lg" {{ $item->jumlah >= $item->produk->stok ? 'disabled' : '' }}>
                                                    <i class="ph ph-plus font-bold"></i>
                                                </button>
                                            </form>
                                            
                                            <span class="mx-3 text-gray-300">|</span>
                                            
                                            <form action="{{ route('keranjang.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold flex items-center">
                                                    <i class="ph ph-trash text-lg mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right flex-shrink-0 w-full sm:w-auto text-center sm:text-right mt-4 sm:mt-0">
                                        <p class="text-sm text-gray-500 mb-1">Subtotal</p>
                                        <p class="font-bold text-primary text-xl">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                        <h3 class="font-bold text-lg text-dark mb-6">Ringkasan Belanja</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Total Harga ({{ $keranjang->keranjang_items->sum('jumlah') }} Barang)</span>
                                <span class="font-semibold text-dark">Rp {{ number_format($keranjang->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <div class="border-t border-dashed border-gray-200 pt-6 mb-8">
                            <div class="flex justify-between items-end">
                                <span class="font-bold text-dark text-lg">Total Pembayaran</span>
                                <span class="font-bold text-primary text-2xl">Rp {{ number_format($keranjang->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center bg-primary hover:bg-orange-600 text-white font-semibold py-4 rounded-xl shadow-lg shadow-orange-200 transition-all transform hover:-translate-y-1">
                            Beli Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Rekomendasi Produk -->
        @if(isset($rekomendasiProduk) && $rekomendasiProduk->count() > 0)
            <div class="mt-16 pt-8 border-t border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-dark">Mungkin Anda Suka</h2>
                    <a href="{{ route('katalog.index') }}" class="text-primary hover:text-orange-600 font-semibold text-sm flex items-center">
                        Lihat Semua Katalog <i class="ph ph-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($rekomendasiProduk as $p)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group flex flex-col h-full">
                            <a href="{{ route('katalog.show', $p->slug) }}" class="block relative overflow-hidden aspect-[4/3]">
                                @if($p->gambar_produks->count() > 0)
                                    <img src="{{ Storage::url($p->gambar_produks->first()->path_gambar) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                        <i class="ph ph-image text-4xl"></i>
                                    </div>
                                @endif
                                
                                <div class="absolute top-3 left-3 flex flex-col gap-2">
                                    @if($p->produk_unggulan)
                                        <span class="bg-secondary text-dark text-xs font-bold px-3 py-1 rounded-full shadow-sm">Unggulan</span>
                                    @endif
                                </div>
                            </a>
                            
                            <div class="p-5 flex flex-col flex-1">
                                <div class="mb-1">
                                    <span class="text-xs text-gray-500 font-medium">{{ $p->kategori->nama_kategori ?? 'Umum' }}</span>
                                </div>
                                <a href="{{ route('katalog.show', $p->slug) }}" class="font-bold text-dark hover:text-primary text-base mb-2 line-clamp-2 transition-colors">
                                    {{ $p->nama_produk }}
                                </a>
                                
                                <div class="mt-auto pt-4 border-t border-gray-100 border-dashed">
                                    <div class="font-bold text-primary text-lg mb-4">
                                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                                    </div>
                                    <div class="flex gap-2">
                                        <form action="{{ route('keranjang.store', $p->id) }}" method="POST" id="form-cart-rec-{{ $p->id }}" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="button" onclick="addToCart(event, 'form-cart-rec-{{ $p->id }}')" class="w-full bg-white border border-gray-200 hover:border-primary text-dark hover:text-primary hover:bg-orange-50 font-semibold py-2 rounded-xl transition-all flex items-center justify-center text-xs">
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
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
    </div>
</div>
@endsection
