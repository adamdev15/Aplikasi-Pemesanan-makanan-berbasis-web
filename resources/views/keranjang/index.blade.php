@extends('website.layouts.app')

@section('title', 'Keranjang Belanja')
@section('meta_description', 'Tinjau produk di keranjang belanja GHEZKA KUE sebelum melanjutkan ke pembayaran.')
@section('breadcrumb', true)

@php $breadcrumb = ['Keranjang' => null]; @endphp

@section('content')
@include('website.components.dummy-data')

@php
    $items = [
        ['id' => 1, 'produk' => $produkTerbaru[0], 'qty' => 4],
        ['id' => 2, 'produk' => $produkTerbaru[1], 'qty' => 2],
        ['id' => 3, 'produk' => $produkTerbaru[4], 'qty' => 1],
    ];
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Keranjang Belanja</h1>
    <p class="mt-1.5 text-sm text-gray-500">Periksa kembali pesanan Anda sebelum checkout.</p>

    @if (count($items))
    <div x-data="cart(@js(collect($items)->map(fn($i) => [
            'id' => $i['id'],
            'nama' => $i['produk']['nama'],
            'foto' => $i['produk']['foto'],
            'kategori' => $i['produk']['kategori'],
            'harga' => $i['produk']['harga'],
            'stok' => $i['produk']['stok'],
            'qty' => $i['qty'],
        ])->values()))"
        class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">

        {{-- Daftar item --}}
        <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
            {{-- Header tabel (desktop) --}}
            <div class="hidden grid-cols-[minmax(0,1fr)_7rem_9rem_8rem_3rem] gap-4 border-b border-gray-100 bg-gray-50 px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 lg:grid">
                <span>Produk</span><span>Harga</span><span class="text-center">Jumlah</span><span class="text-right">Subtotal</span><span></span>
            </div>

            <template x-for="item in items" :key="item.id">
                <div class="grid grid-cols-[4.5rem_minmax(0,1fr)] items-center gap-4 border-b border-gray-100 px-5 py-4 last:border-0 lg:grid-cols-[minmax(0,1fr)_7rem_9rem_8rem_3rem]">
                    <div class="flex min-w-0 items-center gap-3 max-lg:col-span-2">
                        <img :src="item.foto" :alt="item.nama" loading="lazy" class="h-16 w-16 shrink-0 rounded-2xl object-cover">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-gray-900" x-text="item.nama"></p>
                            <p class="text-xs text-gray-500" x-text="item.kategori"></p>
                            <p class="mt-1 text-sm font-bold text-orange-600 lg:hidden" x-text="GK.rupiah(item.harga)"></p>
                        </div>
                    </div>

                    <p class="hidden text-sm font-semibold text-gray-700 lg:block" x-text="GK.rupiah(item.harga)"></p>

                    <div class="flex items-center gap-1 justify-self-start rounded-xl border border-gray-200 p-1 lg:justify-self-center">
                        <button type="button" @click="ubah(item, -1)" aria-label="Kurangi" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">&minus;</button>
                        <span class="w-9 text-center text-sm font-bold" x-text="item.qty"></span>
                        <button type="button" @click="ubah(item, 1)" aria-label="Tambah" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-600 transition hover:bg-orange-50 hover:text-orange-600">+</button>
                    </div>

                    <p class="text-sm font-extrabold text-gray-900 lg:text-right" x-text="GK.rupiah(item.harga * item.qty)"></p>

                    <button type="button" @click="hapus(item)" aria-label="Hapus item"
                            class="flex h-9 w-9 items-center justify-center justify-self-end rounded-xl text-gray-400 transition hover:bg-red-50 hover:text-red-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5h6v2m-1 4v6m-4-6v6M7 7l1 12h8l1-12"/></svg>
                    </button>
                </div>
            </template>

            <div class="flex flex-wrap items-center justify-between gap-3 bg-gray-50 px-5 py-4">
                <a href="{{ url('/produk') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">&larr; Lanjut belanja</a>
                <button type="button" @click="kosongkan()" class="text-sm font-semibold text-red-600 hover:text-red-700">Kosongkan keranjang</button>
            </div>
        </div>

        {{-- Ringkasan --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-base font-extrabold text-gray-900">Ringkasan Belanja</h2>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-600">Total item</dt><dd class="font-semibold text-gray-900" x-text="totalQty + ' pcs'"></dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Subtotal</dt><dd class="font-semibold text-gray-900" x-text="GK.rupiah(subtotal)"></dd></div>
                    <div class="flex justify-between"><dt class="text-gray-600">Estimasi ongkir</dt><dd class="font-semibold text-gray-900">Rp 10.000</dd></div>
                </dl>
                <div class="mt-4 flex items-baseline justify-between border-t border-dashed border-gray-200 pt-4">
                    <span class="text-sm font-bold text-gray-900">Total</span>
                    <span class="text-xl font-extrabold text-orange-600" x-text="GK.rupiah(subtotal + 10000)"></span>
                </div>
                <a href="{{ url('/checkout') }}"
                   class="mt-5 block rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3.5 text-center text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition hover:scale-[1.02]">
                    Lanjut ke Checkout
                </a>
                <p class="mt-3 text-center text-xs text-gray-400">Pembayaran aman melalui Midtrans</p>
            </div>
        </aside>
    </div>
    @else
        <div class="mt-8">
            @include('website.components.empty-state', [
                'judul' => 'Keranjang masih kosong',
                'pesan' => 'Yuk pilih cemilan favorit Anda dan tambahkan ke keranjang.',
                'aksiLabel' => 'Mulai belanja',
                'aksiUrl' => url('/produk'),
            ])
        </div>
    @endif
</div>

@push('scripts')
<script>
function cart(initial) {
    return {
        items: initial,
        get subtotal() { return this.items.reduce((s, i) => s + i.harga * i.qty, 0) },
        get totalQty() { return this.items.reduce((s, i) => s + i.qty, 0) },
        async ubah(item, n) {
            const q = item.qty + n;
            if (q < 1 || q > item.stok) return;
            item.qty = q;
            try { await GK.post('{{ url('/keranjang/update') }}', { id: item.id, qty: q }); }
            catch (e) { item.qty -= n; GK.toast.fire({ icon: 'error', title: 'Gagal memperbarui jumlah' }); }
        },
        async hapus(item) {
            const konfirm = await Swal.fire({
                title: 'Hapus produk ini?', text: item.nama, icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#F97316', cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal'
            });
            if (!konfirm.isConfirmed) return;
            try {
                await GK.post('{{ url('/keranjang/hapus') }}', { id: item.id });
                this.items = this.items.filter(i => i.id !== item.id);
                GK.toast.fire({ icon: 'success', title: 'Produk dihapus dari keranjang' });
            } catch (e) { GK.toast.fire({ icon: 'error', title: 'Gagal menghapus produk' }) }
        },
        async kosongkan() {
            const konfirm = await Swal.fire({
                title: 'Kosongkan keranjang?', icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#EF4444', confirmButtonText: 'Ya, kosongkan', cancelButtonText: 'Batal'
            });
            if (!konfirm.isConfirmed) return;
            try {
                await GK.post('{{ url('/keranjang/kosongkan') }}');
                this.items = [];
                GK.toast.fire({ icon: 'success', title: 'Keranjang dikosongkan' });
            } catch (e) { GK.toast.fire({ icon: 'error', title: 'Gagal mengosongkan keranjang' }) }
        }
    }
}
</script>
@endpush
@endsection
