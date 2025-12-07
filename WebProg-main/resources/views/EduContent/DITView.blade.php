@extends('Layout.master')

@section('title', 'DIT - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            User Experience for Digital Immersive Technology
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/DIT.jpeg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Nixon</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            User Experience for Digital Immersive Technology adalah pengalaman pengguna yang berfokus pada interaksi manusia
            dengan teknologi yang bersifat imersif, seperti Virtual Reality (VR), Augmented Reality (AR), dan Mixed Reality
            (MR). Dalam konteks ini, pengguna tidak hanya berinteraksi melalui layar, tetapi juga menjadi bagian dari
            lingkungan digital yang terasa nyata. Tujuan utama dari UX pada teknologi imersif adalah menciptakan sensasi
            kehadiran dan keterlibatan penuh, di mana pengguna dapat berinteraksi secara alami, intuitif, dan tanpa hambatan
            dengan elemen virtual yang ada di sekitarnya.
            <br><br>
            Untuk mencapai pengalaman yang optimal, desain UX pada teknologi imersif perlu memperhatikan aspek kenyamanan,
            navigasi spasial, interaksi natural, serta respons sistem terhadap gerakan dan tindakan pengguna. Faktor-faktor
            seperti latensi rendah, kualitas visual yang realistis, audio 3D, dan kontrol yang mudah juga berperan penting
            dalam menjaga rasa imersi. Selain itu, desainer harus mempertimbangkan kondisi fisik dan emosional pengguna,
            agar pengalaman tetap aman dan menyenangkan. Dengan perancangan UX yang baik, teknologi imersif dapat digunakan
            tidak hanya untuk hiburan, tetapi juga dalam bidang pendidikan, pelatihan, kesehatan, dan industri lainnya
            dengan cara yang lebih efektif dan menarik.

        </p>
    </div>


@endsection
