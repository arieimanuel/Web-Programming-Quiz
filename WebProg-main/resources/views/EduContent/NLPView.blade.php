@extends('Layout.master')

@section('title', 'Natural Language Processing - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Natural Language Processing
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/NLP.jpeg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Theo</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Natural Language Processing adalah cabang dari kecerdasan buatan yang fokus pada interaksi antara komputer dan
            bahasa manusia. Teknologi ini memungkinkan komputer untuk memahami, menganalisis, dan menghasilkan bahasa alami,
            sehingga manusia dapat berkomunikasi dengan mesin secara lebih intuitif.
            <br><br>
            Penerapan NLP sangat luas, termasuk dalam pembuatan chatbots, penerjemah otomatis, analisis sentimen di media
            sosial, dan sistem pencarian informasi. Dengan menggunakan NLP, komputer tidak hanya membaca teks, tetapi juga
            mampu memahami konteks, makna, dan emosi di balik bahasa manusia, sehingga interaksi menjadi lebih efektif dan
            alami.


        </p>
    </div>


@endsection
