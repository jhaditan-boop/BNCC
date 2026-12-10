@extends('layouts.master')

@section('title', 'About | Toko Buku LnT')

@section('content')
    <div class="container my-5">
        <div class="row align-items-center g-4">
            <div class="col-12 col-md-6">
                <h1 class="fw-bold">Tentang Kami</h1>
                <p class="text-muted">
                    Toko Buku LnT berdiri buat nemenin kamu belajar coding.
                    Semua buku dipilih sama mentor, jadi no kaleng-kaleng.
                </p>
            </div>
            <div class="col-12 col-md-6">
                <div class="alert alert-info mb-0">
                    💡 Fun fact: halaman ini cuma ±20 baris, karena navbar & footer
                    udah diurus sama master layout.
                </div>
            </div>
        </div>
    </div>
@endsection
