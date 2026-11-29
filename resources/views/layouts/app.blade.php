<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NetExpert') | Sistem Pakar Troubleshooting Koneksi Internet</title>
    <link rel="stylesheet" href="{{ asset('css/netexpert.css') }}">
    <link rel="stylesheet" href="{{ asset('css/revisi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="nav-inner">
            <a class="brand" href="{{ route('beranda') }}">Net<span>Expert</span></a>
            <nav class="menu">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('diagnosis.pilih') }}" class="{{ request()->routeIs('diagnosis.*') ? 'active' : '' }}">Diagnosis</a>
                <a href="{{ route('gangguan.index') }}" class="{{ request()->routeIs('gangguan.*') ? 'active' : '' }}">Daftar Gangguan</a>
                <a href="{{ route('pakar.index') }}" class="{{ request()->routeIs('pakar.*') ? 'active' : '' }}">Expert</a>

                @auth
                    <a href="{{ route('pengetahuan.index') }}" class="{{ request()->routeIs('pengetahuan.*') ? 'active' : '' }}">Basis Pengetahuan</a>
                    <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                        @csrf
                        <button type="submit">Logout</button> 
                    </form>
                @else
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
