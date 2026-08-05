@extends('website.layouts.app')

@section('title', 'Riwayat Pesanan')
@section('meta_description', 'Lihat riwayat pesanan, status pembayaran, dan unduh invoice pesanan GHEZKA KUE Anda.')
@section('breadcrumb', true)

@php $breadcrumb = ['Riwayat Pesanan' => null]; @endphp

@section('content')
@php
    $pesanan = [
        ['invoice' => 'INV-20260731-0012', 'tanggal' => '31 Juli 2026, 09:14', 'total' => 78000, 'bayar' => 'paid',    'status' => 'dikirim',  'items' => 3],
        ['invoice' => 'INV-20260728-0007', 'tanggal' => '28 Juli 2026, 15:02', 'total' => 45000, 'bayar' => 'pending', 'status' => 'pending',  'items' => 2],
        ['invoice' => 'INV-20260715-0031', 'tanggal' => '15 Juli 2026, 08:30', 'total' => 132500,'bayar' => 'paid',    'status' => 'selesai',  'items' => 6],
    ];
    $tab = request('status', 'semua');
@endphp

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">Riwayat Pesanan</h1>
    <p class="mt-1.5 text-sm text-gray-500">Pantau status pesanan dan pembayaran Anda.</p>

    {{-- Tabs --}}
    <div class="no-scrollbar mt-6 flex gap-2 overflow-x-auto pb-1">
        @foreach (['semua' => 'Semua', 'pending' => 'Menunggu Bayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'] as $key => $label)
            <a href="?status={{ $key }}"
               class="shrink-0 rounded-xl px-4 py-2 text-sm font-semibold transition {{ $tab === $key ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-lg shadow-orange-500/20' : 'border border-gray-200 bg-white text-gray-600 hover:border-orange-300 hover:text-orange-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if (count($pesanan))
        <div class="mt-6 space-y-4">
            @foreach ($pesanan as $p)
                <article class="animate-fade-up rounded-3xl border border-gray-100 bg-white p-5 shadow-sm transition hover:shadow-lg hover:shadow-gray-900/5">
                    <div class="grid grid-cols-[minmax(0,1fr)_auto] items-start gap-4 border-b border-dashed border-gray-200 pb-4 sm:flex sm:justify-between">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-extrabold text-gray-900">{{ $p['invoice'] }}</p>
                            <p class="mt-0.5 text-xs text-gray-500">{{ $p['tanggal'] }} &middot; {{ $p['items'] }} item</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            @include('website.components.status-badge', ['status' => $p['bayar'], 'label' => $p['bayar'] === 'paid' ? 'Lunas' : 'Belum Bayar'])
                            @include('website.components.status-badge', ['status' => $p['status'], 'label' => null])
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-[minmax(0,1fr)_auto] items-center gap-4 sm:flex sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500">Total pembayaran</p>
                            <p class="text-lg font-extrabold text-orange-600">Rp {{ number_format($p['total'], 0, ',', '.') }}</p>
                        </div>

                        <div class="flex flex-wrap justify-end gap-2">
                            <a href="{{ url('/pesanan/'.$p['invoice']) }}"
                               class="rounded-xl border border-gray-200 px-4 py-2.5 text-xs font-semibold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">Detail</a>
                            <a href="{{ url('/pesanan/'.$p['invoice'].'/invoice') }}"
                               class="rounded-xl border border-gray-200 px-4 py-2.5 text-xs font-semibold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">Download Invoice</a>
                            @if ($p['bayar'] === 'pending')
                                <button type="button"
                                        onclick="bayarLagi('{{ $p['invoice'] }}')"
                                        class="rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-orange-500/20 transition hover:scale-105">
                                    Bayar Lagi
                                </button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="mt-6">
            @include('website.components.empty-state', [
                'judul' => 'Belum ada pesanan',
                'pesan' => 'Pesanan yang Anda buat akan tampil di halaman ini.',
                'aksiLabel' => 'Mulai belanja',
                'aksiUrl' => url('/produk'),
            ])
        </div>
    @endif
</div>

@push('scripts')
<script>
async function bayarLagi(invoice) {
    try {
        const data = await GK.post('{{ url('/pesanan') }}/' + invoice + '/bayar-ulang');
        window.snap.pay(data.snap_token, {
            onSuccess: () => location.reload(),
            onPending: () => location.reload(),
            onError:   () => GK.toast.fire({ icon: 'error', title: 'Pembayaran gagal' })
        });
    } catch (e) {
        GK.toast.fire({ icon: 'error', title: 'Tidak dapat memproses pembayaran' });
    }
}
</script>
@endpush
@endsection
