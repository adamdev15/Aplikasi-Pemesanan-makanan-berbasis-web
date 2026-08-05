@extends('website.layouts.app')

@section('title', 'Checkout')
@section('meta_description', 'Selesaikan pesanan Anda di GHEZKA KUE dengan pembayaran aman melalui Midtrans.')
@section('breadcrumb', true)

@php $breadcrumb = ['Keranjang' => url('/keranjang'), 'Checkout' => null]; @endphp

@section('content')
@include('website.components.dummy-data')

@php
    $items = [
        ['produk' => $produkTerbaru[0], 'qty' => 4],
        ['produk' => $produkTerbaru[1], 'qty' => 2],
        ['produk' => $produkTerbaru[4], 'qty' => 1],
    ];
    $subtotal = collect($items)->sum(fn ($i) => $i['produk']['harga'] * $i['qty']);
    $ongkir = 10000;
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Checkout</h1>
    <p class="mt-1.5 text-sm text-gray-500">Lengkapi data penerima, lalu selesaikan pembayaran.</p>

    <form id="form-checkout" method="POST" action="{{ url('/checkout') }}"
          x-data="{ loading: false }" @submit.prevent="bayar($el, $data)"
          class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
        @csrf

        {{-- Form data penerima --}}
        <div class="space-y-5 rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-gray-900">Data Penerima</h2>

            <div>
                <label for="nama_penerima" class="block text-sm font-semibold text-gray-700">Nama Penerima <span class="text-red-500">*</span></label>
                <input id="nama_penerima" name="nama_penerima" type="text" required maxlength="100"
                       value="{{ old('nama_penerima', auth()->user()->name ?? '') }}"
                       class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100 @error('nama_penerima') border-red-400 @enderror">
                @error('nama_penerima') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="no_wa" class="block text-sm font-semibold text-gray-700">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <input id="no_wa" name="no_wa" type="tel" required inputmode="numeric" pattern="[0-9+\s-]{9,20}" maxlength="20"
                       placeholder="08xxxxxxxxxx" value="{{ old('no_wa') }}"
                       class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100 @error('no_wa') border-red-400 @enderror">
                @error('no_wa') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="alamat" class="block text-sm font-semibold text-gray-700">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea id="alamat" name="alamat" rows="3" required maxlength="500"
                          placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota"
                          class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100 @error('alamat') border-red-400 @enderror">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="catatan" class="block text-sm font-semibold text-gray-700">Catatan <span class="font-normal text-gray-400">(opsional)</span></label>
                <textarea id="catatan" name="catatan" rows="2" maxlength="300" placeholder="Contoh: jangan pakai saus pedas"
                          class="mt-2 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-orange-400 focus:bg-white focus:ring-4 focus:ring-orange-100">{{ old('catatan') }}</textarea>
            </div>

            <div class="rounded-2xl bg-orange-50 p-4 text-xs leading-relaxed text-orange-700">
                Pesanan yang masuk sebelum pukul 12.00 WIB akan dikirim di hari yang sama. Pastikan nomor WhatsApp aktif agar kurir mudah menghubungi Anda.
            </div>
        </div>

        {{-- Ringkasan --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-base font-extrabold text-gray-900">Ringkasan Pesanan</h2>

                <ul class="mt-5 space-y-3">
                    @foreach ($items as $i)
                        <li class="flex items-center gap-3">
                            <img src="{{ $i['produk']['foto'] }}" alt="{{ $i['produk']['nama'] }}" loading="lazy" class="h-12 w-12 shrink-0 rounded-xl object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-800">{{ $i['produk']['nama'] }}</p>
                                <p class="text-xs text-gray-500">{{ $i['qty'] }} &times; Rp {{ number_format($i['produk']['harga'], 0, ',', '.') }}</p>
                            </div>
                            <span class="shrink-0 text-sm font-bold text-gray-900">Rp {{ number_format($i['produk']['harga'] * $i['qty'], 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-5 space-y-3 border-t border-dashed border-gray-200 pt-5 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd class="font-semibold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Ongkir</dt><dd class="font-semibold text-gray-900">Rp {{ number_format($ongkir, 0, ',', '.') }}</dd></div>
                    <div class="flex items-baseline justify-between border-t border-dashed border-gray-200 pt-3">
                        <dt class="text-sm font-bold text-gray-900">Total</dt>
                        <dd class="text-xl font-extrabold text-orange-600">Rp {{ number_format($subtotal + $ongkir, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <button type="submit" :disabled="loading"
                        class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.02] disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-300">
                    <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
                    <span x-text="loading ? 'Memproses...' : 'Bayar Sekarang'"></span>
                </button>

                <p class="mt-3 text-center text-xs text-gray-400">Transfer bank, VA, e-wallet, dan QRIS via Midtrans</p>
            </div>
        </aside>
    </form>
</div>

@push('scripts')
<script>
async function bayar(form, state) {
    state.loading = true;
    try {
        const res = await fetch(form.action, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': GK.csrf, 'Accept': 'application/json' },
            body: new FormData(form)
        });
        const data = await res.json();

        if (!res.ok) {
            const pesan = data.message || 'Periksa kembali data Anda.';
            Swal.fire({ icon: 'error', title: 'Gagal memproses', text: pesan, confirmButtonColor: '#F97316' });
            state.loading = false;
            return;
        }

        // Midtrans Snap
        window.snap.pay(data.snap_token, {
            onSuccess: (r) => { GK.toast.fire({ icon: 'success', title: 'Pembayaran berhasil' }); window.location = '{{ url('/pesanan') }}'; },
            onPending: () => { GK.toast.fire({ icon: 'info', title: 'Menunggu pembayaran' }); window.location = '{{ url('/pesanan') }}'; },
            onError:   () => { Swal.fire({ icon: 'error', title: 'Pembayaran gagal', confirmButtonColor: '#F97316' }); state.loading = false; },
            onClose:   () => { GK.toast.fire({ icon: 'warning', title: 'Pembayaran belum diselesaikan' }); state.loading = false; }
        });
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Terjadi kesalahan', text: 'Silakan coba lagi.', confirmButtonColor: '#F97316' });
        state.loading = false;
    }
}
</script>
@endpush
@endsection
