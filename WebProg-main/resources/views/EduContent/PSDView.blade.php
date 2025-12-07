@extends('Layout.master')

@section('title', 'PSD - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Pattern Software Design
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/PSD.webp') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Jason</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Pattern Software Design atau pola desain perangkat lunak adalah solusi umum yang telah teruji untuk
            menyelesaikan permasalahan berulang dalam pengembangan perangkat lunak. Pola ini tidak berbentuk kode siap
            pakai, melainkan rancangan konseptual yang membantu pengembang menulis kode yang lebih efisien, terstruktur, dan
            mudah dikelola. Dengan memahami pattern, seorang developer dapat menghindari kesalahan umum, meningkatkan
            fleksibilitas sistem, serta mempermudah proses pemeliharaan dan pengembangan di masa depan. Pattern biasanya
            muncul dari pengalaman praktis para ahli yang menemukan cara terbaik untuk menyelesaikan masalah tertentu di
            berbagai proyek perangkat lunak.
            <br><br>
            Secara umum, pola desain dibagi menjadi tiga kategori utama: Creational, Structural, dan Behavioral. Pola
            Creational berfokus pada cara membuat objek tanpa menimbulkan ketergantungan yang kuat, contohnya Singleton dan
            Factory Method. Pola Structural membantu menyusun hubungan antar objek agar sistem lebih efisien, seperti
            Adapter dan Decorator. Sedangkan pola Behavioral mengatur komunikasi antar objek agar lebih dinamis, misalnya
            Observer dan Strategy. Dengan memahami dan menerapkan berbagai pattern ini, pengembang dapat membangun perangkat
            lunak yang tidak hanya berfungsi dengan baik, tetapi juga mudah diperluas dan dipahami oleh tim pengembang
            lainnya.

        </p>
    </div>


@endsection
