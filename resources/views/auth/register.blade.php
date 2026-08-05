@extends('layouts.guest')

@section('title', 'Daftar Akun')
@section('meta_description', 'Buat akun GHEZKA KUE untuk memesan cemilan rumahan dan memantau riwayat pesanan Anda.')

@section('content')
<div class="w-full max-w-md mx-auto pb-8">
    <div class="mb-8 text-center sm:text-left">
        <div class="flex justify-center sm:justify-start mb-6">
            <a href="/" class="inline-flex items-center gap-3 group">
                @php $setting = \App\Models\Setting::first(); @endphp
                @if($setting && $setting->logo)
                    <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-12 w-auto object-contain group-hover:scale-105 transition-transform">
                @else
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center font-bold text-xl text-white shadow-md group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr($setting->nama_toko ?? 'GK', 0, 2)) }}
                    </div>
                @endif
                <span class="text-xl font-bold text-gray-800 tracking-wide">{{ $setting->nama_toko ?? 'Ghezka Kue' }}</span>
            </a>
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Buat Akun Baru</h1>
        <p class="mt-2 text-gray-500 text-sm">Bergabunglah dengan kami dan nikmati kemudahan pemesanan kue.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4" x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <div>
            <label for="nama" class="block text-sm font-bold text-gray-900 mb-2">Nama Lengkap</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-user text-gray-400 text-lg"></i>
                </div>
                <input id="nama" name="nama" type="text" required autofocus autocomplete="name" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap"
                       class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500 @error('nama') border-red-400 @enderror">
            </div>
            @error('nama') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-gray-900 mb-2">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-envelope-simple text-gray-400 text-lg"></i>
                </div>
                <input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email') }}" placeholder="Masukkan email Anda"
                       class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500 @error('email') border-red-400 @enderror">
            </div>
            @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        
        <div>
            <label for="no_wa" class="block text-sm font-bold text-gray-900 mb-2">Nomor WhatsApp</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-whatsapp-logo text-gray-400 text-lg"></i>
                </div>
                <input id="no_wa" name="no_wa" type="tel" required placeholder="08xxxxxxxxxx" value="{{ old('no_wa') }}"
                       class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500 @error('no_wa') border-red-400 @enderror">
            </div>
            @error('no_wa') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div x-data="{ show: false }">
                <label for="password" class="block text-sm font-bold text-gray-900 mb-2">Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="ph ph-lock text-gray-400 text-lg"></i>
                    </div>
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="new-password" placeholder="Kata sandi"
                           class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 pr-10 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500 @error('password') border-red-400 @enderror">
                    <button type="button" @click="show = !show" tabindex="-1" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-orange-600">
                        <i class="ph text-lg" :class="show ? 'ph-eye-slash' : 'ph-eye'"></i>
                    </button>
                </div>
                @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            
            <div x-data="{ show: false }">
                <label for="password_confirmation" class="block text-sm font-bold text-gray-900 mb-2">Konfirmasi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="ph ph-lock text-gray-400 text-lg"></i>
                    </div>
                    <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" required autocomplete="new-password" placeholder="Ulangi sandi"
                           class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 pr-10 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    <button type="button" @click="show = !show" tabindex="-1" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-orange-600">
                        <i class="ph text-lg" :class="show ? 'ph-eye-slash' : 'ph-eye'"></i>
                    </button>
                </div>
            </div>
        </div>

        <button type="submit" :disabled="loading"
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#f07b19] px-5 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-[#e06a08] disabled:opacity-60">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
            Daftar
        </button>
    </form>

    <div class="mt-8 flex items-center justify-center space-x-4">
        <span class="h-px w-full bg-gray-200"></span>
        <span class="text-xs text-gray-400 whitespace-nowrap">atau daftar dengan</span>
        <span class="h-px w-full bg-gray-200"></span>
    </div>

    <div class="mt-6 space-y-3">
        <button type="button" class="flex w-full items-center justify-center gap-3 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google">
            Daftar dengan Google
        </button>
    </div>

    <p class="mt-8 text-center text-sm text-gray-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-orange-600 hover:text-orange-700">Masuk di sini</a>
    </p>
</div>
@endsection
