@extends('layouts.website')

@section('content')
<!-- Hero About Section -->
<section class="relative bg-dark text-white overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://tse2.mm.bing.net/th/id/OIP._fuFtyE5Wgid33LtKwKEYAHaEa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3')] bg-cover bg-center opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
        <div class="w-20 h-20 bg-primary rounded-full flex items-center justify-center font-bold text-4xl text-white shadow-xl mx-auto mb-6">
            GK
        </div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang Ghezka Kue</h1>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto">
            Menghadirkan kelezatan autentik di setiap gigitan sejak awal kami berdiri. Komitmen kami adalah kualitas dan kepuasan Anda.
        </p>
    </div>
</section>

<!-- Story Section -->
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <img src="https://tse2.mm.bing.net/th/id/OIP._fuFtyE5Wgid33LtKwKEYAHaEa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Our Story" class="rounded-2xl shadow-2xl relative z-10 w-full h-[500px] object-cover">
                <div class="absolute -bottom-8 -right-8 w-64 h-64 bg-orange-100 rounded-full z-0 blur-2xl"></div>
                
                <!-- Floating Card -->
                <div class="absolute bottom-10 -left-10 bg-white p-6 rounded-2xl shadow-xl z-20 hidden md:block border border-gray-100">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                            <i class="ph ph-check-circle text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark text-lg">100% Halal</h4>
                            <p class="text-sm text-gray-500">Sertifikasi & Kualitas</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <span class="text-primary font-semibold tracking-wider text-sm mb-2 block">CERITA KAMI</span>
                <h2 class="text-3xl md:text-4xl font-bold text-dark mb-6 leading-tight">
                    Berawal dari Resep Keluarga yang Penuh Cinta
                </h2>
                <div class="prose prose-lg text-gray-600">
                    <p class="mb-4">
                        Ghezka Kue lahir dari kecintaan kami terhadap tradisi kuliner keluarga. Setiap resep yang kami hadirkan bukan sekadar makanan, melainkan cerita yang diturunkan dari generasi ke generasi.
                    </p>
                    <p class="mb-6">
                        Kami percaya bahwa makanan lezat berawal dari bahan baku terbaik. Oleh karena itu, kami secara ketat menyeleksi setiap bahan—dari tepung berkualitas, gula murni, hingga cokelat pilihan—untuk memastikan setiap gigitan menghadirkan pengalaman rasa yang tak terlupakan.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6 mt-8">
                        <div>
                            <div class="text-3xl font-bold text-primary mb-1">50+</div>
                            <p class="text-sm font-semibold text-dark">Varian Produk</p>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-primary mb-1">1000+</div>
                            <p class="text-sm font-semibold text-dark">Pelanggan Puas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16 bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary font-semibold tracking-wider text-sm mb-2 block">NILAI KAMI</span>
            <h2 class="text-3xl font-bold text-dark">Mengapa Memilih Kami?</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Value 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 bg-orange-50 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ph ph-medal text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Bahan Premium</h3>
                <p class="text-gray-500 text-sm">
                    Kami hanya menggunakan bahan-bahan segar dan berkualitas tinggi, tanpa pengawet buatan, untuk menjamin keamanan dan rasa.
                </p>
            </div>
            
            <!-- Value 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 bg-orange-50 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ph ph-cooking-pot text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Dibuat Fresh</h3>
                <p class="text-gray-500 text-sm">
                    Semua pesanan Anda dibuat fresh di hari yang sama dengan pengiriman (freshly baked/made) untuk menjaga tekstur dan rasa.
                </p>
            </div>
            
            <!-- Value 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 bg-orange-50 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ph ph-heart text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Pelayanan Sepenuh Hati</h3>
                <p class="text-gray-500 text-sm">
                    Kepuasan Anda adalah prioritas kami. Kami memastikan setiap pesanan dikemas dengan aman dan rapi hingga sampai di tangan Anda.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-900 rounded-3xl p-10 md:p-16 text-center text-white shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-primary opacity-10 rounded-full blur-2xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-primary opacity-10 rounded-full blur-2xl"></div>
            
            <div class="relative z-10">
                <span class="inline-block bg-primary/20 text-primary rounded-full px-4 py-1 font-semibold tracking-wider mb-4 text-sm w-fit border border-primary/30">PENAWARAN SPESIAL</span>
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap untuk Mencicipi?</h2>
                <p class="text-gray-300 mb-8 max-w-2xl mx-auto text-lg">
                    Jangan hanya mendengar dari kami. Pesan sekarang dan buktikan sendiri kelezatan produk Ghezka Kue!
                </p>
                <a href="{{ route('katalog.index') }}" class="inline-block bg-primary text-white font-bold px-10 py-4 rounded-xl shadow-lg hover:bg-orange-600 transition-colors">
                    Lihat Produk Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary font-semibold tracking-wider text-sm mb-2 block">HUBUNGI KAMI</span>
            <h2 class="text-3xl font-bold text-dark">Kontak & Lokasi</h2>
            <p class="text-gray-500 max-w-2xl mx-auto mt-4">Punya pertanyaan atau ingin melakukan pemesanan dalam jumlah besar? Jangan ragu untuk menghubungi kami melalui kontak di bawah ini.</p>
        </div>
        
        <div class=" overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <!-- Left: Maps -->
                <div class="h-64 sm:h-96 lg:h-auto bg-gray-200 relative">
                    <!-- Default embed map placeholder, or dynamic if you use JS/Setting -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.092561324997!2d109.15037567318558!3d-6.879513693119326!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb83a861428d1%3A0x6452b3f6ebc57c5a!2sJl.%20Pala%202%20Tim.%20No.42%2C%20Sibata%2C%20Mejasem%20Bar.%2C%20Kec.%20Kramat%2C%20Kabupaten%20Tegal%2C%20Jawa%20Tengah%2052181!5e0!3m2!1sid!2sid!4v1785820733950!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
                
                <!-- Right: Contact Details -->
                <div class="p-8 md:p-12">
                    <h3 class="text-2xl font-bold text-dark mb-6">Informasi Kontak</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-12 h-12 bg-orange-50 text-primary rounded-xl flex items-center justify-center">
                                <i class="ph ph-map-pin text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-dark text-lg">Alamat Toko</h4>
                                <p class="text-gray-500 mt-1 leading-relaxed">{{ $setting->alamat ?? 'Jl. Raya Pemesanan No. 123, Kota Kue, Indonesia 12345' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-12 h-12 bg-orange-50 text-primary rounded-xl flex items-center justify-center">
                                <i class="ph ph-whatsapp-logo text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-dark text-lg">WhatsApp</h4>
                                <p class="text-gray-500 mt-1">{{ $setting->nomor_whatsapp ?? '+62 812 3456 7890' }}</p>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->nomor_whatsapp ?? '6281234567890') }}" target="_blank" class="inline-block mt-2 text-sm font-semibold text-primary hover:text-orange-600 transition-colors">Chat Sekarang &rarr;</a>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-12 h-12 bg-orange-50 text-primary rounded-xl flex items-center justify-center">
                                <i class="ph ph-envelope text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold text-dark text-lg">Email</h4>
                                <p class="text-gray-500 mt-1">{{ $setting->email ?? 'admin@ghezkakue.com' }}</p>
                                <a href="mailto:{{ $setting->email ?? 'admin@ghezkakue.com' }}" class="inline-block mt-2 text-sm font-semibold text-primary hover:text-orange-600 transition-colors">Kirim Email &rarr;</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-10 pt-8 border-t border-gray-100">
                        <h4 class="font-semibold text-dark mb-4">Jam Operasional</h4>
                        <div class="flex items-center text-gray-500">
                            <i class="ph ph-clock text-xl mr-2 text-primary"></i>
                            <span>{{ $setting->jam_operasional ?? 'Senin - Minggu: 08.00 - 20.00 WIB' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
