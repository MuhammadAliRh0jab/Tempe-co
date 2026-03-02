@extends('layouts.app')

@section('content')
<section class="hero-section py-5 min-vh-100 d-flex align-items-center">
    <div class="container text-center">
        <div class="card premium-card border-0 shadow-lg rounded-5 p-5 max-w-600 mx-auto bg-white">
            <div class="mb-5 position-relative d-inline-block">
                <div class="bg-success rounded-circle shadow-success-focus p-5 d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px;">
                    <i class="fa-solid fa-cloud-check fs-1 text-white opacity-75"></i>
                </div>
                <div class="position-absolute bottom-0 start-50 translate-middle-x bg-white rounded-circle shadow p-3 border border-3 border-success-subtle">
                    <i class="fa-solid fa-check fs-4 text-success"></i>
                </div>
            </div>
            
            <h1 class="display-4 fw-bold mb-4 text-dark">Pesanan Berhasil!</h1>
            <p class="lead mb-5 text-muted opacity-80 px-lg-5">
                Terima kasih, <strong>{{ $order->name }}</strong>! Pesanan Anda <strong>#{{ $order->id }}</strong> telah berhasil dicatat oleh sistem kami.
            </p>
            
            <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 text-start mb-5 d-flex align-items-center gap-4 bg-light">
                <div class="bg-white rounded-circle p-3 shadow-sm border border-secondary-subtle">
                    <i class="fa-brands fa-whatsapp fs-1 text-success"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2 text-secondary">Langkah Terakhir</h5>
                    <p class="mb-0 text-muted opacity-80">Klik tombol di bawah untuk mengirim data pesanan ke WhatsApp kami agar segera diproses.</p>
                </div>
            </div>
            
            <div class="d-flex flex-column gap-3">
                <a href="{{ $whatsAppUrl }}" target="_blank" class="btn btn-premium btn-lg px-5 py-3 rounded-4 shadow shadow-primary-focus d-flex align-items-center justify-content-center gap-3">
                    <i class="fa-brands fa-whatsapp fs-4"></i> Kirim Pesanan ke WhatsApp
                </a>
                <a href="{{ route('welcome') }}" class="btn btn-link text-muted text-decoration-none fw-semibold pt-2 transition hover-primary">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <div class="mt-5 pt-3 opacity-50">
            <p class="text-muted small">&copy; {{ date('Y') }} Tempe.co. Semua hak dilindungi.</p>
        </div>
    </div>
</section>

<style>
    .max-w-600 {
        max-width: 700px;
    }
    .shadow-success-focus {
        box-shadow: 0 0 0 1rem rgba(40, 167, 69, 0.1);
    }
    .shadow-primary-focus {
        box-shadow: 0 0 0 1rem rgba(0, 0, 0, 0.1);
    }
    .bg-light {
        background-color: rgba(0, 0, 0, 0.05) !important;
    }
</style>
@endsection
