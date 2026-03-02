@extends('layouts.app')

@section('content')
<!-- Cart Header -->
<section class="hero-section py-4 mb-4 bg-white border-bottom shadow-sm">
    <div class="container py-lg-3 text-center">
        <h1 class="display-5 fw-bold mb-2 text-dark">
            <i class="fa-solid fa-bag-shopping me-2 fs-3 opacity-75"></i> Keranjang Anda
        </h1>
        <p class="lead text-muted opacity-75">Selesaikan pesanan Anda dan nikmati gurihnya Tempe Barokah.</p>
    </div>
</section>

<!-- Cart Content Section -->
<div class="container mb-5">
    @if (count($cartItems) == 0)
        <div class="card premium-card p-5 text-center shadow-sm border-0 rounded-5">
            <div class="mb-4">
                <i class="fa-solid fa-cart-arrow-down fs-1 text-muted opacity-25"></i>
            </div>
            <h2 class="fw-bold mb-3 fs-2">Keranjang Anda Masih Kosong</h2>
            <p class="mb-5 text-muted opacity-75">Sepertinya Anda belum memilih camilan sehat favorit Anda.</p>
            <div class="d-flex justify-content-center">
                <a href="{{ route('shop') }}" class="btn btn-dark px-5 py-3 rounded-4 shadow-lg">Belanja Sekarang <i class="fa-solid fa-store ms-2"></i></a>
            </div>
        </div>
    @else
        <div class="row g-5">
            <!-- Cart Items Table/Grid -->
            <div class="col-lg-8">
                <div class="card premium-card border-0 shadow-sm rounded-5 p-4 overflow-hidden bg-white mb-4">
                    <h5 class="fw-bold mb-4 fs-4 text-dark d-flex align-items-center"><i class="fa-solid fa-list-check me-2 fs-5 opacity-75"></i> Daftar Item</h5>
                    
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="bg-light rounded-4">
                                <tr>
                                    <th class="border-0 p-3 rounded-start-4">Produk</th>
                                    <th class="border-0 p-3 text-center">Jumlah</th>
                                    <th class="border-0 p-3 text-end">Harga</th>
                                    <th class="border-0 p-3 text-center rounded-end-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalPrice = 0; @endphp
                                @foreach ($cartItems as $item)
                                    @php $totalPrice += $item->product->price * $item->quantity; @endphp
                                    <tr class="transition hover-bg-light">
                                        <td class="p-3">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ url('/img/' . $item->product->image) }}" class="rounded-circle shadow-sm me-3" width="50" height="50" style="object-fit: cover;">
                                                <div class="fw-semibold fs-5">{{ $item->product->title }}</div>
                                            </div>
                                        </td>
                                        <td class="p-3 text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                <form action="{{ route('updateQty', $item->id) }}" method="post" class="d-flex align-items-center bg-light rounded-pill px-2 py-1 shadow-sm border">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none px-2 fw-bold fs-4 text-muted border-0 opacity-50" onclick="updateQty(this, -1)">-</button>
                                                    <input type="text" name="quantity" value="{{ $item->quantity }}" class="form-control form-control-sm text-center bg-transparent border-0 fw-bold fs-5 px-1 shadow-none" style="width: 45px;" readonly>
                                                    <button type="button" class="btn btn-sm btn-link text-decoration-none px-2 fw-bold fs-4 text-muted border-0 opacity-50" onclick="updateQty(this, 1)">+</button>
                                                    <button type="submit" class="btn btn-sm btn-link text-decoration-none px-2 fw-bold text-success border-0 d-none update-btn"><i class="fa-solid fa-check"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="p-3 text-end fw-bold text-dark fs-5">Rp. {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                                        <td class="p-3 text-center">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-2 shadow-sm transition hover-bg-danger text-danger border-danger"><i class="fa-solid fa-trash-can"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4 pt-4 border-top d-flex justify-content-between align-items-center">
                        <div class="fw-semibold text-muted fs-5">Total Pembayaran</div>
                        <div class="fw-bold fs-2 text-dark">Rp. {{ number_format($totalPrice, 0, ',', '.') }}</div>
                    </div>
                </div>
                
                <a href="{{ route('shop') }}" class="btn btn-link text-muted text-decoration-none fw-semibold transition hover-primary"><i class="fa-solid fa-arrow-left me-2"></i> Belanja Lagi</a>
            </div>

            <!-- Checkout Form Section -->
            <div class="col-lg-4">
                <div class="card premium-card border-0 shadow-lg rounded-5 p-4 overflow-hidden bg-white sticky-top" style="top: 100px;">
                    <div class="mb-4 text-center">
                        <div class="bg-primary-light d-inline-block rounded-circle p-4 mb-3 shadow-sm border">
                            <i class="fa-solid fa-truck-fast fs-1 text-primary"></i>
                        </div>
                        <h4 class="fw-bold fs-2 text-dark">Data Pengiriman</h4>
                        <p class="text-muted opacity-75">Lengkapi data untuk memproses pesanan Anda.</p>
                    </div>
                    
                    <form action="{{ route('checkout.submit') }}" method="POST">
                        @csrf
                        <div class="mb-4 position-relative">
                            <label class="form-label fw-semibold text-muted opacity-75 small text-uppercase">Nama Lengkap</label>
                            <div class="input-group rounded-4 border p-1 shadow-sm transition focus-within-primary">
                                <span class="input-group-text bg-transparent border-0 opacity-50"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="name" class="form-control border-0 bg-transparent fs-5 shadow-none" placeholder="Masukkan nama Anda" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted opacity-75 small text-uppercase">Nomor WhatsApp</label>
                            <div class="input-group rounded-4 border p-1 shadow-sm transition focus-within-primary">
                                <span class="input-group-text bg-transparent border-0 opacity-50"><i class="fa-solid fa-whatsapp"></i></span>
                                <input type="tel" name="telp" class="form-control border-0 bg-transparent fs-5 shadow-none" placeholder="Contoh: 08123456789" required>
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="form-label fw-semibold text-muted opacity-75 small text-uppercase">Alamat Lengkap</label>
                            <div class="input-group rounded-4 border p-1 shadow-sm transition focus-within-primary align-items-start">
                                <span class="input-group-text bg-transparent border-0 opacity-50 mt-2"><i class="fa-solid fa-location-dot"></i></span>
                                <textarea name="alamat" class="form-control border-0 bg-transparent fs-5 shadow-none py-2" rows="3" placeholder="Jl. Raya No. 123, Kota, Provinsi..." required></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100 py-3 rounded-4 shadow shadow-dark-focus d-flex align-items-center justify-content-center gap-2 mb-3">
                            <i class="fa-solid fa-circle-check"></i> Selesaikan Pesanan
                        </button>
                        
                        <div class="text-center">
                            <p class="text-muted small mb-0 opacity-50"><i class="fa-solid fa-lock me-1"></i> Data Anda akan dikirim ke WhatsApp kami secara aman.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function updateQty(btn, change) {
        const input = btn.parentNode.querySelector('input[name="quantity"]');
        const updateBtn = btn.parentNode.querySelector('.update-btn');
        let currentVal = parseInt(input.value);
        let newVal = currentVal + change;
        
        if (newVal >= 1) {
            input.value = newVal;
            updateBtn.classList.remove('d-none');
            btn.parentNode.classList.add('border-primary');
        }
    }
</script>

<style>
    .bg-primary-light { background-color: rgba(0, 0, 0, 0.05); }
    .focus-within-primary:focus-within { border-color: #000 !important; box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.1) !important; }
    .hover-bg-light:hover { background-color: #f8f9fa !important; }
    .transition { transition: all 0.3s ease; }
</style>
@endsection
