@props(['status' => 'pending', 'label' => null])

@php
    $map = [
        'pending'    => 'bg-amber-50 text-amber-700 ring-amber-200',
        'paid'       => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'diproses'   => 'bg-blue-50 text-blue-700 ring-blue-200',
        'dikirim'    => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'selesai'    => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'dibatalkan' => 'bg-red-50 text-red-700 ring-red-200',
    ];
    $cls = $map[$status] ?? 'bg-gray-100 text-gray-700 ring-gray-200';
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide ring-1 {{ $cls }}">
    {{ $label ?? ucfirst($status) }}
</span>
