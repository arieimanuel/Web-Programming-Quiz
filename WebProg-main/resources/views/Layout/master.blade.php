<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    <title>@yield('title')</title>
    @include('Layout.bootstrap')

    <style>
        .banner-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .banner-img {
                height: 250px;
            }
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        footer {
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>

<body>
    {{-- Header --}}
    @include('Layout.header')

    {{-- Konten --}}
    <main>
        @yield('konten')
    </main>

    {{-- Footer --}}
    @include('Layout.footer')

    {{-- Bootstrap JS --}}
    @include('Layout.js')
</body>

</html>
