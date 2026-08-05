@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi')
@section('meta_description', 'Atur ulang kata sandi akun GHEZKA KUE Anda.')

@section('content')
<div class="mx-auto flex max-w-md flex-col justify-center">
        <div class="text-center">
            <div class="mb-6 flex flex-col items-center">
                <a href="/" class="flex flex-col items-center group">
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
            <h1 class="mt-5 text-xl font-extrabold tracking-tight text-gray-900">Atur Ulang Kata Sandi</h1>
            <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                Silakan masukkan kata sandi baru Anda di bawah ini.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="mt-7 space-y-5" x-data="{ show: false, loading: false }" @submit="loading = true">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <input id="email" name="email" type="email" required autofocus readonly
                       value="{{ old('email', $request->email) }}"
                       class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100 @error('email') border-red-400 @enderror">
                @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi Baru</label>
                <div class="relative mt-2">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required
                           class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100 @error('password') border-red-400 @enderror">
                    <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-gray-400 hover:text-orange-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12S5 5.5 12 5.5 21.96 12 21.96 12 19 18.5 12 18.5 2.04 12 2.04 12Zm12.46 0a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/></svg>
                    </button>
                </div>
                @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Kata Sandi Baru</label>
                <div class="relative mt-2">
                    <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" required
                           class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-12 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100 @error('password_confirmation') border-red-400 @enderror">
                </div>
                @error('password_confirmation') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" :disabled="loading"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.02] disabled:opacity-60">
                <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
                Atur Ulang Kata Sandi
            </button>
        </form>
</div>
@endsection
