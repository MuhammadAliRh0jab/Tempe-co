@extends('layouts.app')

@section('content')
<!-- Hero Section with Better Visuals -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 z-1">
                <span class="badge bg-secondary mb-3 rounded-pill p-2 px-3 fw-semibold">Authentic Indonesian Taste</span>
                <h1 class="display-3 fw-bold mb-4" style="color: #000; letter-spacing: -1px;">
                    Keripik Tempe <span class="text-dark">Barokah</span>
                </h1>
                <p class="lead mb-5 text-muted opacity-80 pe-lg-5">
                    Dibuat dengan kedelai pilihan dan resep warisan. Nikmati kegurihan keripik tempe yang sehat, renyah, dan penuh berkah di setiap gigitan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('shop') }}" class="btn btn-dark px-5 py-3 shadow-lg rounded-4">Belanja Sekarang <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
                    <a href="#feature" class="btn btn-outline-dark px-5 py-3 rounded-4 fw-semibold border-2 transition">Pelajari Lebih Lanjut</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="position-relative d-inline-block">
                    <img src="{{ asset('img/hero.png') }}" class="img-fluid rounded-circle shadow-lg hover-scale transition d-none d-lg-block" style="width: 500px; height: 500px; object-fit: cover;" alt="Tempe Hero Image">
                    <!-- Subtle Decorative Elements -->
                    <div class="position-absolute bottom-0 start-0 translate-middle-x bg-white p-4 rounded-4 shadow-lg border border-2 border-secondary-subtle">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-star text-warning"></i>
                            <span class="fw-bold">4.9/5 <span class="text-muted fw-normal">Rating</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modern Features Section -->
<section id="feature" class="py-5 bg-white overflow-hidden">
    <div class="container py-lg-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold fs-1 mb-4">Kenapa Belanja Di <span class="text-dark">Tempe.co?</span></h2>
            <div class="mx-auto bg-dark mb-5" style="width: 80px; height: 4px; border-radius: 2px;"></div>
        </div>
        
        <div class="row g-4 text-center">
            <div class="col-md-4 px-lg-4">
                <div class="feature-box p-5 rounded-5 bg-light transition hover-lift">
                    <div class="bg-white rounded-circle shadow-sm p-4 d-inline-block mb-4">
                        <img src="{{ asset('img/online.png') }}" class="img-fluid" width="60" alt="Online Shopping">
                    </div>
                    <h5 class="fw-bold mb-3 fs-3">Online Shopping</h5>
                    <p class="text-muted opacity-75">Beli kapanpun dan di manapun dengan sistem yang aman.</p>
                </div>
            </div>
            <div class="col-md-4 px-lg-4">
                <div class="feature-box p-5 rounded-5 bg-light transition hover-lift border border-dark shadow-sm">
                    <div class="bg-white rounded-circle shadow-sm p-4 d-inline-block mb-4">
                        <img src="{{ asset('img/money.jpeg') }}" class="img-fluid rounded-circle" width="60" alt="Simple Payment" style="filter: grayscale(100%);">
                    </div>
                    <h5 class="fw-bold mb-3 fs-3 text-secondary">Simple Payment</h5>
                    <p class="text-muted opacity-75">Penyelesaian pesanan melalui WhatsApp yang sangat mudah.</p>
                </div>
            </div>
            <div class="col-md-4 px-lg-4">
                <div class="feature-box p-5 rounded-5 bg-light transition hover-lift">
                    <div class="bg-white rounded-circle shadow-sm p-4 d-inline-block mb-4">
                        <img src="{{ asset('img/order.jpeg') }}" class="img-fluid rounded-circle" width="60" alt="Easy Order">
                    </div>
                    <h5 class="fw-bold mb-3 fs-3">Easy Order</h5>
                    <p class="text-muted opacity-75">Proses cepat tanpa ribet. Langsung sampai ke rumah Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5">
    <div class="container">
        <div class="bg-dark rounded-5 p-5 text-center text-white shadow-lg overflow-hidden position-relative">
            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: url('{{ asset('img/pattern.png') }}'); pointer-events: none;"></div>
            <div class="position-relative z-1">
                <h2 class="display-6 fw-bold mb-4 text-white">Butuh Stok untuk Camilan Kantor?</h2>
                <p class="lead mb-5 opacity-75">Dapatkan penawaran harga grosir khusus untuk pemesanan di atas 100 bungkus.</p>
                <a href="https://wa.me/6287758496840" class="btn btn-light btn-lg px-5 py-3 rounded-4 fw-bold text-dark shadow">Hubungi Kami via WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<style>
    .hover-lift:hover {
        transform: translateY(-8px);
        background-color: #fff !important;
        box-shadow: 0 1rem 3rem rgba(0,0,0,0.05) !important;
    }
    .hover-scale:hover {
        transform: scale(1.02);
    }
    .text-gradient {
        background: #000;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endsection