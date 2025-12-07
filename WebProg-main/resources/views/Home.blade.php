@extends('Layout.master')

@section('title', 'Home - EduFun')

@section('konten')
    <!-- Banner -->
    <div class="container mt-4">
        <img src="{{ asset('images/banner.jpg') }}" class="img-fluid w-100" style="height: 400px; object-fit: cover;"
            alt="Banner EduFun">
    </div>

    <!-- Articles Section -->
    <div class="container my-5">
        <!-- Article 1 -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/PSD.webp') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Pattern Software Design</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Pattern Software Design adalah solusi yang sudah teruji dan dapat digunakan kembali untuk
                            mengatasi masalah umum....
                        </p>
                        <a href="{{ route('EduContent.PSDView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 2 -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 ">
                    <img src="{{ asset('images/hci.jpg') }}" class="img-fluid rounded-4"
                        alt="Human and Computer Interaction">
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
    </div>
@endsection
