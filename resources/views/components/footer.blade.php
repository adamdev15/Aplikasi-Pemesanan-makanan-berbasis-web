<footer id="kontak" class="mt-20 bg-gray-900 text-gray-400">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        {{-- Brand --}}
        <div>
            <div class="flex items-center gap-2.5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-400 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c.5-1 .2-2-.5-3 1.8.3 2.8 1.6 2.5 3M4 20h16v-4a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v4Zm-1 0h18"/></svg>
                </span>
                <span class="text-lg font-extrabold text-white">GHEZKA KUE</span>
            </div>
            <p class="mt-4 text-sm leading-relaxed">
                Makanan &amp; cemilan rumahan berkualitas, dibuat fresh setiap hari dengan bahan pilihan.
            </p>
            <div class="mt-5 flex gap-2">
                @foreach ([
                    ['Instagram', 'https://instagram.com', 'M12 2.2c3.2 0 3.6 0 4.9.07 1.2.05 1.8.25 2.2.42.6.22 1 .48 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c0 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2 0-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c0-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2Zm0 3.2A6.6 6.6 0 1 0 18.6 12 6.6 6.6 0 0 0 12 5.4Zm0 10.9A4.3 4.3 0 1 1 16.3 12 4.3 4.3 0 0 1 12 16.3Zm6.9-11.1a1.5 1.5 0 1 1-1.6-1.6 1.5 1.5 0 0 1 1.6 1.6Z'],
                    ['Facebook', 'https://facebook.com', 'M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.25-1.5 1.55-1.5h1.65V4.6A22 22 0 0 0 14.3 4.5c-2.4 0-4 1.45-4 4.1v2.3H7.6V14h2.7v8Z'],
                    ['TikTok', 'https://tiktok.com', 'M16.5 3c.35 1.9 1.55 3.35 3.5 3.6v2.75a6.6 6.6 0 0 1-3.5-1.1v5.9a5.6 5.6 0 1 1-5.6-5.6c.3 0 .6.03.9.08v2.9a2.75 2.75 0 1 0 1.95 2.62V3Z'],
                ] as [$label, $url, $path])
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}"
                       class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 text-gray-300 transition hover:bg-orange-500 hover:text-white">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Kontak --}}
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Kontak</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li class="flex gap-2.5"><span class="mt-0.5 shrink-0 text-orange-400">&#9679;</span> Jl. Melati No. 21, Bandung, Jawa Barat 40123</li>
                <li><a href="https://wa.me/6281234567890" class="transition hover:text-orange-400">WhatsApp: 0812-3456-7890</a></li>
                <li><a href="mailto:halo@ghezkakue.id" class="transition hover:text-orange-400">halo@ghezkakue.id</a></li>
                <li><a href="https://maps.google.com/?q=Bandung" target="_blank" rel="noopener" class="transition hover:text-orange-400">Lihat di Google Maps</a></li>
            </ul>
        </div>

        {{-- Menu --}}
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Navigasi</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li><a href="{{ url('/') }}" class="transition hover:text-orange-400">Beranda</a></li>
                <li><a href="{{ url('/produk') }}" class="transition hover:text-orange-400">Produk</a></li>
                <li><a href="{{ url('/#tentang-kami') }}" class="transition hover:text-orange-400">Tentang Kami</a></li>
                <li><a href="{{ url('/#cara-pemesanan') }}" class="transition hover:text-orange-400">Cara Pemesanan</a></li>
                <li><a href="{{ url('/#faq') }}" class="transition hover:text-orange-400">FAQ</a></li>
            </ul>
        </div>

        {{-- Jam operasional --}}
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Jam Operasional</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li class="flex justify-between gap-4"><span>Senin – Jumat</span><span class="text-gray-300">07.00 – 20.00</span></li>
                <li class="flex justify-between gap-4"><span>Sabtu</span><span class="text-gray-300">07.00 – 21.00</span></li>
                <li class="flex justify-between gap-4"><span>Minggu</span><span class="text-gray-300">08.00 – 17.00</span></li>
            </ul>
            <div class="mt-5 overflow-hidden rounded-2xl border border-white/10">
                <iframe title="Lokasi GHEZKA KUE" loading="lazy" class="h-32 w-full"
                        src="https://maps.google.com/maps?q=Bandung&output=embed"></iframe>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-center text-xs sm:flex-row sm:justify-between sm:px-6 sm:text-left lg:px-8">
            <p>&copy; {{ date('Y') }} GHEZKA KUE. Seluruh hak cipta dilindungi.</p>
            <p>Dibuat dengan &hearts; untuk pecinta cemilan rumahan.</p>
        </div>
    </div>
</footer>
