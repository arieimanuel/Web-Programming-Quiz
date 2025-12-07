@extends('Layout.master')

@section('title', 'HCI - EduFun')

@section('konten')
    <div class = 'container my-4'>
        <h1 class = 'fw-semibold'>
            Human Computer Interaction
        </h1>
    </div>

    <div class="container">
        <img src="{{ asset('images/hci.jpg') }}" class="img-fluid banner-img rounded-4" alt="Banner EduFun">
        <p class="card-text">
            <small class="text-muted">14 May 2024 | by Nixon</small>
        </p>
    </div>

    <div class="container my-3">
        <p style="text-align: justify;">
            Human Computer Interaction atau interaksi manusia dan komputer adalah bidang studi yang berfokus pada bagaimana
            manusia berinteraksi dengan sistem komputer, serta bagaimana merancang antarmuka yang memudahkan pengguna dalam
            menggunakan teknologi. Tujuan utama HCI adalah menciptakan pengalaman pengguna yang efisien, nyaman, dan
            intuitif, sehingga manusia dapat berkomunikasi dengan komputer tanpa kesulitan. HCI melibatkan berbagai disiplin
            ilmu seperti psikologi, desain, ilmu komputer, dan ergonomi untuk memahami perilaku pengguna serta menciptakan
            sistem yang responsif terhadap kebutuhan mereka.
            <br><br>
            Dalam praktiknya, HCI mencakup proses perancangan, evaluasi, dan implementasi antarmuka pengguna seperti
            tampilan aplikasi, situs web, maupun perangkat interaktif lainnya. Faktor-faktor penting yang diperhatikan
            antara lain kemudahan penggunaan (usability), aksesibilitas, tampilan visual, serta interaktivitas sistem.
            Dengan menerapkan prinsip HCI yang baik, pengembang dapat memastikan bahwa teknologi tidak hanya berfungsi
            secara teknis, tetapi juga memberikan pengalaman yang menyenangkan, efektif, dan inklusif bagi semua jenis
            pengguna.

        </p>
    </div>


@endsection
