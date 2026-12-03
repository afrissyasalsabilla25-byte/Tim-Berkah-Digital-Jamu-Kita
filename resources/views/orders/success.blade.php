@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Jamu Kita')

@section('content')
    <section class="py-4 py-md-5">
        <div class="container" style="max-width: 780px;">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5 text-center">
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>

                    <h1 class="font-serif fw-bold mb-2" style="font-size: clamp(1.75rem, 3.5vw, 2.3rem);">
                        Pesanan Berhasil Dicatat!
                    </h1>
                    <p class="fs-5 text-muted mb-4">
                        Terima kasih, <strong>{{ $order->customer_name }}</strong>. Silakan tekan tombol hijau di bawah untuk konfirmasi via WhatsApp.
                    </p>

                    <div class="p-3 p-md-4 rounded-4 mb-4 d-inline-block w-100" style="background-color: #fff8e6; border: 2px dashed #d97706;">
                        <div class="fs-5 text-muted mb-1">Kode Pesanan Anda</div>
                        <div class="fs-2 fw-bold text-dark" style="letter-spacing: 1px;">
                            {{ $order->order_code }}
                        </div>
                    </div>

                    <div class="text-start border rounded-4 p-3 p-md-4 mb-4">
                        <h2 class="font-serif fw-bold fs-4 mb-3">Ringkasan Pesanan</h2>

                        <div class="fs-5 mb-3">
                            <div><strong>Nama:</strong> {{ $order->customer_name }}</div>
                            <div><strong>No. HP/WA:</strong> {{ $order->phone }}</div>
                            <div><strong>Alamat:</strong> {{ $order->address }}</div>
                            @if ($order->notes)
                                <div><strong>Catatan:</strong> {{ $order->notes }}</div>
                            @endif
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle fs-5 mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk Jamu</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product?->name ?? 'Produk Jamu' }}</td>
                                            <td class="text-center">{{ $item->quantity }} botol</td>
                                            <td class="text-end">
                                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-warning">
                                        <th colspan="2" class="fs-4">Total Pembayaran</th>
                                        <th class="text-end fs-4" style="color: #9e3d19;">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-success btn-lg py-3 fs-4 fw-bold rounded-4 shadow-sm"
                        >
                            <i class="bi bi-whatsapp me-2"></i>
                            Konfirmasi via WhatsApp
                        </a>

                        <a href="{{ route('orders.create') }}" class="btn btn-outline-secondary btn-lg py-3 fs-5 fw-semibold rounded-4">
                            Buat Pesanan Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
