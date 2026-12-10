{{-- 1. Pakai denah rumah dari layouts/master.blade.php --}}
@extends('layouts.master')

{{-- 2. Isi "ruangan" title (single line) --}}
@section('title', 'Home | Toko Buku LnT')

{{-- 3. Isi "ruangan" content (multi line, wajib ditutup @endsection) --}}
@section('content')
    {{-- HERO --}}
    <div class="bg-light py-5">
        <div class="container">
            <h1 class="fw-bold">Selamat datang di Toko Buku LnT 👋</h1>
            <p class="lead text-muted">Tempat cari buku coding biar makin jago.</p>
            <a href="/about" class="btn btn-primary btn-lg">Kenalan dulu</a>
        </div>
    </div>

    {{-- KARTU BUKU (pindahan dari latihan.blade.php) --}}
    <div class="container my-5">
        <h2 class="fw-bold mb-4">Buku Terlaris</h2>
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
@endsection
