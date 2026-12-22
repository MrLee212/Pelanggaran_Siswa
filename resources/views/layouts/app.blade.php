<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pelanggaran Siswa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand">Pelanggaran Siswa</span>
            <div class="navbar-nav">
                <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Data Siswa</a>
                <a class="nav-link {{ request()->routeIs('pelanggaran.*') ? 'active' : '' }}" href="{{ route('pelanggaran.index') }}">Pelanggaran</a>
                <a class="nav-link {{ request()->routeIs('jenis-pelanggaran.*') ? 'active' : '' }}" href="{{ route('jenis-pelanggaran.index') }}">Jenis Pelanggaran</a>
                <a class="nav-link" href="{{ route('portal.index') }}">Portal Siswa/Ortu</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>