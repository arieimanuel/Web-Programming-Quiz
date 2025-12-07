@extends('Layout.master')

@section('title', 'Agile - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Agile Software Development
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/Agile.png') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Jason</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Agile Software Development adalah pendekatan pengembangan perangkat lunak yang berfokus pada fleksibilitas,
            kolaborasi tim, dan kemampuan untuk beradaptasi terhadap perubahan kebutuhan pengguna atau proyek. Metode ini
            menekankan proses iteratif dan inkremental, di mana pengembangan dilakukan dalam siklus singkat yang disebut
            sprint. Setiap sprint menghasilkan versi produk yang dapat diuji dan dievaluasi secara langsung, sehingga tim
            dapat segera menyesuaikan arah berdasarkan umpan balik pengguna. Dengan demikian, Agile membantu memastikan
            bahwa produk akhir benar-benar sesuai dengan kebutuhan dan memberikan nilai terbaik bagi pengguna.
            <br><br>
            Prinsip utama dalam Agile mencakup kolaborasi erat antara pengembang dan klien, komunikasi yang terbuka, serta
            fokus pada hasil yang berfungsi daripada dokumentasi berlebihan. Agile juga mendorong tim untuk bekerja secara
            mandiri, melakukan perbaikan terus-menerus, dan menghadapi perubahan dengan cepat tanpa mengganggu proses kerja.
            Beberapa framework populer yang menggunakan pendekatan Agile antara lain Scrum, Kanban, dan Extreme Programming
            (XP). Dengan menerapkan Agile, organisasi dapat mengembangkan perangkat lunak dengan lebih cepat, efisien, serta
            responsif terhadap perubahan pasar dan kebutuhan pengguna.

        </p>
    </div>


@endsection
