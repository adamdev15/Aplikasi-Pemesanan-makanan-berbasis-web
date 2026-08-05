@extends('layouts.guest')

@section('title', 'Masuk')
@section('meta_description', 'Masuk ke akun GHEZKA KUE untuk memesan cemilan rumahan favorit Anda.')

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
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Selamat Datang Kembali!</h1>
        <p class="mt-2 text-gray-500 text-sm">Masuk untuk melanjutkan pemesanan<br>di <span class="font-semibold text-orange-600">{{ $setting->nama_toko ?? 'Ghezka Kue' }}</span>.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ show: false, loading: false }" @submit="loading = true">
        @csrf

        <div>
            <label for="email" class="block text-sm font-bold text-gray-900 mb-2">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-envelope-simple text-gray-400 text-lg"></i>
                </div>
                <input id="email" name="email" type="email" required autofocus autocomplete="username" value="{{ old('email') }}" placeholder="Masukkan email Anda"
                       class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500 @error('email') border-red-400 @enderror">
            </div>
            @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-bold text-gray-900 mb-2">Kata Sandi</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-lock text-gray-400 text-lg"></i>
                </div>
                <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password" placeholder="Masukkan kata sandi Anda"
                       class="pl-10 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 pr-12 text-sm outline-none transition focus:border-orange-500 focus:ring-1 focus:ring-orange-500 @error('password') border-red-400 @enderror">
                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        class="absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-gray-400 hover:text-orange-600">
                    <i class="ph text-lg" :class="show ? 'ph-eye-slash' : 'ph-eye'"></i>
                </button>
            </div>
            @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500 w-4 h-4"> 
                <span>Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Lupa kata sandi?</a>
            @endif
        </div>

        <button type="submit" :disabled="loading"
                class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-[#f07b19] px-5 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-[#e06a08] disabled:opacity-60">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
            Masuk
        </button>
    </form>

    <div class="mt-8 flex items-center justify-center space-x-4">
        <span class="h-px w-full bg-gray-200"></span>
        <span class="text-xs text-gray-400 whitespace-nowrap">atau masuk dengan</span>
        <span class="h-px w-full bg-gray-200"></span>
    </div>

    <div class="mt-6 space-y-3">
        <button type="button" class="flex w-full items-center justify-center gap-3 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5" alt="Google">
            Masuk dengan Google
        </button>
    </div>

    <p class="mt-8 text-center text-sm text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-orange-600 hover:text-orange-700">Daftar sekarang</a>
    </p>
</div>
@endsection
