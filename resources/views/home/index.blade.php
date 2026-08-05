@extends('website.layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'GHEZKA KUE — makanan dan cemilan rumahan berkualitas, dibuat fresh setiap hari dan siap dipesan online.')

@section('content')
@include('website.components.dummy-data')

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-50 to-white">
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-orange-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-amber-200/40 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:gap-14 lg:py-24 lg:px-8">
        <div class="animate-fade-up">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/70 px-4 py-1.5 text-xs font-semibold text-orange-600 ring-1 ring-orange-200 backdrop-blur">
                <span class="h-2 w-2 animate-pulse rounded-full bg-orange-500"></span> Dibuat fresh setiap hari
            </span>

            <h1 class="mt-5 text-3xl font-extrabold leading-[1.15] tracking-tight text-gray-900 sm:text-4xl lg:text-5xl">
                Makanan &amp; Cemilan <span class="bg-gradient-to-r from-orange-500 to-amber-500 bg-clip-text text-transparent">Rumahan Berkualitas</span>
            </h1>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-gray-600">
                Nikmati berbagai pilihan makanan dan cemilan lezat dengan bahan berkualitas, dibuat setiap hari, dan siap dipesan secara online.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ url('/produk') }}"
                   class="rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-7 py-3.5 text-center text-sm font-bold text-white shadow-xl shadow-orange-500/25 transition hover:scale-105">
                    Pesan Sekarang
                </a>
                <a href="{{ url('/produk') }}#katalog"
                   class="rounded-2xl border border-gray-200 bg-white px-7 py-3.5 text-center text-sm font-bold text-gray-700 shadow-sm transition hover:border-orange-300 hover:text-orange-600">
                    Lihat Produk
                </a>
            </div>

            <dl class="mt-10 grid max-w-md grid-cols-3 gap-4">
                @foreach ([['1.200+','Pelanggan'],['60+','Varian Menu'],['4.9/5','Rating']] as [$val,$lbl])
                    <div class="rounded-2xl glass p-4 text-center ring-1 ring-white/60">
                        <dt class="text-lg font-extrabold text-gray-900">{{ $val }}</dt>
                        <dd class="text-xs text-gray-500">{{ $lbl }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="relative animate-fade-up">
            <div class="overflow-hidden rounded-[2rem] shadow-2xl shadow-orange-500/20 ring-1 ring-white/60">
                <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=1200&q=75"
                     alt="Aneka cemilan rumahan GHEZKA KUE" class="h-72 w-full object-cover sm:h-96 lg:h-[30rem]">
            </div>
            <div class="absolute -bottom-5 left-4 flex items-center gap-3 rounded-2xl glass p-3 pr-5 shadow-xl ring-1 ring-white/60 sm:left-8">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-bold text-gray-900">Pengiriman Hari Ini</span>
                    <span class="block text-xs text-gray-500">Order sebelum jam 12.00</span>
                </span>
            </div>
        </div>
    </div>
</section>

{{-- ============ KATEGORI ============ --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Kategori Pilihan</h2>
            <p class="mt-1.5 text-sm text-gray-500">Temukan cemilan favorit sesuai selera Anda.</p>
        </div>
        <a href="{{ url('/produk') }}" class="text-sm font-semibold text-orange-600 transition hover:text-orange-700">Lihat semua &rarr;</a>
    </div>

    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        @foreach ($kategoriList as $kat)
            <a href="{{ url('/produk?kategori='.$kat['slug']) }}"
               class="group animate-fade-up overflow-hidden rounded-3xl border border-gray-100 bg-white p-4 text-center shadow-sm transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl hover:shadow-orange-500/10">
                <span class="mx-auto block h-16 w-16 overflow-hidden rounded-2xl bg-orange-50">
                    <img src="{{ $kat['foto'] }}" alt="{{ $kat['nama'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                </span>
                <span class="mt-3 block text-sm font-bold text-gray-800 group-hover:text-orange-600">{{ $kat['nama'] }}</span>
                <span class="mt-0.5 block text-xs text-gray-400">{{ $kat['jumlah'] }} produk</span>
            </a>
        @endforeach
    </div>
</section>

{{-- ============ PRODUK TERBARU ============ --}}
<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Produk Terbaru</h2>
                <p class="mt-1.5 text-sm text-gray-500">Baru keluar dari dapur kami hari ini.</p>
            </div>
            <a href="{{ url('/produk?sort=terbaru') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Lihat semua &rarr;</a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
            @foreach ($produkTerbaru as $produk)
                @include('website.components.product-card', ['produk' => $produk])
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PRODUK TERLARIS (CAROUSEL) ============ --}}
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
         x-data="{ scrollBy(d) { $refs.track.scrollBy({ left: d * $refs.track.clientWidth * 0.8, behavior: 'smooth' }) } }">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Paling Laris</h2>
                <p class="mt-1.5 text-sm text-gray-500">Favorit pelanggan sepanjang bulan ini.</p>
            </div>
            <div class="flex gap-2">
                <button @click="scrollBy(-1)" aria-label="Sebelumnya" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 transition hover:border-orange-300 hover:text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m15 19-7-7 7-7"/></svg>
                </button>
                <button @click="scrollBy(1)" aria-label="Berikutnya" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 transition hover:border-orange-300 hover:text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m9 5 7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div x-ref="track" class="no-scrollbar mt-8 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2">
            @foreach ($produkTerlaris as $p)
                <article class="group w-[70%] shrink-0 snap-start overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm transition hover:shadow-xl hover:shadow-orange-500/10 sm:w-[45%] lg:w-[31%]">
                    <a href="{{ url('/produk/'.$p['slug']) }}" class="block aspect-[16/10] overflow-hidden bg-gray-100">
                        <img src="{{ $p['foto'] }}" alt="{{ $p['nama'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                    </a>
                    <div class="p-4">
                        <h3 class="truncate text-sm font-bold text-gray-900 sm:text-base">{{ $p['nama'] }}</h3>
                        <div class="mt-2 flex items-center justify-between gap-2">
                            <span class="text-lg font-extrabold text-orange-600">Rp {{ number_format($p['harga'], 0, ',', '.') }}</span>
                            <span class="rounded-full bg-orange-50 px-2.5 py-1 text-[11px] font-semibold text-orange-600">{{ number_format($p['terjual'], 0, ',', '.') }} terjual</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TENTANG KAMI ============ --}}
<section id="tentang-kami" class="scroll-mt-24 bg-white py-16">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
        <div class="overflow-hidden rounded-[2rem] shadow-xl shadow-gray-900/5">
            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1000&q=75"
                 alt="Dapur produksi GHEZKA KUE" loading="lazy" class="h-80 w-full object-cover lg:h-[26rem]">
        </div>
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-orange-500">Tentang Kami</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Dapur rumahan sejak 2016</h2>
            <p class="mt-4 text-sm leading-relaxed text-gray-600">
                GHEZKA KUE berawal dari dapur kecil keluarga di Bandung yang melayani pesanan risol dan pastel untuk tetangga.
                Kini kami dipercaya melayani ribuan pesanan harian untuk arisan, kantor, hingga acara keluarga —
                tetap dengan resep dan standar kualitas yang sama.
            </p>

            <div class="mt-7 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12S5 5.5 12 5.5 21.96 12 21.96 12 19 18.5 12 18.5 2.04 12 2.04 12Zm12.46 0a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/></svg>
                    </span>
                    <h3 class="mt-3 text-sm font-bold text-gray-900">Visi</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-gray-600">Menjadi penyedia cemilan rumahan terpercaya dengan kualitas dan kebersihan terbaik.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3"/></svg>
                    </span>
                    <h3 class="mt-3 text-sm font-bold text-gray-900">Misi</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-gray-600">Menggunakan bahan segar pilihan, menjaga harga tetap terjangkau, dan melayani dengan cepat &amp; ramah.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MENGAPA MEMILIH KAMI ============ --}}
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Mengapa Memilih Kami</h2>
            <p class="mx-auto mt-2 max-w-xl text-sm text-gray-500">Enam alasan pelanggan terus kembali memesan di GHEZKA KUE.</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Produk Fresh', 'Diproduksi setiap pagi, tanpa pengawet tambahan.', 'M12 3c3 3.5 4.5 6 4.5 8.5a4.5 4.5 0 1 1-9 0C7.5 9 9 6.5 12 3Z'],
                ['Harga Terjangkau', 'Mulai Rp 4.000 dengan porsi yang memuaskan.', 'M12 3v18m4.5-13.5c0-1.66-2.01-3-4.5-3s-4.5 1.34-4.5 3 2.01 3 4.5 3 4.5 1.34 4.5 3-2.01 3-4.5 3-4.5-1.34-4.5-3'],
                ['Bahan Berkualitas', 'Bahan pilihan dari supplier terpercaya.', 'm9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                ['Pengiriman Cepat', 'Area kota diantar dalam 1–3 jam.', 'M3 7h11v8H3zM14 10h3.5L21 13v2h-7zM7.5 19a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm10 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z'],
                ['Respon Cepat', 'Admin siap membalas chat di jam operasional.', 'M8 10h8M8 14h5m8-2a9 9 0 1 1-3.5-7.1L21 3l-.4 4.2A8.96 8.96 0 0 1 21 12Z'],
                ['Pembayaran Aman', 'Diproses melalui Midtrans, terenkripsi penuh.', 'M12 3 4.5 6v6c0 4.5 3.2 7.9 7.5 9 4.3-1.1 7.5-4.5 7.5-9V6L12 3Z'],
            ] as [$judul, $desc, $path])
                <div class="animate-fade-up flex gap-4 rounded-3xl border border-gray-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-500/10">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-400 text-white shadow-lg shadow-orange-500/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">{{ $judul }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-gray-600">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ CARA PEMESANAN ============ --}}
<section id="cara-pemesanan" class="scroll-mt-24 bg-white py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Cara Pemesanan</h2>
            <p class="mx-auto mt-2 max-w-xl text-sm text-gray-500">Empat langkah mudah, pesanan langsung diproses.</p>
        </div>

        <ol class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Pilih Produk', 'Jelajahi katalog dan pilih cemilan favorit Anda.'],
                ['Tambah ke Keranjang', 'Atur jumlah pesanan sesuai kebutuhan.'],
                ['Checkout', 'Isi data penerima dan alamat pengiriman.'],
                ['Bayar & Terima', 'Bayar via Midtrans, pesanan segera dikirim.'],
            ] as $i => [$judul, $desc])
                <li class="relative rounded-3xl border border-gray-100 bg-gray-50 p-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-orange-500 text-sm font-extrabold text-white">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-sm font-bold text-gray-900">{{ $judul }}</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-gray-600">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ TESTIMONI ============ --}}
<section class="py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
         x-data="{ scrollBy(d) { $refs.t.scrollBy({ left: d * $refs.t.clientWidth * 0.8, behavior: 'smooth' }) } }">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Kata Pelanggan</h2>
                <p class="mt-1.5 text-sm text-gray-500">Cerita nyata dari pelanggan setia kami.</p>
            </div>
            <div class="flex gap-2">
                <button @click="scrollBy(-1)" aria-label="Testimoni sebelumnya" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 transition hover:border-orange-300 hover:text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m15 19-7-7 7-7"/></svg>
                </button>
                <button @click="scrollBy(1)" aria-label="Testimoni berikutnya" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 transition hover:border-orange-300 hover:text-orange-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m9 5 7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div x-ref="t" class="no-scrollbar mt-8 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2">
            @foreach ($testimoni as $t)
                <figure class="w-[85%] shrink-0 snap-start rounded-3xl glass p-6 shadow-sm ring-1 ring-gray-100 sm:w-[48%] lg:w-[31%]">
                    <div class="flex gap-0.5 text-amber-400">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="h-4 w-4 {{ $i <= $t['rating'] ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15.27 16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="mt-4 text-sm leading-relaxed text-gray-700">&ldquo;{{ $t['komentar'] }}&rdquo;</blockquote>
                    <figcaption class="mt-5 flex items-center gap-3">
                        <img src="{{ $t['foto'] }}" alt="Foto {{ $t['nama'] }}" loading="lazy" class="h-10 w-10 shrink-0 rounded-full object-cover">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-bold text-gray-900">{{ $t['nama'] }}</span>
                            <span class="block text-xs text-gray-500">Pelanggan GHEZKA KUE</span>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section id="faq" class="scroll-mt-24 bg-white py-16">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Pertanyaan Umum</h2>
            <p class="mt-2 text-sm text-gray-500">Belum terjawab? Hubungi WhatsApp kami.</p>
        </div>

        <div class="mt-8 space-y-3" x-data="{ open: 0 }">
            @foreach ($faq as $i => $item)
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-gray-50 transition hover:border-orange-200">
                    <button type="button" @click="open === {{ $i }} ? open = null : open = {{ $i }}"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                        <span class="text-sm font-semibold text-gray-900">{{ $item['q'] }}</span>
                        <svg class="h-5 w-5 shrink-0 text-orange-500 transition-transform duration-300" :class="open === {{ $i }} && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse x-cloak>
                        <p class="px-5 pb-5 text-sm leading-relaxed text-gray-600">{{ $item['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="mx-auto max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-orange-500 to-amber-500 px-6 py-12 text-center shadow-2xl shadow-orange-500/25 sm:px-12">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/15 blur-2xl"></div>
        <h2 class="relative text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Siap pesan cemilan hari ini?</h2>
        <p class="relative mx-auto mt-3 max-w-xl text-sm text-orange-50">Pesan sekarang dan nikmati cemilan hangat langsung dari dapur kami.</p>
        <a href="{{ url('/produk') }}" class="relative mt-7 inline-block rounded-2xl bg-white px-8 py-3.5 text-sm font-bold text-orange-600 shadow-lg transition hover:scale-105">
            Mulai Belanja
        </a>
    </div>
</section>
@endsection
