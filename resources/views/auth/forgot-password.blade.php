@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi')
@section('meta_description', 'Lupa kata sandi Anda? Atur ulang kata sandi akun GHEZKA KUE dengan mudah.')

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
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Lupa Kata Sandi?</h1>
        <p class="mt-2 text-gray-500 text-sm leading-relaxed">
            Tidak masalah. Cukup masukkan alamat email Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 rounded-xl bg-green-50 p-4 border border-green-100">
            <p class="text-sm font-semibold text-green-700 text-center">{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" x-data="{ loading: false }" @submit="loading = true">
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

        <button type="submit" :disabled="loading"
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#f07b19] px-5 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-[#e06a08] disabled:opacity-60">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
            Kirim Tautan Reset
        </button>
    </form>

    <div class="mt-8 flex items-center justify-center space-x-4">
        <span class="h-px w-full bg-gray-200"></span>
    </div>

    <p class="mt-8 text-center text-sm text-gray-600">
        Ingat kata sandi Anda?
        <a href="{{ route('login') }}" class="font-bold text-orange-600 hover:text-orange-700">Masuk di sini</a>
    </p>
</div>
@endsection
