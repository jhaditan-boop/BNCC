{{-- =========================================================
     PRAKTIK BAGIAN A: BOOTSTRAP (file ini masih HTML biasa)
     URL: http://127.0.0.1:8000/latihan
     ========================================================= --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Bootstrap</title>

    {{-- [B1] CSS Bootstrap: semua tampilan (warna, jarak, grid, tombol) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    {{-- [B5] NAVBAR --}}
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">📚 Toko Buku LnT</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuLatihan">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuLatihan">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="#">Home</a>
                    <a class="nav-link" href="#">About</a>
                    <a class="nav-link" href="#">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-5">

        {{-- [B1] Cek Bootstrap udah nyala: font-nya langsung berubah --}}
        <h1 class="fw-bold text-primary">Halo, Bootstrap! 👋</h1>
        <p class="text-muted">Kalau font-nya berubah, berarti Bootstrap udah ke-load.</p>

        {{-- [B2] BUTTON + SPACING --}}
        <h4 class="mt-5 mb-3">Tombol</h4>
        <button class="btn btn-primary">Primary</button>
        <button class="btn btn-success">Success</button>
        <button class="btn btn-danger btn-sm">Danger kecil</button>
        <button class="btn btn-outline-dark btn-lg">Outline gede</button>

        {{-- [B3] GRID 12 KOLOM --}}
        <h4 class="mt-5 mb-3">Grid</h4>
        <div class="row text-white text-center g-2">
            <div class="col-8"><div class="bg-primary p-3">col-8</div></div>
            <div class="col-4"><div class="bg-info p-3">col-4</div></div>
        </div>
        <div class="row text-white text-center g-2 mt-1">
            <div class="col-4"><div class="bg-dark p-3">col-4</div></div>
            <div class="col-4"><div class="bg-dark p-3">col-4</div></div>
            <div class="col-4"><div class="bg-dark p-3">col-4</div></div>
        </div>

        {{-- [B4] CARD + GRID RESPONSIF: HP 1 kolom, tablet 2, laptop 3 --}}
        <h4 class="mt-5 mb-3">Buku Terlaris</h4>
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Belajar Laravel</h5>
                        <p class="card-text text-muted">Rp 89.000</p>
                        <a href="#" class="btn btn-primary">Beli</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Bootstrap Kilat</h5>
                        <p class="card-text text-muted">Rp 75.000</p>
                        <a href="#" class="btn btn-primary">Beli</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">PHP untuk Pemula</h5>
                        <p class="card-text text-muted">Rp 99.000</p>
                        <a href="#" class="btn btn-primary">Beli</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- [B1] JS Bootstrap: buat komponen yang bisa diklik (navbar collapse, dropdown, modal) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
