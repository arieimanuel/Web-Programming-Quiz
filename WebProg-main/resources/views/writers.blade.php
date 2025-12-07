@extends('Layout.master')

@section('title', 'Writers - EduFun')

@section('konten')
    <div class="container my-5">
        <h2 class="fw-semibold mb-4">Our Writers:</h2>

        <div class="container text-center">
            <div class="row justify-content-center g-4">

                {{-- Profile 1 --}}
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('Writers.Theo') }}" class="text-decoration-none text-dark">
                        <div class="card border-0">
                            <img src="{{ asset('images/profile1.jpg') }}" class="rounded-circle mx-auto d-block"
                                alt="Writer Profile" style="width: 150px; height: 150px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Theo Xavier Edgard Wijaya</h5>
                                <p class="text-muted mb-0">Spesialis Data Science</p>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Profile 2 --}}
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('Writers.Jason') }}" class="text-decoration-none text-dark">
                        <div class="card border-0">
                            <img src="{{ asset('images/profile2.jpg') }}" class="rounded-circle mx-auto d-block"
                                alt="Writer Profile" style="width: 150px; height: 150px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Jason Manuel Wijaya</h5>
                                <p class="text-muted mb-0">Spesialis Software Engineering</p>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Profile 3 --}}
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('Writers.Nixon') }}" class="text-decoration-none text-dark">
                        <div class="card border-0">
                            <img src="{{ asset('images/profile3.jpg') }}" class="rounded-circle mx-auto d-block"
                                alt="Writer Profile" style="width: 150px; height: 150px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Nixon Raine</h5>
                                <p class="text-muted mb-0">Spesialis Interactive Multimedia</p>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection
