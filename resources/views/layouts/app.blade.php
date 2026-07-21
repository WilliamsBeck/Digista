<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/ukrida-logo.png') }}" type="image/png">
    <title>@yield('title', 'Digista — Digital Skill Assessment')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @yield('content')
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('sweet_error'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Harap Tunggu',
            text: '{!! session('sweet_error') !!}',
            confirmButtonColor: '#0F2C5C'
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>
