<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Venue Olahraga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Venue Olahraga</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                @php
    $menu = [
        ['route' => 'dashboard',              'pattern' => 'dashboard',          'label' => 'Dashboard',        'admin' => false],
        ['route' => 'lapangan.index',         'pattern' => 'lapangan.*',         'label' => 'Lapangan',         'admin' => false],
        ['route' => 'jadwal.index',           'pattern' => 'jadwal.*',           'label' => 'Jadwal',           'admin' => false],
        ['route' => 'booking.index',          'pattern' => 'booking.*',          'label' => 'Booking Saya',     'admin' => false],
        ['route' => 'admin.pelanggan.index',  'pattern' => 'admin.pelanggan.*',  'label' => 'Kelola Pelanggan', 'admin' => true],
        ['route' => 'admin.lapangan.index',   'pattern' => 'admin.lapangan.*',   'label' => 'Kelola Lapangan',  'admin' => true],
        ['route' => 'admin.instruktur.index', 'pattern' => 'admin.instruktur.*', 'label' => 'Kelola Instruktur', 'admin' => true],
        ['route' => 'admin.alat.index',       'pattern' => 'admin.alat.*',       'label' => 'Kelola Alat',      'admin' => true],
        ['route' => 'admin.booking.index',    'pattern' => 'admin.booking.*',    'label' => 'Kelola Booking',   'admin' => true],
        ['route' => 'admin.pembayaran.index', 'pattern' => 'admin.pembayaran.*', 'label' => 'Pembayaran',       'admin' => true],
        ['route' => 'profil.edit',            'pattern' => 'profil.*',           'label' => 'Profil Saya',      'admin' => false],
    ];
@endphp
<ul class="navbar-nav me-auto">
    @foreach($menu as $item)
        @continue($item['admin'] && ! Auth::user()->isAdmin())
        @continue(! Route::has($item['route']))
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}" href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
        </li>
    @endforeach
</ul>

                <span class="navbar-text me-3 text-nowrap">
                    {{ Auth::user()->nama }}
                    <span class="badge {{ Auth::user()->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst(Auth::user()->role) }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>