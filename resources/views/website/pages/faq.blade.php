@extends('layouts.website')

@section('content')
<div class="bg-orange-50 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-dark mb-4">Frequently Asked Questions (FAQ)</h1>
        <p class="text-gray-600 text-lg">Pertanyaan yang sering diajukan seputar produk dan layanan kami.</p>
    </div>
</div>
<div class="bg-white py-16 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-6">
            
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-bold text-dark mb-2">Apakah kuenya selalu ready stock?</h3>
                <p class="text-gray-600">Beberapa kue basah populer kami sediakan ready stock setiap pagi, namun untuk pesanan dalam jumlah besar atau varian tertentu kami menyarankan Anda memesan H-1 agar kami dapat menyiapkan bahan yang segar.</p>
            </div>
            
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-bold text-dark mb-2">Berapa lama ketahanan kue basahnya?</h3>
                <p class="text-gray-600">Karena kue kami dibuat tanpa bahan pengawet, rata-rata kue basah kami hanya bertahan 1 hari di suhu ruang, atau maksimal 2-3 hari jika disimpan dengan benar di dalam lemari es.</p>
            </div>

            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-bold text-dark mb-2">Metode pembayaran apa saja yang tersedia?</h3>
                <p class="text-gray-600">Kami menerima berbagai metode pembayaran melalui sistem otomatis, termasuk Transfer Bank Virtual Account, E-Wallet (OVO, GoPay, Dana, ShopeePay), dan juga pembayaran via Minimarket.</p>
            </div>

            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-bold text-dark mb-2">Apakah bisa memesan kue kustom untuk acara?</h3>
                <p class="text-gray-600">Tentu! Kami menerima pesanan dalam partai besar (snack box) untuk berbagai acara. Silakan hubungi admin kami melalui WhatsApp untuk membicarakan detail pesanan dan harganya.</p>
            </div>

            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <h3 class="text-lg font-bold text-dark mb-2">Bagaimana cara melacak pesanan saya?</h3>
                <p class="text-gray-600">Setelah login, Anda bisa masuk ke menu "Pesanan Saya". Di sana Anda akan melihat riwayat transaksi beserta status pesanan secara real-time (Diproses, Sedang Dibuat, Dikirim, atau Selesai).</p>
            </div>

        </div>
    </div>
</div>
@endsection
