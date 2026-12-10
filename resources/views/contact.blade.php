@extends('layouts.master')

@section('title', 'Contact | Toko Buku LnT')

@section('content')
    <div class="container my-5" style="max-width: 600px;">
        <h1 class="fw-bold mb-4">Hubungi Kami</h1>

        <form method="POST" action="/contact">
            {{-- Token anti-CSRF. Hapus baris ini = error 419 Page Expired --}}
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama kamu">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="kamu@email.com">
            </div>
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="4"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
