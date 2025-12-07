@extends('Layout.master')

@section('title', 'IM - EduFun')

@section('konten')
    <div class='container mt-5'>
        <h1 class='fw-semibold'>Interactive Multimedia</h1>
    </div>


    <div class="container my-5">
        <!-- Article 1 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 ">
                    <img src="{{ asset('images/hci.jpg') }}" class="img-fluid rounded-4" alt="Human and Computer Interaction">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Human and Computer Interaction</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Nixon</small>
                        </p>
                        <p class="card-text">
                            Human-Computer Interaction atau HCI adalah studi tentang bagaimana manusia berinteraksi
                            dengan...
                        </p>
                        <a href="{{ route('EduContent.HCIView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 2 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/UX.webp') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">User Experience</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Nixon</small>
                        </p>
                        <p class="card-text">
                            User Experience (UX) adalah keseluruhan pengalaman dan kesan yang dirasakan pengguna saat
                            berinteraksi dengan suatu produk atau layanan...
                        </p>
                        <a href="{{ route('EduContent.UXView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Article 3 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/DIT.jpeg') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">User Experience for Digital Immersive Technology.</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Nixon</small>
                        </p>
                        <p class="card-text">
                            Digital Immersive Technology adalah pengalaman keseluruhan yang dirasakan pengguna saat
                            berinteraksi dengan teknologi imersif digital...
                        </p>
                        <a href="{{ route('EduContent.DITView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
