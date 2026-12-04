<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Bhina Sosial') }}</title>

    @php
        $schoolFavicon = \App\Models\MasterData\SchoolProfile::value('favicon');
        $faviconHref = $schoolFavicon
            ? (str_starts_with($schoolFavicon, 'http') ? $schoolFavicon : asset("storage/$schoolFavicon"))
            : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $faviconHref }}">

    @vite('resources/js/app.js')

    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
