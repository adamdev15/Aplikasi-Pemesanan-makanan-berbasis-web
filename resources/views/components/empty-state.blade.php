@props([
    'judul' => 'Belum ada data',
    'pesan' => 'Data yang Anda cari belum tersedia.',
    'aksiLabel' => null,
    'aksiUrl' => null,
])

<div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-gray-200 bg-white px-6 py-16 text-center">
    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-orange-50 text-orange-500">
        <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.4a1 1 0 0 1 .98.8L6 12.6a2 2 0 0 0 1.96 1.6h8.5a2 2 0 0 0 1.95-1.53l1.35-5.57H5.1M9 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/>
        </svg>
    </span>
    <h3 class="mt-5 text-lg font-bold text-gray-900">{{ $judul }}</h3>
    <p class="mt-1.5 max-w-sm text-sm text-gray-500">{{ $pesan }}</p>
    @if ($aksiLabel && $aksiUrl)
        <a href="{{ $aksiUrl }}"
           class="mt-6 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/25 transition hover:scale-105">
            {{ $aksiLabel }}
        </a>
    @endif
</div>
