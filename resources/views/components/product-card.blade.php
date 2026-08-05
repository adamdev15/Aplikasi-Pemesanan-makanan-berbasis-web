@props(['produk'])

@php
    $habis = ($produk['stok'] ?? 0) < 1;
@endphp

<article class="group animate-fade-up flex flex-col overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-500/10">
    <a href="{{ url('/produk/'.$produk['slug']) }}" class="relative block aspect-[4/3] overflow-hidden bg-gray-100">
        <img src="{{ $produk['foto'] }}" alt="{{ $produk['nama'] }}" loading="lazy"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-110">

        <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
            @if ($habis)
                <span class="rounded-full bg-gray-900/85 px-2.5 py-1 text-[11px] font-bold text-white">Habis</span>
            @else
                @if (!empty($produk['terbaru']))
                    <span class="rounded-full bg-gradient-to-r from-orange-500 to-amber-500 px-2.5 py-1 text-[11px] font-bold text-white shadow">Terbaru</span>
                @endif
                @if (!empty($produk['terlaris']))
                    <span class="rounded-full bg-red-500 px-2.5 py-1 text-[11px] font-bold text-white shadow">Terlaris</span>
                @endif
            @endif
        </div>

        <span class="absolute bottom-3 left-3 rounded-full bg-white/85 px-2.5 py-1 text-[11px] font-semibold text-gray-700 backdrop-blur">
            {{ $produk['kategori'] }}
        </span>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <h3 class="line-clamp-2 text-sm font-bold text-gray-900 sm:text-base">
            <a href="{{ url('/produk/'.$produk['slug']) }}" class="transition hover:text-orange-600">{{ $produk['nama'] }}</a>
        </h3>

        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-lg font-extrabold text-orange-600">Rp {{ number_format($produk['harga'], 0, ',', '.') }}</span>
            <span class="text-xs text-gray-500">/ {{ $produk['satuan'] ?? 'pcs' }}</span>
        </div>

        <p class="mt-1 text-xs {{ $habis ? 'text-red-500' : 'text-gray-500' }}">
            {{ $habis ? 'Stok habis' : 'Stok tersedia: '.$produk['stok'] }}
        </p>

        <div class="mt-4 grid grid-cols-2 gap-2">
            <a href="{{ url('/produk/'.$produk['slug']) }}"
               class="rounded-xl border border-gray-200 px-3 py-2.5 text-center text-xs font-semibold text-gray-700 transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                Lihat Detail
            </a>
            <button type="button"
                    @if ($habis) disabled @endif
                    x-data
                    @click="
                        $el.disabled = true;
                        GK.post('{{ url('/keranjang/tambah') }}', { produk_id: {{ $produk['id'] }}, qty: 1 })
                          .then(r => { GK.toast.fire({ icon: 'success', title: 'Ditambahkan ke keranjang' }); })
                          .catch(() => GK.toast.fire({ icon: 'error', title: 'Gagal menambahkan' }))
                          .finally(() => $el.disabled = false);
                    "
                    class="rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-3 py-2.5 text-xs font-semibold text-white shadow-lg shadow-orange-500/20 transition hover:scale-[1.03] disabled:cursor-not-allowed disabled:from-gray-300 disabled:to-gray-300 disabled:shadow-none">
                + Keranjang
            </button>
        </div>
    </div>
</article>
