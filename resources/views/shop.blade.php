@extends('layouts.app')

@section('content')
<!-- Shop Banner Section -->
<section class="hero-section py-5 mb-5 bg-white border-bottom shadow-sm">
    <div class="container py-lg-4 text-center">
        <h1 class="display-4 fw-bold mb-3 d-flex align-items-center justify-content-center text-dark">
            <i class="fa-solid fa-store me-3 fs-2 opacity-75"></i> Produk Unggulan Kami
        </h1>
        <p class="lead text-muted opacity-75">Cicipi renyahnya keripik tempe Barokah dalam berbagai varian ukuran.</p>
    </div>
</section>

<!-- Product List Section -->
<div class="container mb-5">
    <div class="row g-4">
        @foreach(DB::table('products')->get() as $kripik)
            <div class="col-md-6 col-lg-4">
                <div class="card premium-card h-100 shadow-sm transition border-0 overflow-hidden">
                    <div class="position-relative overflow-hidden group">
                        <img src="{{ url('/img/' . $kripik->image) }}" class="card-img-top transition group-hover-scale" alt="{{ $kripik->title }}" style="height: 300px; object-fit: cover;">
                        <!-- Badge for New or Featured items if needed -->
                        <div class="position-absolute top-0 end-0 m-3 d-flex flex-column gap-2">
                            <span class="badge bg-white text-secondary shadow-sm rounded-pill p-2 px-3 fw-bold">Paling Laris</span>
                        </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <h5 class="card-title fw-bold mb-2 fs-3 text-dark">{{ $kripik->title }}</h5>
                        <p class="card-text text-muted mb-4 px-2 opacity-75">{{ Str::limit($kripik->description, 60) }}</p>
                        
                        <div class="price-box mb-4">
                            <span class="fs-4 fw-bold text-dark">Rp. {{ number_format($kripik->price, 0, ',', '.') }}</span>
                        </div>
                        
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $kripik->id }}">
                            <button type="submit" class="btn btn-dark w-100 py-3 rounded-4 shadow d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-solid fa-cart-plus"></i> Tambahkan ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .group:hover .group-hover-scale {
        transform: scale(1.05);
    }
    .transition {
        transition: all 0.5s ease;
    }
    .premium-card {
        background: #fff;
        border-radius: 30px !important;
    }
</style>
@endsection