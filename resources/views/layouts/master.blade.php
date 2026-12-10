{{-- LAYOUT UTAMA ("denah rumah"). Semua halaman pakai file ini lewat @extends --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- "Ruangan kosong" buat judul tab. Kalau halaman nggak ngisi, pakai default --}}
    <title>@yield('title', 'Toko Buku LnT')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- "Furnitur siap pasang": navbar ditulis sekali di partials/ --}}
    @include('partials.navbar')

    {{-- "Ruangan kosong" utama: isinya beda-beda tiap halaman --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
