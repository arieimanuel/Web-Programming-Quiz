@extends('Layout.master')

@section('title', 'Code Reengineering - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Code Reengineering
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/CodeRe.jpeg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Jason</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Code Reengineering adalah proses memperbaiki, menganalisis, dan memperbarui kode sumber dari perangkat lunak
            yang sudah ada dengan tujuan meningkatkan kualitas, struktur, dan kinerjanya tanpa mengubah fungsionalitas
            utamanya. Proses ini biasanya dilakukan ketika sistem lama masih berfungsi tetapi mulai sulit dipelihara, tidak
            efisien, atau sulit dikembangkan lebih lanjut. Melalui reengineering, pengembang dapat memperbaiki desain kode,
            menghapus duplikasi, meningkatkan keterbacaan, serta memastikan bahwa sistem lebih mudah untuk diadaptasi
            terhadap teknologi atau kebutuhan baru.
            <br><br>
            Tahapan dalam code reengineering umumnya meliputi analisis kode lama, refactoring (perombakan struktur kode
            tanpa mengubah perilaku program), serta dokumentasi ulang agar sistem lebih mudah dipahami. Tujuan akhirnya
            adalah menghasilkan perangkat lunak yang lebih stabil, terstruktur, dan siap untuk pengembangan masa depan. Code
            reengineering sering digunakan dalam proses modernisasi sistem legacy, yaitu sistem lama yang masih digunakan
            tetapi dibangun dengan teknologi usang. Dengan melakukan reengineering, organisasi dapat menghemat waktu dan
            biaya dibandingkan harus membangun sistem baru dari awal, sekaligus memperpanjang umur pakai perangkat lunak
            yang ada.

        </p>
    </div>


@endsection
