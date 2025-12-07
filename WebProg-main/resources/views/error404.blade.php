@extends('Layout.master')

@section('title', 'Page Not Found')

@section('konten')
    <div class="container text-center my-5">
        <h1 class="display-4 fw-bold text-danger mb-3">404</h1>
        <h3 class="mb-4">Oops! Halaman yang kamu cari tidak ditemukan.</h3>
        <p class="text-muted mb-5">
            Mungkin halaman sudah dipindahkan, dihapus, atau kamu salah mengetik URL.
        </p>
        <a href="{{ url('/') }}" class="btn btn-dark rounded-pill px-4 py-2">Kembali ke Home</a>
    </div>
@endsection
