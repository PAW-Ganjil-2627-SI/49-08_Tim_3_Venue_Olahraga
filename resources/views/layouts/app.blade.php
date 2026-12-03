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
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Venue Olahraga</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            @php
                // Menu untuk semua user (admin juga bisa booking)
                $menuUtama = [
                    ['route' => 'dashboard',      'pattern' => 'dashboard',  'label' => 'Dashboard'],
                    ['route' => 'lapangan.index', 'pattern' => 'lapangan.*', 'label' => 'Lapangan'],
                    ['route' => 'jadwal.index',   'pattern' => 'jadwal.*',   'label' => 'Jadwal'],
                    ['route' => 'booking.index',  'pattern' => 'booking.*',  'label' => 'Booking Saya'],
                ];

                // Menu khusus admin, dikelompokkan di dropdown "Kelola"
                $menuAdmin = [
                    ['route' => 'admin.pelanggan.index',  'pattern' => 'admin.pelanggan.*',  'label' => 'Pelanggan'],
                    ['route' => 'admin.lapangan.index',   'pattern' => 'admin.lapangan.*',   'label' => 'Lapangan'],
                    ['route' => 'admin.instruktur.index', 'pattern' => 'admin.instruktur.*', 'label' => 'Instruktur'],
                    ['route' => 'admin.alat.index',       'pattern' => 'admin.alat.*',       'label' => 'Alat'],
                    ['route' => 'admin.booking.index',    'pattern' => 'admin.booking.*',    'label' => 'Booking'],
                    ['route' => 'admin.pembayaran.index', 'pattern' => 'admin.pembayaran.*', 'label' => 'Pembayaran'],
                ];
                $menuAdmin = array_filter($menuAdmin, fn ($m) => Route::has($m['route']));
            @endphp

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    @foreach ($menuUtama as $item)
                        @continue(! Route::has($item['route']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}"
                               href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
                        </li>
                    @endforeach

                    @if (Auth::user()->isAdmin() && count($menuAdmin))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kelola</a>
                            <ul class="dropdown-menu">
                                @foreach ($menuAdmin as $item)
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs($item['pattern']) ? 'active' : '' }}"
                                           href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-nowrap {{ request()->routeIs('profil.*') ? 'active' : '' }}"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->nama }}
                            <span class="badge {{ Auth::user()->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst(Auth::user()->role) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profil.edit') }}">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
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