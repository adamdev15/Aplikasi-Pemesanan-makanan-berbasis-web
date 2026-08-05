@php
/*
|--------------------------------------------------------------------------
| DATA CONTOH (DUMMY)
|--------------------------------------------------------------------------
| Hapus file ini setelah controller Laravel mengirim data asli.
| Gunakan: @include('website.components.dummy-data')
*/
$fotoDefault = 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=70';

$kategoriList = [
    ['nama' => 'Risol',     'slug' => 'risol',     'jumlah' => 12, 'icon' => '🥟', 'foto' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=70'],
    ['nama' => 'Pastel',    'slug' => 'pastel',    'jumlah' => 8,  'icon' => '🥠', 'foto' => 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=600&q=70'],
    ['nama' => 'Lemper',    'slug' => 'lemper',    'jumlah' => 6,  'icon' => '🍙', 'foto' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=600&q=70'],
    ['nama' => 'Kue Basah', 'slug' => 'kue-basah', 'jumlah' => 18, 'icon' => '🍰', 'foto' => 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=600&q=70'],
    ['nama' => 'Snack Box', 'slug' => 'snack-box', 'jumlah' => 9,  'icon' => '🎁', 'foto' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=600&q=70'],
    ['nama' => 'Minuman',   'slug' => 'minuman',   'jumlah' => 7,  'icon' => '🥤', 'foto' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=600&q=70'],
];

$produkTerbaru = [
    ['id' => 1, 'slug' => 'risol-mayo-smoked-beef', 'nama' => 'Risol Mayo Smoked Beef', 'harga' => 5000,  'stok' => 48, 'kategori' => 'Risol',     'satuan' => 'pcs', 'terbaru' => true,  'terlaris' => true,  'terjual' => 1240, 'foto' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=800&q=70'],
    ['id' => 2, 'slug' => 'pastel-ayam-sayur',      'nama' => 'Pastel Ayam Sayur',      'harga' => 4500,  'stok' => 30, 'kategori' => 'Pastel',    'satuan' => 'pcs', 'terbaru' => true,  'terlaris' => false, 'terjual' => 860,  'foto' => 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?auto=format&fit=crop&w=800&q=70'],
    ['id' => 3, 'slug' => 'lemper-ayam-suwir',      'nama' => 'Lemper Ayam Suwir',      'harga' => 6000,  'stok' => 0,  'kategori' => 'Lemper',    'satuan' => 'pcs', 'terbaru' => false, 'terlaris' => true,  'terjual' => 990,  'foto' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?auto=format&fit=crop&w=800&q=70'],
    ['id' => 4, 'slug' => 'kue-lapis-pandan',       'nama' => 'Kue Lapis Pandan',       'harga' => 7500,  'stok' => 22, 'kategori' => 'Kue Basah', 'satuan' => 'pcs', 'terbaru' => true,  'terlaris' => false, 'terjual' => 410,  'foto' => 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=800&q=70'],
    ['id' => 5, 'slug' => 'snack-box-hemat',        'nama' => 'Snack Box Hemat (4 isi)','harga' => 25000, 'stok' => 15, 'kategori' => 'Snack Box', 'satuan' => 'box', 'terbaru' => true,  'terlaris' => true,  'terjual' => 620,  'foto' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=800&q=70'],
    ['id' => 6, 'slug' => 'es-teh-manis-botol',     'nama' => 'Es Teh Manis Botol',     'harga' => 8000,  'stok' => 60, 'kategori' => 'Minuman',   'satuan' => 'botol','terbaru' => false,'terlaris' => false, 'terjual' => 300,  'foto' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=800&q=70'],
    ['id' => 7, 'slug' => 'onde-onde-wijen',        'nama' => 'Onde-Onde Wijen',        'harga' => 4000,  'stok' => 35, 'kategori' => 'Kue Basah', 'satuan' => 'pcs', 'terbaru' => true,  'terlaris' => false, 'terjual' => 250,  'foto' => 'https://images.unsplash.com/photo-1519676867240-f03562e64548?auto=format&fit=crop&w=800&q=70'],
    ['id' => 8, 'slug' => 'risol-rogut-original',   'nama' => 'Risol Rogut Original',   'harga' => 4500,  'stok' => 41, 'kategori' => 'Risol',     'satuan' => 'pcs', 'terbaru' => false, 'terlaris' => true,  'terjual' => 1500, 'foto' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=800&q=70'],
];

$produkTerlaris = collect($produkTerbaru)->where('terlaris', true)->values()->all();

$testimoni = [
    ['nama' => 'Rina Wulandari', 'rating' => 5, 'komentar' => 'Risol mayo-nya juara! Datang masih fresh dan packing rapi. Sudah langganan tiap arisan.', 'foto' => 'https://i.pravatar.cc/120?img=47'],
    ['nama' => 'Dimas Prayoga',  'rating' => 5, 'komentar' => 'Pesan snack box 50 pcs untuk kantor, semua suka. Harga masuk akal dan tepat waktu.', 'foto' => 'https://i.pravatar.cc/120?img=12'],
    ['nama' => 'Siti Marlina',   'rating' => 4, 'komentar' => 'Kue basahnya lembut, tidak terlalu manis. Adminnya juga fast response banget.', 'foto' => 'https://i.pravatar.cc/120?img=32'],
    ['nama' => 'Bayu Saputra',   'rating' => 5, 'komentar' => 'Pembayaran gampang lewat Midtrans, pesanan langsung diproses. Recommended!', 'foto' => 'https://i.pravatar.cc/120?img=15'],
];

$faq = [
    ['q' => 'Bagaimana cara memesan?', 'a' => 'Pilih produk yang diinginkan, tambahkan ke keranjang, lalu lanjut ke halaman checkout. Isi data penerima dan selesaikan pembayaran.'],
    ['q' => 'Bagaimana cara pembayarannya?', 'a' => 'Pembayaran diproses aman melalui Midtrans: transfer bank, virtual account, e-wallet (GoPay, OVO, Dana), dan QRIS.'],
    ['q' => 'Apakah bisa COD?', 'a' => 'Bisa untuk area Bandung kota dengan minimal pembelian Rp 50.000. Pilih metode COD saat checkout.'],
    ['q' => 'Berapa lama pengiriman?', 'a' => 'Pesanan sebelum pukul 12.00 dikirim di hari yang sama. Area dalam kota 1–3 jam, luar kota 1 hari kerja.'],
    ['q' => 'Apakah menerima pesanan dalam jumlah besar?', 'a' => 'Tentu. Untuk pesanan di atas 100 pcs silakan hubungi WhatsApp kami minimal H-2 agar stok terjamin.'],
];
@endphp
