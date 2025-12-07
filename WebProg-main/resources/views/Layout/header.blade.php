<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <div class="container my-1">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="EduFun Logo" style="height: 50px; width: auto;"
                class="d-inline-block align-text-top">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto">

                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active disabled text-secondary opacity-50' : '' }}"
                        aria-current="page" href="{{ Request::is('/') ? '#' : url('/') }}">
                        Home
                    </a>
                </li>

                <!-- Category -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Request::is('category/*') ? 'active' : '' }}" href="#"
                        id="categoryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Category
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="categoryDropdown">
                        <li>
                            <a class="dropdown-item {{ Request::is('category/IM') ? 'active' : '' }}"
                                href="{{ route('Category.IM') }}">
                                Interactive Multimedia
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ Request::is('category/SE') ? 'active' : '' }}"
                                href="{{ route('Category.SE') }}">
                                Software Engineering
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Writers -->
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('writers') ? 'active' : '' }}" href="{{ url('writers') }}">
                        Writers
                    </a>
                </li>

                <!-- About Us -->
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('about') ? 'active disabled text-secondary opacity-50' : '' }}"
                        aria-current="page" href="{{ Request::is('about') ? '#' : url('about') }}"> About Us
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
