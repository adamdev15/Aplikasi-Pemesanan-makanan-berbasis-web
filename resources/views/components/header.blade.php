@php
    $navItems = [
        ['label' => 'Beranda', 'url' => url('/')],
        ['label' => 'Produk', 'url' => url('/produk')],
        ['label' => 'Tentang Kami', 'url' => url('/#tentang-kami')],
        ['label' => 'Cara Pemesanan', 'url' => url('/#cara-pemesanan')],
        ['label' => 'Kontak', 'url' => url('/#kontak')],
    ];
    $cartCount = $cartCount ?? (session('cart') ? count(session('cart')) : 3);
@endphp

<header x-data="{ scrolled: false, mobile: false, search: false }"
        @scroll.window="scrolled = window.scrollY > 12"
        class="sticky top-0 z-50 transition-all duration-300"
        :class="scrolled ? 'glass shadow-sm shadow-gray-900/5 border-b border-gray-200/70' : 'bg-white border-b border-transparent'">

    <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:h-20 lg:px-8">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-400 text-white shadow-lg shadow-orange-500/25">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c.5-1 .2-2-.5-3 1.8.3 2.8 1.6 2.5 3M4 20h16v-4a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v4Zm-1 0h18"/></svg>
            </span>
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-base font-extrabold tracking-tight text-gray-900 lg:text-lg">GHEZKA KUE</span>
                <span class="block truncate text-[11px] font-medium text-orange-500">Homemade & Fresh</span>
            </span>
        </a>

        {{-- Desktop nav --}}
        <nav class="ml-6 hidden items-center gap-1 lg:flex">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   class="rounded-xl px-3.5 py-2 text-sm font-medium text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-1.5">
            {{-- Search --}}
            <button type="button" @click="search = !search"
                    class="flex h-10 w-10 items-center justify-center rounded-xl text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                <span class="sr-only">Cari produk</span>
            </button>

            {{-- Cart --}}
            <a href="{{ url('/keranjang') }}"
               class="relative flex h-10 w-10 items-center justify-center rounded-xl text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.4a1 1 0 0 1 .98.8L6 12.6a2 2 0 0 0 1.96 1.6h8.5a2 2 0 0 0 1.95-1.53l1.35-5.57H5.1M9 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/></svg>
                @if ($cartCount > 0)
                    <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-[11px] font-bold text-white">{{ $cartCount }}</span>
                @endif
                <span class="sr-only">Keranjang</span>
            </a>

            {{-- Auth --}}
            @auth
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-2 rounded-xl p-1 pr-2 transition hover:bg-orange-50">
                        <img src="{{ auth()->user()->foto ? Storage::url(auth()->user()->foto) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=F97316&color=fff' }}"
                             alt="Foto profil {{ auth()->user()->name }}" loading="lazy"
                             class="h-8 w-8 shrink-0 rounded-full object-cover ring-2 ring-orange-100">
                        <span class="hidden max-w-24 truncate text-sm font-semibold text-gray-700 sm:block">{{ auth()->user()->name }}</span>
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right
                         class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-gray-100 bg-white p-1.5 shadow-xl shadow-gray-900/10">
                        <a href="{{ url('/profil') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600">Profil</a>
                        <a href="{{ url('/pesanan') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600">Riwayat Pesanan</a>
                        <hr class="my-1.5 border-gray-100">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-red-600 hover:bg-red-50">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-xl px-3.5 py-2 text-sm font-semibold text-gray-700 transition hover:bg-orange-50 hover:text-orange-600 sm:block">Login</a>
                <a href="{{ route('register') }}" class="hidden rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.03] sm:block">Register</a>
            @endauth

            {{-- Mobile toggle --}}
            <button @click="mobile = !mobile" class="flex h-10 w-10 items-center justify-center rounded-xl text-gray-700 hover:bg-orange-50 lg:hidden">
                <svg x-show="!mobile" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="mobile" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                <span class="sr-only">Menu</span>
            </button>
        </div>
    </div>

    {{-- Search bar (AJAX) --}}
    <div x-show="search" x-cloak x-transition
         x-data="searchBox()" class="border-t border-gray-100 bg-white">
        <div class="mx-auto max-w-3xl px-4 py-4 sm:px-6">
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                <input type="search" x-model="q" @input.debounce.350ms="cari()" placeholder="Cari risol, pastel, lemper..."
                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 py-3.5 pl-12 pr-4 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
            </div>

            <div x-show="loading" class="mt-3 space-y-2">
                <template x-for="i in 3" :key="i"><div class="skeleton h-14 rounded-2xl"></div></template>
            </div>

            <ul x-show="!loading && results.length" x-cloak class="mt-3 divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-100">
                <template x-for="p in results" :key="p.id">
                    <li>
                        <a :href="'/produk/' + p.slug" class="flex items-center gap-3 p-3 transition hover:bg-orange-50">
                            <img :src="p.foto" :alt="p.nama" loading="lazy" class="h-11 w-11 shrink-0 rounded-xl object-cover">
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold text-gray-800" x-text="p.nama"></span>
                                <span class="block text-xs text-gray-500" x-text="p.kategori"></span>
                            </span>
                            <span class="shrink-0 text-sm font-bold text-orange-600" x-text="GK.rupiah(p.harga)"></span>
                        </a>
                    </li>
                </template>
            </ul>

            <p x-show="!loading && q.length > 1 && !results.length" x-cloak class="mt-4 text-center text-sm text-gray-500">
                Produk tidak ditemukan.
            </p>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobile" x-cloak x-transition class="border-t border-gray-100 bg-white lg:hidden">
        <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600">{{ $item['label'] }}</a>
            @endforeach
            @guest
                <div class="grid grid-cols-2 gap-2 pt-2">
                    <a href="{{ route('login') }}" class="rounded-xl border border-gray-200 py-2.5 text-center text-sm font-semibold text-gray-700">Login</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 py-2.5 text-center text-sm font-semibold text-white">Register</a>
                </div>
            @endguest
        </nav>
    </div>
</header>

@push('scripts')
<script>
    function searchBox() {
        return {
            q: '', results: [], loading: false,
            async cari() {
                if (this.q.trim().length < 2) { this.results = []; return; }
                this.loading = true;
                try {
                    const res = await fetch(`{{ url('/produk/search') }}?q=` + encodeURIComponent(this.q), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    this.results = await res.json();
                } catch (e) { this.results = []; }
                this.loading = false;
            }
        }
    }
</script>
@endpush
