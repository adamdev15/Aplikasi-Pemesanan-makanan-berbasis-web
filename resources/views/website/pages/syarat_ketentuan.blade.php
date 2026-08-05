@extends('layouts.website')

@section('content')
<div class="bg-orange-50 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-dark mb-4">Syarat & Ketentuan</h1>
        <p class="text-gray-600 text-lg">Peraturan dan ketentuan layanan saat bertransaksi di website kami.</p>
    </div>
</div>
<div class="bg-white py-16 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg text-gray-600 max-w-none">
            <h2 class="text-2xl font-bold text-dark mb-4">Penerimaan Syarat & Ketentuan</h2>
            <p class="mb-6">Dengan menggunakan layanan dan melakukan transaksi di website kami, Anda dianggap telah membaca, memahami, dan menyetujui seluruh isi Syarat & Ketentuan ini.</p>

            <h2 class="text-2xl font-bold text-dark mb-4">Pemesanan & Pembayaran</h2>
            <ul class="list-disc pl-6 mb-6 space-y-2">
                <li>Semua harga yang tercantum di website adalah harga final di luar ongkos kirim.</li>
                <li>Pesanan baru akan diproses setelah kami menerima konfirmasi pembayaran.</li>
                <li>Kami menyediakan pembayaran melalui partner payment gateway (Tripay). Transaksi yang gagal atau kadaluarsa akan secara otomatis membatalkan pesanan.</li>
                <li>Stok produk dapat berubah sewaktu-waktu. Kami berhak membatalkan pesanan (dan mengembalikan dana) jika bahan baku produk habis.</li>
            </ul>

            <h2 class="text-2xl font-bold text-dark mb-4">Pengiriman</h2>
            <ul class="list-disc pl-6 mb-6 space-y-2">
                <li>Pengiriman hanya dilakukan untuk area yang terjangkau oleh kurir instan/sameday karena produk kami adalah makanan basah yang mudah rusak.</li>
                <li>Pastikan alamat pengiriman yang Anda masukkan sudah lengkap dan benar beserta patokannya.</li>
                <li>Kami tidak bertanggung jawab atas keterlambatan atau kerusakan yang murni disebabkan oleh pihak jasa ekspedisi/kurir, namun kami akan membantu proses klaim semampu kami.</li>
            </ul>

            <h2 class="text-2xl font-bold text-dark mb-4">Hak Kekayaan Intelektual</h2>
            <p class="mb-6">Seluruh konten di website ini, termasuk namun tidak terbatas pada teks, gambar produk, logo, dan desain grafis, adalah milik toko kami dan dilindungi oleh undang-undang. Dilarang menyalin atau menggunakan ulang tanpa izin tertulis dari pihak kami.</p>
        </div>
    </div>
</div>
@endsection
