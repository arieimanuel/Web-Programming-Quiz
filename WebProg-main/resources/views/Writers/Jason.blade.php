@extends('Layout.master')

@section('title', 'Jason - EduFun')

@section('konten')
    <div class="col-md-4 col-sm-6 mx-5 mt-2">
        <div class="card border-0 d-flex flex-row align-items-center p-3">
            <img src="{{ asset('images/profile2.jpg') }}" alt="Writer Profile" class="rounded-circle me-3"
                style="width: 100px; height: 100px; object-fit: cover;">

            <div class="text-start">
                <h5 class="card-title mb-1">Jason Manuel Wijaya</h5>
                <p class="text-muted mb-0">Spesialis Software Engineering</p>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <!-- Article 1 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3 ">
                    <img src="{{ asset('images/PSD.webp') }}" class="img-fluid rounded-4"
                        alt="Human and Computer Interaction">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Pattern Software Design</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Pattern Software Design adalah solusi yang sudah teruji dan dapat digunakan kembali untuk
                            mengatasi masalah umum dalam perancangan perangkat lunak....
                        </p>
                        <a href="{{ route('EduContent.PSDView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 2 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/Agile.png') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Agile Software Development</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Agile Software Development adalah metode pengembangan perangkat lunak yang fleksibel dan
                            iteratif...
                        </p>
                        <a href="{{ route('EduContent.AgileView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Article 3 -->
        <div class="card mb-4 px-5 border-0 shadow-sm">
            <div class="row g-0 align-items-center">
                <div class="col-md-3">
                    <img src="{{ asset('images/CodeRe.jpeg') }}" class="img-fluid rounded-4" alt="Machine Learning">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Code Reengineering</h5>
                        <p class="card-text">
                            <small class="text-muted">14 May 2024 | by Jason</small>
                        </p>
                        <p class="card-text">
                            Code Reengineering adalah proses memperbaiki, memperbarui, atau menyusun ulang kode yang sudah
                            ada untuk meningkatkan kualitas, pemeliharaan...
                        </p>
                        <a href="{{ route('EduContent.CodeReView') }}" class="btn btn-dark btn-sm rounded-pill px-3">Read
                            more...</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
