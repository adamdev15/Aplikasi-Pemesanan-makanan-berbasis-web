@php
    $items = $breadcrumb ?? [];
@endphp

@if (!empty($items))
<nav aria-label="Breadcrumb" class="text-sm">
    <ol class="flex flex-wrap items-center gap-1.5 text-gray-500">
        <li><a href="{{ url('/') }}" class="transition hover:text-orange-600">Beranda</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true" class="text-gray-300">/</li>
            <li>
                @if ($url && !$loop->last)
                    <a href="{{ $url }}" class="transition hover:text-orange-600">{{ $label }}</a>
                @else
                    <span class="font-semibold text-gray-800">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
