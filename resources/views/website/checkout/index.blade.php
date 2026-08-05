@extends('layouts.website')

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl font-bold text-dark mb-8">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Form Checkout -->
                <div class="w-full lg:w-2/3 space-y-6">
                    
                    <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100">
                        <h3 class="font-bold text-lg text-dark mb-6 border-b pb-4">Informasi Pengiriman</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penerima <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_penerima" value="{{ old('nama_penerima', Auth::user()->nama) }}" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                <input type="text" name="nomor_whatsapp" value="{{ old('nomor_whatsapp', Auth::user()->nomor_whatsapp) }}" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20" placeholder="08...">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat_pengiriman" rows="3" required class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20" placeholder="Nama jalan, gedung, no rumah, RT/RW, kelurahan, kecamatan...">{{ old('alamat_pengiriman', Auth::user()->alamat) }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Pesanan (Opsional)</label>
                            <textarea name="catatan" rows="2" class="w-full rounded-xl border-gray-200 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-20" placeholder="Contoh: Titip di pos satpam..."></textarea>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100">
                        <h3 class="font-bold text-lg text-dark mb-6 border-b pb-4">Metode Pembayaran</h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(isset($channels) && is_array($channels) && !isset($channels['error']))
                                @foreach($channels as $index => $channel)
                                    @if($channel['active'])
                                        <label class="relative flex cursor-pointer rounded-xl border border-gray-200 bg-white p-4 shadow-sm focus:outline-none has-[:checked]:border-primary has-[:checked]:ring-1 has-[:checked]:ring-primary transition-all">
                                            <input type="radio" name="metode_pembayaran" value="{{ $channel['code'] }}" class="sr-only" {{ $index === 0 ? 'checked' : '' }} required>
                                            <div class="flex w-full items-center justify-between">
                                                <div class="flex items-center space-x-3">
                                                    @if(isset($channel['icon_url']))
                                                        <img src="{{ $channel['icon_url'] }}" alt="{{ $channel['name'] }}" class="h-6 object-contain">
                                                    @endif
                                                    <div class="text-sm">
                                                        <p class="font-bold text-dark">{{ $channel['name'] }}</p>
                                                    </div>
                                                </div>
                                                <i class="ph-fill ph-check-circle text-primary text-2xl hidden checked-icon"></i>
                                            </div>
                                        </label>
                                    @endif
                                @endforeach
                            @else
                                <div class="col-span-full bg-red-50 p-4 rounded-xl border border-red-100 text-sm text-red-600">
                                    <p class="font-bold mb-1">Gagal memuat metode pembayaran.</p>
                                    <p>Pesan dari Tripay: {{ $channels['error'] ?? 'Terjadi kesalahan sistem' }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                </div>
                
                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-24">
                        <h3 class="font-bold text-lg text-dark mb-4">Detail Pesanan</h3>
                        
                        <div class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2">
                            @foreach($keranjang->keranjang_items as $item)
                                <div class="flex gap-4">
                                    <div class="w-16 h-16 rounded-lg overflow-hidden border border-gray-100 flex-shrink-0">
                                        @if($item->produk->gambar_produks->count() > 0)
                                            <img src="{{ Storage::url($item->produk->gambar_produks->first()->path_gambar) }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-dark text-sm line-clamp-1">{{ $item->produk->nama_produk }}</h4>
                                        <p class="text-xs text-gray-500">{{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
                                        <p class="font-semibold text-primary text-sm mt-1">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="space-y-3 mb-6 border-t border-gray-100 pt-4 text-sm">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-semibold text-dark">Rp {{ number_format($keranjang->total_harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span class="font-semibold text-green-500">Gratis</span>
                            </div>
                        </div>
                        
                        <div class="border-t border-dashed border-gray-200 pt-6 mb-8">
                            <div class="flex justify-between items-end">
                                <span class="font-bold text-dark text-lg">Total</span>
                                <span class="font-bold text-primary text-2xl">Rp {{ number_format($keranjang->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-primary hover:bg-orange-600 text-white font-semibold py-4 rounded-xl shadow-lg shadow-orange-200 transition-all transform hover:-translate-y-1">
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    /* CSS hack to show check icon only when radio is checked */
    input:checked ~ div i.checked-icon {
        display: block;
    }
</style>
@endsection
