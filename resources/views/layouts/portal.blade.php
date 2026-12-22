<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Siswa & Orang Tua')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('portal.index') }}">Portal Poin Siswa &amp; Orang Tua</a>
            <span class="navbar-text small text-light opacity-75">Mode Lihat (Read-Only)</span>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content')
    </div>
</body>
</html>
