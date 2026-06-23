<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/id/8/87/Ukrida_logobaru.png" type="image/png">
    <title>@yield('title', 'UTP — UkridaTechPulse')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>
