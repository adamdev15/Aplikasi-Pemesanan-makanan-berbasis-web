<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($setting) && $setting->nama_toko ? $setting->nama_toko : config('app.name', 'Ghezka Kue') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if(isset($setting) && $setting->logo)
        <link rel="icon" type="image/png" href="{{ Storage::url($setting->logo) }}">
        <link rel="shortcut icon" href="{{ Storage::url($setting->logo) }}">
        <link rel="apple-touch-icon" href="{{ Storage::url($setting->logo) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @endif
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50">
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-md bg-white rounded-[2rem] shadow-2xl overflow-hidden relative">
            <div class="p-8 md:p-12 flex flex-col justify-center relative min-h-[600px]">
                @yield('content')
                {{ $slot ?? '' }}

                <p class="mt-8 text-center text-xs text-gray-400 absolute bottom-6 left-0 right-0">
                    &copy; {{ date('Y') }} {{ $setting->nama_toko ?? 'Ghezka Kue' }}. Semua hak cipta dilindungi.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
