<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SewaKampus') | SewaKampus</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/items.css') }}">
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <div class="site-header-shell">
        <header class="site-header site-header-actions">
            <a class="wordmark" href="{{ route('dashboard') }}">SewaKampus</a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
                Menu
            </button>

            <nav id="primary-nav" class="header-nav" aria-label="Navigasi utama" data-nav>
                <a href="{{ route('items.index') }}" @class(['is-current' => request()->routeIs('items.index') && ! request()->boolean('mine')]) @if (request()->routeIs('items.index') && ! request()->boolean('mine')) aria-current="page" @endif>Katalog</a>
                <a href="{{ route('items.index', ['mine' => 1]) }}" @class(['is-current' => request()->boolean('mine')]) @if (request()->boolean('mine')) aria-current="page" @endif>Barang saya</a>
                <a href="{{ route('bookings.index') }}" @class(['is-current' => request()->routeIs('bookings.*')]) @if (request()->routeIs('bookings.*')) aria-current="page" @endif>Pengajuan</a>
                <a class="primary-action" href="{{ route('items.create') }}">Tambah barang</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="secondary-action" type="submit">Keluar</button>
                </form>
            </nav>
        </header>
    </div>

    <main class="page-main" id="main">
        @if (session('status'))
            <p class="flash" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>
    <script src="{{ asset('js/items.js') }}" defer></script>
</body>
</html>
