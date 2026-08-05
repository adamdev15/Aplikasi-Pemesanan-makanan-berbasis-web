@extends('layouts.app')

@section('title', 'Profil Saya')
@section('meta_description', 'Kelola data profil, foto, kontak, alamat, dan kata sandi akun GHEZKA KUE Anda.')
@section('breadcrumb', true)

@php $breadcrumb = ['Profil' => null]; @endphp

@section('content')
@php
    $user = Auth::user();
    $foto_url = $user->foto_profil ? Storage::url($user->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($user->nama).'&color=7F9CF5&background=EBF4FF';
@endphp

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Profil Saya</h1>
    <p class="mt-1.5 text-sm text-gray-500">Perbarui informasi akun dan keamanan Anda.</p>

    @if(session('success'))
        <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
    @endif
    @if(session('status') === 'password-updated')
        <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
            <span class="font-medium">Berhasil!</span> Password berhasil diperbarui.
        </div>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-[18rem_minmax(0,1fr)]">
        {{-- Kartu profil --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="rounded-3xl border border-gray-100 bg-white p-6 text-center shadow-sm">
                <img src="{{ $foto_url }}" alt="Foto profil {{ $user->nama }}"
                     class="mx-auto h-24 w-24 rounded-full object-cover ring-4 ring-orange-100">
                <h2 class="mt-4 truncate text-base font-extrabold text-gray-900">{{ $user->nama }}</h2>
                <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                <a href="{{ route('pesanan.index') }}"
                   class="mt-5 block rounded-2xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                    Riwayat Pesanan
                </a>
            </div>
        </aside>

        <div class="space-y-6">
            {{-- Form data diri --}}
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                  x-data="{ preview: @js($foto_url), loading: false }" @submit="loading = true"
                  class="space-y-5 rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                @csrf
                @method('PATCH')

                <h2 class="text-base font-extrabold text-gray-900">Informasi Akun</h2>

                {{-- Foto --}}
                <div class="flex flex-wrap items-center gap-4">
                    <img :src="preview" alt="Pratinjau foto profil" class="h-20 w-20 shrink-0 rounded-2xl object-cover ring-2 ring-gray-100">
                    <div class="min-w-0">
                        <label for="foto" class="inline-block cursor-pointer rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                            Pilih Foto
                        </label>
                        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only"
                               @change="const f = $event.target.files[0]; if (f) preview = URL.createObjectURL(f)">
                        <p class="mt-1.5 text-xs text-gray-400">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                        @error('foto') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama" class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" required maxlength="100" value="{{ old('nama', $user->nama) }}"
                               class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                        @error('nama') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                        <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $user->email) }}"
                               class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                        @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nomor_whatsapp" class="block text-sm font-semibold text-gray-700">Nomor WhatsApp</label>
                        <input id="nomor_whatsapp" name="nomor_whatsapp" type="tel" maxlength="20" value="{{ old('nomor_whatsapp', $user->nomor_whatsapp) }}"
                               class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                        @error('nomor_whatsapp') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="alamat" class="block text-sm font-semibold text-gray-700">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" maxlength="500"
                                  class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" :disabled="loading"
                        class="rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.02] disabled:opacity-60">
                    Simpan Perubahan
                </button>
            </form>

            {{-- Form password --}}
            <form method="POST" action="{{ route('password.update') }}"
                  class="space-y-5 rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <h2 class="text-base font-extrabold text-gray-900">Ubah Kata Sandi</h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="current_password" class="block text-sm font-semibold text-gray-700">Kata Sandi Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                               class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                        @error('current_password', 'updatePassword') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                               class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                        @error('password', 'updatePassword') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                               class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">
                    </div>
                </div>

                <button type="submit"
                        class="rounded-2xl border border-gray-200 px-6 py-3 text-sm font-bold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
