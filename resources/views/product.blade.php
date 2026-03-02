<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="{{asset('css/styleee.css')}}">
    <script src="https://kit.fontawesome.com/be564c12f5.js" crossorigin="anonymous"></script>
</head>
<body>
<body>
    <section id="header">
        <a href=""><img src="{{asset('img/logo.png')}}" class="logo" width="100px" height="100px" alt=""></a>
        <div>
            <ul id="navbar">
                <li><a href="{{route('welcome')}}">Home</a></li>
                <div class="header-btn">
                    <ul>
                        @guest
                            @if (Route::has('register'))
                                <a href="{{ route('login') }}" class="sign-up"><i class="fa-solid fa-user-plus"></i></a>
                            @endif
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="sign-in fa"><i class="fa-solid fa-right-to-bracket"></i></a>
                            @endif
                            @else
                                <li><a href="{{route('shop')}}">Shop</a></li>
                                <li><a href="{{route('product')}}" class="active"><i class="fa-solid fa-bag-shopping"></i></a></li>
                                <li class="nv">
                                    <a id="user" class="user" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        <i class='bx bxs-user' ></i>
                                        {{ Auth::user()->name }}
                                    </a>
                                    <a class="log" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class='bx bxs-log-out-circle' ></i>
                                        {{ __('Keluar') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                        @endguest
                    </ul>
            </ul>
        </div>    
    </section>
    <section id="det" class="section-p1">
        <div class="singleimg">
            <img src="{{asset('img/produk2.jpeg')}}" width="100%" alt="">
        </div>
        <div class="singledet">
            <h1>Kripik Pisang</h1>
            <h2>IDR 20.000</h2>
            <input type="number" value="1">
            <button class="btn">Tambahkan ke keranjang</button>
            <h4>Detail Produk</h4>
            <span>Keripik pisang Barokah, solusi tepat buat kamu yang males makan berat tapi pengen bisa ngemil. Dibuat dari 100% pisang asli dan diproses menggunakan pemanggangan jadi bebas lemak tapi tinggi protein.</span>
        </div>
    </section>
    <script src="{{asset('js/script.js')}}"></script>
</body>
</html>
</body>
</html>