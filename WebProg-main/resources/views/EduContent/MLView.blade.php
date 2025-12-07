@extends('Layout.master')

@section('title', 'Machine Learning - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Machine Learning
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/machinelearning.png') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Theo</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Machine Learning adalah cabang dari kecerdasan buatan yang memungkinkan komputer untuk belajar dari data dan
            membuat prediksi atau keputusan tanpa perlu diprogram secara eksplisit untuk setiap tugas. Sistem machine
            learning menganalisis pola dari data historis untuk mengenali hubungan dan tren, sehingga dapat digunakan untuk
            memprediksi hasil di masa depan atau mengklasifikasikan informasi baru dengan akurat.
            <br><br>
            Penerapan machine learning sangat luas, mulai dari rekomendasi produk di platform e-commerce, deteksi penipuan
            pada transaksi keuangan, hingga diagnosis penyakit dalam bidang kesehatan. Kunci keberhasilan machine learning
            terletak pada kualitas dan kuantitas data yang digunakan serta pemilihan algoritma yang tepat. Dengan pendekatan
            yang benar, machine learning dapat membantu organisasi dan individu membuat keputusan yang lebih cepat, cerdas,
            dan berbasis data.

        </p>
    </div>


@endsection
