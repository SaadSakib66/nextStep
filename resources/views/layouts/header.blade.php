{{-- resources/views/layouts/header.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-top">
    <div class="container">
        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center header-logo" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Next Step Solution">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="#services">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#testimonials">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
            </ul>

            <div class="ms-lg-4 mt-3 mt-lg-0">
                <a href="#contact" class="btn btn-top-cta">
                    Free Consultant
                </a>
            </div>
        </div>
    </div>
</nav>
