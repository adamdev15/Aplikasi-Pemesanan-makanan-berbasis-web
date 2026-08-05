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
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .custom-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="font-sans antialiased bg-background text-gray-800">
    <div x-data="{ sidebarOpen: false, profileOpen: false, notifOpen: false }" class="min-h-screen flex">
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-75 z-20 md:hidden" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="w-64 bg-dark text-white flex-shrink-0 fixed h-full z-30 transition-transform duration-300 ease-in-out md:translate-x-0 flex flex-col">
            <div class="p-6 flex items-center justify-between border-b border-gray-800">
                <div class="flex items-center space-x-3">
                    @php $setting = \App\Models\Setting::first(); @endphp
                    @if($setting && $setting->logo)
                        <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="w-10 h-10 rounded-full object-cover bg-white p-0.5">
                    @else
                        <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center font-bold text-xl">
                            GK
                        </div>
                    @endif
                    <span class="text-xl font-bold tracking-wider truncate">{{ $setting->nama_toko ?? 'GHEZKA KUE' }}</span>
                </div>
                <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-white">
                    <i class="ph ph-x text-2xl"></i>
                </button>
            </div>
            
            <nav class="mt-4 px-4 space-y-1 flex-1 overflow-y-auto custom-scrollbar pb-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-house text-xl mr-3"></i>
                    Dashboard
                </a>
                
                <p class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu Utama</p>
                
                <a href="{{ route('admin.produk.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.produk.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-package text-xl mr-3"></i>
                    Produk
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.kategori.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-squares-four text-xl mr-3"></i>
                    Kategori
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-shopping-cart text-xl mr-3"></i>
                    Pesanan
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-users text-xl mr-3"></i>
                    User
                </a>
                
                <p class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Lainnya</p>
                
                <a href="{{ route('admin.laporan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.laporan.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-chart-bar text-xl mr-3"></i>
                    Laporan
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} transition-colors">
                    <i class="ph ph-gear text-xl mr-3"></i>
                    Pengaturan
                </a>
            </nav>
            
            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" onclick="confirmLogout(this.form)" class="w-full flex items-center px-4 py-3 text-gray-300 hover:bg-red-500 hover:text-white rounded-lg transition-colors">
                        <i class="ph ph-sign-out text-xl mr-3"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 md:ml-64 flex flex-col min-h-screen overflow-x-hidden">
            <!-- Topbar -->
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4 md:px-8 z-10 sticky top-0">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="md:hidden text-gray-500 hover:text-primary mr-4">
                        <i class="ph ph-list text-2xl"></i>
                    </button>
                    <div class="w-full md:w-96 relative hidden sm:block">
                        <i class="ph ph-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="globalSearchInput" placeholder="Cari data di halaman ini..." class="w-full pl-10 pr-4 py-2 border-none bg-gray-100 rounded-lg focus:ring-2 focus:ring-primary focus:bg-white transition-all text-sm">
                    </div>
                </div>
                
                <div class="flex items-center space-x-3 md:space-x-6">
                    <a href="{{ route('home') }}" target="_blank" class="text-gray-500 hover:text-primary transition-colors tooltip" title="Lihat Website">
                        <i class="ph ph-globe text-2xl"></i>
                    </a>
                    
                    <!-- Notification Dropdown -->
                    <div class="relative">
                        <button @click="notifOpen = !notifOpen; profileOpen = false" class="text-gray-500 hover:text-primary transition-colors relative focus:outline-none">
                            <i class="ph ph-bell text-2xl"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        
                        <div x-show="notifOpen" @click.away="notifOpen = false" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-50 font-bold text-dark">Notifikasi</div>
                            <div class="max-h-64 overflow-y-auto">
                                <a href="#" class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50">
                                    <div class="text-sm font-semibold text-dark">Selamat Datang!</div>
                                    <div class="text-xs text-gray-500">Baru saja</div>
                                </a>
                            </div>
                            <a href="#" class="block px-4 py-2 text-center text-xs text-primary font-semibold hover:underline">Lihat Semua</a>
                        </div>
                    </div>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative border-l pl-3 md:pl-6">
                        <button @click="profileOpen = !profileOpen; notifOpen = false" class="flex items-center space-x-3 focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden">
                                @if(Auth::user()->foto_profil)
                                    <img src="{{ Storage::url(Auth::user()->foto_profil) }}" alt="Profile" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary text-white font-bold text-sm">
                                        {{ substr(Auth::user()->nama, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-col items-start hidden sm:flex">
                                <span class="text-sm font-semibold text-dark">{{ Auth::user()->nama }}</span>
                                <span class="text-xs text-gray-500">{{ Auth::user()->roles->pluck('name')->first() ?? 'Admin' }}</span>
                            </div>
                            <i class="ph ph-caret-down text-gray-400 hidden sm:block"></i>
                        </button>
                        
                        <div x-show="profileOpen" @click.away="profileOpen = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary"><i class="ph ph-user mr-2"></i> Profil Saya</a>
                            <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary"><i class="ph ph-gear mr-2"></i> Pengaturan</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50"><i class="ph ph-sign-out mr-2"></i> Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-8">
                @yield('content')
            </main>
        </div>
    </div>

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
                title: '{!! addslashes(Session::get("success")) !!}'
            });
        @endif

        @if(Session::has('error'))
            Toast.fire({
                icon: 'error',
                title: '{!! addslashes(Session::get("error")) !!}'
            });
        @endif

        @if($errors->any())
            Toast.fire({
                icon: 'error',
                title: 'Terdapat kesalahan pada input form.'
            });
        @endif

        // Global Search Script
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('globalSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const filter = this.value.toLowerCase();
                    const tables = document.querySelectorAll('table tbody');
                    
                    tables.forEach(tbody => {
                        const rows = tbody.querySelectorAll('tr');
                        rows.forEach(row => {
                            const text = row.textContent.toLowerCase();
                            if (text.includes(filter)) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        });
                    });
                });
            }
        });

        function confirmLogout(form) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sesi ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F97316',
                cancelButtonColor: '#0F172A',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        }
        
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#0F172A',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
    
    @stack('scripts')
</body>
</html>
