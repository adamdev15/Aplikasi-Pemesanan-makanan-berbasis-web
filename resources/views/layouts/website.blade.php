<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($setting) && $setting->nama_toko ? $setting->nama_toko : config('app.name', 'Ghezka Kue') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if(isset($setting) && $setting->logo)
        <link rel="icon" type="image/png" href="{{ Storage::url($setting->logo) }}">
        <link rel="shortcut icon" href="{{ Storage::url($setting->logo) }}">
        <link rel="apple-touch-icon" href="{{ Storage::url($setting->logo) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @endif

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-background text-gray-800">
    
    <!-- Top Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        @if(isset($setting) && $setting->logo)
                            <img src="{{ Storage::url($setting->logo) }}" alt="{{ $setting->nama_toko ?? 'Ghezka Kue' }}" class="h-10 w-auto object-contain">
                        @else
                            <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center font-bold text-xl text-white">
                                {{ strtoupper(substr($setting->nama_toko ?? 'GK', 0, 2)) }}
                            </div>
                            <span class="text-2xl font-bold text-dark">{{ strtoupper($setting->nama_toko ?? 'GHEZKA KUE') }}</span>
                        @endif
                        <span class="text-xl font-bold text-primary">Ghezka Kue</span>
                    </a>
                    
                    <div class="hidden sm:-my-px sm:ml-10 sm:flex sm:space-x-8">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Beranda
                        </a>
                        <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Produk
                        </a>
                        <a href="{{ route('kategori.all') }}" class="{{ request()->routeIs('kategori.all') ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Kategori
                        </a>
                        <a href="{{ route('tentang.kami') }}" class="{{ request()->routeIs('tentang.kami') ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            Tentang Kami
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 md:space-x-6">
                    <form action="{{ route('katalog.index') }}" method="GET" class="hidden md:flex relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-48 pl-4 pr-10 py-2 border-gray-200 rounded-full text-sm focus:border-primary focus:ring-primary transition-all">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                            <i class="ph ph-magnifying-glass text-lg"></i>
                        </button>
                    </form>
                    @auth
                        <a href="{{ route('keranjang.index') }}" id="nav-cart-icon" class="text-gray-500 hover:text-primary transition-colors relative">
                            <i class="ph ph-shopping-cart text-2xl"></i>
                            @php
                                $cartCount = \App\Models\KeranjangItem::whereHas('keranjang', function($q) {
                                    $q->where('user_id', Auth::id());
                                })->count();
                            @endphp
                            <span id="nav-cart-count" class="absolute -top-1 -right-2 bg-primary text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full transition-transform {{ $cartCount > 0 ? '' : 'hidden' }}">
                                {{ $cartCount }}
                            </span>
                        </a>
                        
                        <div class="relative x-dropdown">
                            <button onclick="document.getElementById('user-menu').classList.toggle('hidden')" class="flex items-center text-gray-500 hover:text-primary transition-colors">
                                <i class="ph ph-user text-2xl"></i>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 focus:outline-none">
                                <div class="px-4 py-2 border-b">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->nama }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                @if(Auth::user()->hasRole('Admin'))
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                                @endif
                                <a href="{{ route('pesanan.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Riwayat Pesanan</a>
                                @if(Auth::user()->hasRole('Admin'))
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-primary font-medium hover:bg-gray-100">Admin Dashboard</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-500 hover:text-primary transition-colors">
                            <i class="ph ph-user text-2xl"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 mb-4">
                        @if(isset($setting) && $setting->logo)
                            <img src="{{ Storage::url($setting->logo) }}" alt="{{ $setting->nama_toko ?? 'Ghezka Kue' }}" class="h-10 w-auto object-contain">
                        @else
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center font-bold text-xl text-primary">
                                {{ strtoupper(substr($setting->nama_toko ?? 'GK', 0, 2)) }}
                            </div>
                            <span class="text-2xl font-bold text-white">{{ strtoupper($setting->nama_toko ?? 'GHEZKA KUE') }}</span>
                        @endif
                        <span class="text-xl font-bold text-white">Ghezka Kue</span>
                    </a>
                    <p class="text-gray-400 text-sm mb-6">
                        Menyediakan berbagai pilihan makanan dan cemilan lezat dengan bahan berkualitas, dibuat setiap hari untuk Anda.
                    </p>
                    <div class="flex space-x-4">
                        <a href="/" class="text-gray-400 hover:text-primary"><i class="ph ph-instagram-logo text-2xl"></i></a>
                        <a href="/" class="text-gray-400 hover:text-primary"><i class="ph ph-facebook-logo text-2xl"></i></a>
                        <a href="/" class="text-gray-400 hover:text-primary"><i class="ph ph-tiktok-logo text-2xl"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-primary">Beranda</a></li>
                        <li><a href="{{ route('katalog.index') }}" class="hover:text-primary">Katalog Produk</a></li>
                        <li><a href="{{ route('kategori.all') }}" class="hover:text-primary">Daftar Kategori</a></li>
                        <li><a href="{{ route('tentang.kami') }}" class="hover:text-primary">Tentang Kami</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Layanan Pelanggan</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('cara.pemesanan') }}" class="hover:text-primary">Cara Pemesanan</a></li>
                        <li><a href="{{ route('kebijakan.pengembalian') }}" class="hover:text-primary">Kebijakan Pengembalian</a></li>
                        <li><a href="{{ route('syarat.ketentuan') }}" class="hover:text-primary">Syarat & Ketentuan</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-primary">FAQ</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Hubungi Kami</h3>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li class="flex items-start">
                            <i class="ph ph-map-pin text-primary text-xl mr-3 mt-1"></i>
                            <span>Jl. Raya Pemesanan No. 123, Kota Kue, Indonesia 12345</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ph ph-phone text-primary text-xl mr-3"></i>
                            <span>+62 812 3456 7890</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ph ph-envelope text-primary text-xl mr-3"></i>
                            <span>admin@ghezkakue.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} Ghezka Kue. All rights reserved.</p>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <img src="https://midtrans.com/assets/img/midtrans-logo-white.svg" alt="Midtrans" class="h-6 opacity-50">
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts for SweetAlert2 -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        @if(Session::has('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ Session::get('success') }}'
            });
        @endif

        @if(Session::has('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ Session::get('error') }}'
            });
        @endif

        // Click outside dropdown to close
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('user-menu');
            if (dropdown && !dropdown.classList.contains('hidden')) {
                if (!e.target.closest('.x-dropdown')) {
                    dropdown.classList.add('hidden');
                }
            }
        });

        // AJAX Add to Cart
        function addToCart(event, formId) {
            event.preventDefault();
            const form = document.getElementById(formId) || event.target.closest('form');
            if (!form) return;
            
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    animateToCart(event);
                    
                    const badge = document.getElementById('nav-cart-count');
                    if (badge) {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                        badge.classList.add('scale-125');
                        setTimeout(() => badge.classList.remove('scale-125'), 300);
                    }
                    
                    Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                } else if (data && data.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Flying animation to cart
        function animateToCart(event) {
            const btn = event.currentTarget || event.target;
            const card = btn.closest('.group') || btn.closest('.grid') || document;
            const img = card.querySelector('img');
            if (!img) return;
            
            const cartIcon = document.getElementById('nav-cart-icon');
            if (!cartIcon) return;
            
            const imgRect = img.getBoundingClientRect();
            const cartRect = cartIcon.getBoundingClientRect();
            
            const flyingImg = img.cloneNode(true);
            flyingImg.style.position = 'fixed';
            flyingImg.style.zIndex = '9999';
            flyingImg.style.borderRadius = '50%';
            flyingImg.style.width = '100px';
            flyingImg.style.height = '100px';
            flyingImg.style.top = imgRect.top + 'px';
            flyingImg.style.left = imgRect.left + 'px';
            flyingImg.style.objectFit = 'cover';
            flyingImg.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            document.body.appendChild(flyingImg);
            
            const tx = cartRect.left - imgRect.left + 10;
            const ty = cartRect.top - imgRect.top + 10;
            
            setTimeout(() => {
                flyingImg.style.transform = `translate(${tx}px, ${ty}px) scale(0.1)`;
                flyingImg.style.opacity = '0';
            }, 10);
            
            setTimeout(() => {
                flyingImg.remove();
            }, 800);
        }
    </script>
    
    @stack('scripts')
</body>
</html>
