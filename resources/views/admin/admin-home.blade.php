@extends('admin.layouts.master')

@section('content')
<!-- MAIN -->
<main class="p-4" style="background: #ffffff;">
    <div class="head-title d-flex justify-content-between align-items-center mb-5 mt-2 bg-white p-4 rounded-4 shadow-sm border">
        <div class="left">
            <h1 class="fw-bold mb-1" style="color: #000;">Daftar Pesanan Terbaru</h1>
            <p class="text-muted small mb-0 px-1 opacity-75">Kelola pesanan masuk dari pelanggan Anda.</p>
        </div>
        <div class="right">
            <span class="badge bg-secondary rounded-pill p-3 px-4 shadow-sm fw-bold">Total: {{ DB::table('orders')->count() }}</span>
        </div>
    </div>

    <div class="table-data card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="order bg-white p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-uppercase small fw-bold text-muted opacity-75">
                            <th class="p-4 border-0">No</th>
                            <th class="p-4 border-0">Pelanggan</th>
                            <th class="p-4 border-0">Alamat & Kontak</th>
                            <th class="p-4 border-0">Detail Produk</th>
                            <th class="p-4 border-0 text-end">Total Harga</th>
                            <th class="p-4 border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 1; @endphp
                        @foreach(DB::table('orders')->latest()->get() as $order)
                            @php
                                $orderProducts = DB::table('order_products')
                                    ->join('products', 'order_products.product_id', '=', 'products.id')
                                    ->where('order_id', $order->id)
                                    ->get();
                            @endphp
                            <tr class="transition border-bottom border-light">
                                <td class="p-4 fw-bold text-muted opacity-75">#{{ $i++ }}</td>
                                <td class="p-4">
                                    <div class="fw-bold fs-5 text-primary mb-1">{{ $order->name }}</div>
                                    <span class="badge {{ $order->status == 'done' ? 'bg-success' : 'bg-warning' }} rounded-pill p-1 px-3 fw-bold shadow-sm">{{ strtoupper($order->status ?? 'pending') }}</span>
                                </td>
                                <td class="p-4">
                                    <div class="text-muted small mb-2 opacity-75"><i class="fa-solid fa-location-dot me-2"></i> {{ $order->alamat }}</div>
                                    <a href="https://wa.me/{{ $order->telp }}" class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-sm border-2 fw-bold"><i class="fa-brands fa-whatsapp me-1"></i> {{ $order->telp }}</a>
                                </td>
                                <td class="p-4">
                                    @foreach ($orderProducts as $op)
                                        <div class="d-flex align-items-center mb-1 bg-light rounded-pill px-3 py-1 shadow-sm border">
                                            <span class="fw-bold text-secondary me-2">{{ $op->quantity }}x</span>
                                            <span class="text-muted small">{{ $op->title }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="p-4 text-end">
                                    <div class="fw-bold fs-4 text-primary">Rp. {{ number_format($order->total_price, 0, ',', '.') }}</div>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        @if($order->status != 'done')
                                            <form action="{{ route('admin.order.done', $order->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm rounded-3 p-2 px-3 fw-bold shadow-sm transition hover-bg-success border-0"><i class="fa-solid fa-check-double"></i></button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.order.delete', $order->id) }}" class="btn btn-danger btn-sm rounded-3 p-2 px-3 fw-bold shadow-sm transition hover-bg-danger border-0" onclick="return confirm('Hapus pesanan ini?')"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(DB::table('orders')->count() == 0)
                <div class="text-center p-5 opacity-25">
                    <i class="fa-solid fa-inbox fs-1 mb-3"></i>
                    <p class="fs-4">Belum ada pesanan masuk.</p>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
