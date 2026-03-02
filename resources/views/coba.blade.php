<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="{{asset("css/globals.css")}}" />
    <link rel="stylesheet" href="{{asset("css/style5.css")}}" />
    <link rel="stylesheet" href="{{asset("css/form.css")}}" />
    <script src="https://kit.fontawesome.com/be564c12f5.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="cart">
    <div class="div">
        <section id="header">
            <a href=""><img src="{{asset("img/logo.png")}}" class="logo" width="100px" height="100px" alt=""></a>
            <div>
                <ul id="navbar">
                    <li><a href="{{route("welcome")}}" class="active">Home</a></li>
                    <div class="header-btn">
                    @guest
                        @if (Route::has('register'))
                            <a href="{{ route('login') }}" class="sign-up"><i class="fa-solid fa-user-plus"></i></a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="sign-in fa"><i class="fa-solid fa-right-to-bracket"></i></a>
                        @endif
                        @else
                            <li><a href="{{route("shop")}}">Shop</a></li>
                            <li><a href="{{route('chart')}}"><i class="fa-solid fa-bag-shopping"></i></a></li>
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
            </div>
                </ul>
            </div>
        </section>
        <img class="line" src="img/line-8.svg" />
        <div class="group">
            <div class="overlap-group">
                <div class="rectangle"></div>
                <div class="frame-9">
                    <p class="p">STAY UPTO DATE ABOUT OUR LATEST OFFERS</p>
                </div>
            </div>
        </div>
        <div class="text-wrapper-9">Your cart</div>
        <div class="frame-17">
            <div class="frame-18">
                @php
                    use App\Models\Product;
                    use App\Models\Order;
                    $totalPrice = 0;
                @endphp
                @if (count($cartItems) == 0)
                    <div class="w-full h-screen flex items-center justify-content-center">
                        <h1 class="text-4xl font-bold text-black text-center mx-auto">Keranjang Anda Kosong</h1>
                    </div>
                @else
                    @foreach ($cartItems as $item)
                        @php
                            $product = Product::find($item->product_id);
                            $totalPrice += $product->price * $item->quantity;
                        @endphp
                        <div class="frame-20">
                            <div class="frame-21">
                                <div class="text-wrapper-10">{{ $product->title }}</div>
                                <div class="text-wrapper-13">Rp. {{$product->price}}</div>
                                <div class="quantity-control">
                                <form action="{{Route('updateQty', $item->id)}}" method="post">
                                @csrf
                                    <!-- Tombol kurang -->
                                    <button class="quantity-btn" onclick="decrement(this)">-</button>
                                    <!-- Tampilkan jumlah saat ini -->
                                    <span class="quantity">{{ $item->quantity }}</span>
                                    <input value="{{ $item->quantity }}" name="quantity" type="hidden" class="quantity-input">
                                    <!-- Tombol tambah -->
                                    <button class="quantity-btn" onclick="increment(this)">+</button>
                                </form>
                                </div>
                                <img src="{{asset("img/line-5.svg")}}" alt="" class="garis">
                            </div>
                        </div>
                    @endforeach
                        <div class="total-price">
                            <span>Total Price:</span>
                            <span><div class="text-wrapper-20">Rp. {{$totalPrice}}</div></span>
                        </div>
                @endif
            </div>
        </div>
        <div class="frame-26">
            <div class="containerr">
                <div class="pesen">
                    <form action="{{ route('checkout.submit') }}" method="POST" class="w-full lg:flex lg:flex-col lg:gap-y-4"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="text-wrapper-15">Form Pesanan</div>
                        <label for="name">Nama:</label>
                        <input type="text" id="name" name="name" required>
                        <label for="phone">Nomor Telepon:</label>
                        <input type="tel" id="phone" name="telp" required>
                        <label for="address">Alamat:</label>
                        <input type="text" id="address" name="alamat" required>
                        <button type="submit" class="checkout-btn">Checkout</button>
                    </form>
                </div>
        </div>
    </div>
</div>
<script>
    function increment(btn) {
        var input = btn.parentNode.querySelector(".quantity-input");
        var quantity = parseInt(input.value);
        quantity++;
        input.value = quantity;
        btn.parentNode.querySelector(".quantity").innerText = quantity;
    }

    function decrement(btn) {
        var input = btn.parentNode.querySelector(".quantity-input");
        var quantity = parseInt(input.value);
        if (quantity > 1) {
            quantity--;
            input.value = quantity;
            btn.parentNode.querySelector(".quantity").innerText = quantity;
        }
    }

    
</script>
</body>
</html>
