@extends('layouts.website')

@section('content')
<div class="bg-orange-50 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-dark mb-4">Cara Pemesanan</h1>
        <p class="text-gray-600 text-lg">Panduan lengkap langkah demi langkah untuk memesan produk di toko kami.</p>
    </div>
</div>
<div class="bg-white py-16 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-12">
            <div class="flex gap-6 items-start">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center font-bold text-xl shrink-0 shadow-lg shadow-orange-200">1</div>
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-3">Pilih Produk</h3>
                    <p class="text-gray-600 leading-relaxed">Jelajahi halaman katalog kami dan temukan berbagai macam kue basah nusantara yang Anda inginkan. Anda dapat menggunakan fitur pencarian atau menyaring berdasarkan kategori.</p>
                </div>
            </div>
            
            <div class="flex gap-6 items-start">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center font-bold text-xl shrink-0 shadow-lg shadow-orange-200">2</div>
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-3">Masukkan ke Keranjang</h3>
                    <p class="text-gray-600 leading-relaxed">Klik tombol <strong>+ Keranjang</strong> untuk menyimpan produk yang ingin dibeli. Anda juga dapat menentukan jumlah porsi atau kotak yang diinginkan sebelum checkout.</p>
                </div>
            </div>
            
            <div class="flex gap-6 items-start">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center font-bold text-xl shrink-0 shadow-lg shadow-orange-200">3</div>
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-3">Isi Data Pengiriman</h3>
                    <p class="text-gray-600 leading-relaxed">Masuk ke halaman keranjang dan klik <strong>Beli Sekarang</strong>. Anda akan diminta untuk mengisi nama, nomor WhatsApp, serta alamat pengiriman dengan lengkap.</p>
                </div>
            </div>
            
            <div class="flex gap-6 items-start">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center font-bold text-xl shrink-0 shadow-lg shadow-orange-200">4</div>
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-3">Pilih Metode Pembayaran</h3>
                    <p class="text-gray-600 leading-relaxed">Kami bekerjasama dengan Tripay untuk memproses pembayaran secara instan dan otomatis. Anda dapat memilih metode pembayaran dari Transfer Bank (BCA, BNI, BRI, dll), E-Wallet (OVO, Dana, ShopeePay), hingga Minimarket.</p>
                </div>
            </div>
            
            <div class="flex gap-6 items-start">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center font-bold text-xl shrink-0 shadow-lg shadow-orange-200">5</div>
                <div>
                    <h3 class="text-2xl font-bold text-dark mb-3">Lacak Pesanan</h3>
                    <p class="text-gray-600 leading-relaxed">Setelah pembayaran berhasil, pesanan Anda akan langsung kami proses! Anda bisa melacak status pesanan Anda (Diproses, Sedang Dibuat, Dikirim) di halaman <strong>Pesanan Saya</strong>.</p>
                </div>
            </div>
        </div>
        
        <div class="mt-16 bg-orange-50 rounded-2xl p-8 text-center border border-orange-100">
            <h4 class="text-xl font-bold text-dark mb-2">Siap untuk mulai belanja?</h4>
            <p class="text-gray-600 mb-6">Jelajahi produk unggulan kami hari ini.</p>
            <a href="{{ route('katalog.index') }}" class="inline-block bg-primary hover:bg-orange-600 text-white font-semibold px-8 py-3 rounded-xl transition-all">Lihat Katalog</a>
        </div>
    </div>
</div>
@endsection
