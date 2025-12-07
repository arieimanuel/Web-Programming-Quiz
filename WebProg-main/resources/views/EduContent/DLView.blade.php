@extends('Layout.master')

@section('title', 'Deep Learning - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Deep Learning
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/DL.jpeg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Theo</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Deep Learning adalah cabang dari machine learning yang menggunakan jaringan saraf tiruan dengan banyak lapisan
            untuk memproses data secara hierarkis. Setiap lapisan dalam jaringan ini mampu mengekstraksi fitur atau pola
            dari data, mulai dari yang sederhana hingga yang sangat kompleks. Pendekatan ini memungkinkan sistem deep
            learning untuk mengenali pola dalam data besar dan tidak terstruktur, seperti gambar, suara, dan teks, dengan
            tingkat akurasi yang tinggi dibandingkan metode machine learning tradisional.
            <br><br>
            Penerapan deep learning sangat luas, mulai dari pengenalan wajah, pengenalan suara, penerjemahan bahasa
            otomatis, hingga kendaraan otonom. Keunggulan utama deep learning adalah kemampuannya untuk belajar secara
            otomatis dari data mentah tanpa perlu ekstraksi fitur manual. Namun, metode ini membutuhkan jumlah data yang
            besar dan daya komputasi yang tinggi agar model dapat berfungsi optimal. Dengan perkembangan teknologi hardware
            dan algoritma, deep learning kini menjadi salah satu pilar utama dalam pengembangan kecerdasan buatan modern.

        </p>
    </div>


@endsection
