<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tempe.Co | Premium Tempe Chips</title>

    <!-- Meta Tags for SEO -->
    <meta name="description" content="Tempe.co - Keripik Tempe Barokah, Nikmat dan Sehat. Dibuat dengan bahan terbaik.">
    
    <!-- Fonts Performance Optimization -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Icons & FontAwesome -->
    <script src="https://kit.fontawesome.com/be564c12f5.js" crossorigin="anonymous"></script>

    <!-- Scripts & Styles -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <style>
        .nav-item .nav-link {
            font-weight: 500;
            color: #333;
            padding: 8px 16px;
            margin: 0 4px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .nav-item .nav-link:hover, .nav-item .nav-link.active {
            background-color: rgba(0, 0, 0, 0.05);
            color: #000;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #000000;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light shadow-sm sticky-top glass-nav">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}" width="40" height="40" class="me-2 rounded-circle" alt="Logo">
                    <span class="fw-bold tracking-tight" style="color: #000;">Tempe.co</span>
                </a>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto ms-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto align-items-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item ms-md-2">
                                    <a class="btn btn-premium px-4" href="{{ route('register') }}">{{ __('Sign Up') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item me-3 position-relative">
                                <a class="nav-link" href="{{ route('chart') }}">
                                    <i class="fa-solid fa-cart-shopping fs-5"></i>
                                </a>
                            </li>

                            @if(auth()->user()->is_admin == 1)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.home') }}"><i class="fa-solid fa-gauge-high"></i> Admin</a>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <div class="avatar-sm bg-primary-light p-1 rounded-circle me-1">
                                        <i class="fa-solid fa-circle-user fs-4 opacity-75"></i>
                                    </div>
                                    <span>{{ Auth::user()->name }}</span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                    <a class="dropdown-item py-2" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-2 opacity-50"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer class="py-5 bg-white border-top mt-5">
            <div class="container text-center">
                <div class="mb-4">
                    <img src="{{ asset('img/logo.png') }}" width="60" height="60" class="rounded-circle mb-3" alt="Logo">
                    <h5 class="fw-bold fs-3 text-dark">Barokah Tempe</h5>
                    <p class="text-muted opacity-75">Tradisi cita rasa terbaik sejak 2024.</p>
                </div>
                <div class="d-flex justify-content-center gap-4 mb-4">
                    <a href="#" class="text-muted hover-primary transition"><i class="fa-brands fa-instagram fs-4"></i></a>
                    <a href="#" class="text-muted hover-primary transition"><i class="fa-brands fa-whatsapp fs-4"></i></a>
                    <a href="#" class="text-muted hover-primary transition"><i class="fa-brands fa-facebook fs-4"></i></a>
                </div>
                <hr class="w-10 text-muted mx-auto opacity-25">
                <p class="mb-0 text-muted">&copy; {{ date('Y') }} Tempe.co. Semua hak dilindungi.</p>
            </div>
        </footer>
    </div>
</body>
</html>
