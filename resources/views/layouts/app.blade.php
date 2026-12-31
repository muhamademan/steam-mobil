<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Soraya Steam — steam mobil & motor hidrolik. Hasil kinclong, cepat, dan harga bersahabat. Booking online tanpa antre.')">
    <meta name="theme-color" content="#0d1013">
    <meta property="og:title" content="{{ config('app.name') }}">
    <meta property="og:image" content="{{ asset('images/soraya-logo.jpg') }}">
    <title>@yield('title', config('app.name'))</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/soraya-logo-sm.jpg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=lilita-one:400|outfit:500,600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-slate-600 antialiased selection:bg-sun selection:text-night">
    @yield('content')
</body>
</html>
