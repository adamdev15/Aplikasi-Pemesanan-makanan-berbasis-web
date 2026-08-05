@extends('layouts.website')

@section('content')
<div class="bg-orange-50 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-dark mb-4">Kebijakan Pengembalian</h1>
        <p class="text-gray-600 text-lg">Informasi mengenai pengembalian produk atau dana untuk kenyamanan transaksi Anda.</p>
    </div>
</div>
<div class="bg-white py-16 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg text-gray-600 max-w-none">
            <h2 class="text-2xl font-bold text-dark mb-4">1. Ketentuan Umum Pengembalian</h2>
            <p class="mb-6">Mengingat produk yang kami jual adalah makanan matang (kue basah) yang tidak memiliki daya tahan lama, kami <strong>tidak melayani pengembalian barang (retur)</strong> jika pesanan telah diterima dengan baik. Pengembalian atau pembatalan hanya dapat dilakukan pada kondisi tertentu yang dijelaskan di bawah ini.</p>

            <h2 class="text-2xl font-bold text-dark mb-4 mt-8">2. Kondisi yang Dapat Diklaim</h2>
            <ul class="list-disc pl-6 mb-6 space-y-2">
                <li>Produk yang dikirimkan tidak sesuai dengan pesanan Anda (salah produk).</li>
                <li>Produk mengalami kerusakan parah akibat kesalahan dari pihak kurir toko kami.</li>
                <li>Pesanan yang sudah dibayar belum sempat kami proses (status masih Menunggu Pembayaran atau Diproses awal) dan Anda memutuskan untuk membatalkannya.</li>
            </ul>

            <h2 class="text-2xl font-bold text-dark mb-4 mt-8">3. Proses Klaim & Pengembalian Dana (Refund)</h2>
            <p class="mb-6">Jika Anda memenuhi kriteria pengembalian, silakan ikuti langkah berikut:</p>
            <ul class="list-decimal pl-6 mb-6 space-y-2">
                <li>Hubungi layanan pelanggan kami melalui WhatsApp maksimal <strong>3 jam</strong> setelah pesanan diterima.</li>
                <li>Sertakan bukti berupa foto/video produk, foto nomor resi/invoice, serta detail masalah yang dialami.</li>
                <li>Jika klaim disetujui, kami akan memproses pengembalian dana (refund) sejumlah harga produk yang bermasalah.</li>
                <li>Proses pengembalian dana akan memakan waktu maksimal 1x24 jam hari kerja.</li>
            </ul>

            <h2 class="text-2xl font-bold text-dark mb-4 mt-8">4. Pengecualian</h2>
            <p class="mb-6">Klaim tidak berlaku untuk kondisi berikut:</p>
            <ul class="list-disc pl-6 mb-6 space-y-2">
                <li>Kerusakan akibat kelalaian pembeli (misal: terjatuh, disimpan di suhu ruangan terlalu lama hingga basi).</li>
                <li>Klaim yang diajukan lebih dari waktu yang telah ditentukan (3 jam sejak diterima).</li>
                <li>Perubahan pikiran dari pembeli ketika produk sudah dalam tahap produksi (sedang dibuat) atau sedang dalam pengiriman.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
