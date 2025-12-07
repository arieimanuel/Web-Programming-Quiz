@extends('Layout.master')

@section('title', 'UX - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            User Experience
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/UX.webp') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Nixon</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            User Experience atau pengalaman pengguna adalah keseluruhan kesan dan perasaan yang dialami seseorang ketika
            berinteraksi dengan sebuah produk atau sistem, seperti aplikasi, website, maupun perangkat digital lainnya. UX
            tidak hanya berfokus pada tampilan visual, tetapi juga mencakup kemudahan penggunaan, kenyamanan, kecepatan, dan
            seberapa baik produk tersebut memenuhi kebutuhan serta harapan pengguna. Tujuan utama dari UX adalah menciptakan
            interaksi yang menyenangkan dan efisien, sehingga pengguna merasa puas dan ingin terus menggunakan produk
            tersebut.
            <br><br>
            Dalam pengembangannya, UX melibatkan riset mendalam terhadap perilaku dan kebutuhan pengguna, pembuatan
            prototipe, serta pengujian untuk memastikan bahwa setiap elemen dirancang berdasarkan pengalaman nyata pengguna.
            Faktor-faktor penting dalam UX antara lain navigasi yang jelas, tampilan yang konsisten, waktu respon yang
            cepat, serta desain yang ramah bagi berbagai jenis pengguna. Dengan memperhatikan aspek-aspek tersebut, sebuah
            produk tidak hanya terlihat menarik, tetapi juga memberikan nilai tambah melalui pengalaman yang intuitif,
            nyaman, dan bermakna bagi penggunanya.

        </p>
    </div>


@endsection
