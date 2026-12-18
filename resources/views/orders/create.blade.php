@extends('layouts.app')

@section('title', 'Pesan Jamu - Dapur Pak Dot (Jamu Kita)')

@section('content')
    <section class="py-4 py-md-5">
        <div class="container" style="max-width: 880px;">
            <div class="text-center mb-4">
                <span class="jk-badge-portal mb-2 fs-6">
                    <i class="bi bi-cup-hot-fill"></i>
                    Dapur Pak Dot • Jamu Kita
                </span>
                <h1 class="font-serif fw-bold mb-2" style="font-size: clamp(1.8rem, 3.5vw, 2.4rem);">
                    Form Pemesanan Jamu
                </h1>
                <p class="fs-5 text-muted mb-0">
                    Pilih jamu yang ingin dipesan, lalu isi nama dan alamat Anda. Tidak perlu login.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-2 fs-5 mb-4" role="alert">
                    <div class="fw-bold mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Mohon periksa kembali pesanan Anda:
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                @csrf

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="font-serif fw-bold fs-3 mb-3">
                            1. Pilih Jamu &amp; Jumlah Botol
                        </h2>
                        <p class="fs-5 text-muted mb-4">
                            Tekan tombol <strong>+</strong> untuk menambah jumlah botol, atau <strong>−</strong> untuk mengurangi.
                        </p>

                        @forelse ($products as $product)
                            @php
                                $defaultQty = (isset($selectedProductId) && $selectedProductId === $product->id) ? 1 : 0;
                                $oldQty = (int) old('quantities.' . $product->id, $defaultQty);
                            @endphp
                            <div class="border rounded-4 p-3 p-md-4 mb-3 bg-light-subtle jk-order-product-row" data-price="{{ $product->price }}">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-7">
                                        <h3 class="font-serif fw-bold fs-4 mb-1">{{ $product->name }}</h3>
                                        @if ($product->description)
                                            <p class="fs-6 text-muted mb-2">{{ $product->description }}</p>
                                        @endif
                                        <div class="fs-4 fw-bold" style="color: var(--jk-primary, #9e3d19);">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                            <span class="fs-6 fw-normal text-muted">/ {{ $product->unit }}</span>
                                        </div>
                                        <div class="fs-6 text-success fw-semibold mt-1">
                                            Stok tersedia: {{ $product->stock }} {{ $product->unit }}
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <label for="qty-{{ $product->id }}" class="form-label fs-5 fw-semibold d-block text-md-end mb-2">
                                            Jumlah Botol
                                        </label>
                                        <div class="input-group input-group-lg justify-content-md-end">
                                            <button
                                                type="button"
                                                class="btn btn-outline-secondary px-4 fs-4 fw-bold jk-qty-minus"
                                                aria-label="Kurangi {{ $product->name }}"
                                            >
                                                −
                                            </button>
                                            <input
                                                type="number"
                                                id="qty-{{ $product->id }}"
                                                name="quantities[{{ $product->id }}]"
                                                value="{{ $oldQty }}"
                                                min="0"
                                                max="{{ $product->stock }}"
                                                class="form-control text-center fs-4 fw-bold jk-qty-input"
                                                style="max-width: 90px;"
                                            >
                                            <button
                                                type="button"
                                                class="btn btn-outline-success px-4 fs-4 fw-bold jk-qty-plus"
                                                aria-label="Tambah {{ $product->name }}"
                                            >
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-warning fs-5 mb-0">
                                Maaf, saat ini belum ada produk jamu yang tersedia.
                            </div>
                        @endforelse

                        <div class="mt-4 p-4 rounded-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2" style="background-color: #fff8e6; border: 2px solid #f59e0b;">
                            <span class="fs-4 fw-bold text-dark">Perkiraan Total Harga:</span>
                            <span class="fs-2 fw-bold" style="color: #9e3d19;" id="orderTotalPreview">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="font-serif fw-bold fs-3 mb-4">
                            2. Data Penerima Pesanan
                        </h2>

                        <div class="mb-4">
                            <label for="customer_name" class="form-label fs-5 fw-bold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                class="form-control form-control-lg fs-5 py-3 @error('customer_name') is-invalid @enderror"
                                placeholder="Contoh: Ibu Siti Aminah"
                                required
                            >
                            @error('customer_name')
                                <div class="invalid-feedback fs-6">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="form-label fs-5 fw-bold">
                                Nomor HP / WhatsApp <span class="text-danger">*</span>
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control form-control-lg fs-5 py-3 @error('phone') is-invalid @enderror"
                                placeholder="Contoh: 081234567890"
                                required
                            >
                            @error('phone')
                                <div class="invalid-feedback fs-6">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fs-5 fw-bold">
                                Alamat Pengiriman Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                class="form-control form-control-lg fs-5 py-3 @error('address') is-invalid @enderror"
                                placeholder="Contoh: Jl. Merapi No. 12, RT 03/RW 02, Kel. Sumber"
                                required
                            >{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback fs-6">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label for="notes" class="form-label fs-5 fw-bold">
                                Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span>
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="2"
                                class="form-control form-control-lg fs-5 py-3 @error('notes') is-invalid @enderror"
                                placeholder="Contoh: Tidak terlalu manis, antar sore hari"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback fs-6">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn jk-btn-primary btn-lg py-3 fs-4 fw-bold rounded-4 shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Kirim Pesanan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rows = document.querySelectorAll('.jk-order-product-row');
        const totalPreview = document.getElementById('orderTotalPreview');

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function updateTotal() {
            let total = 0;
            rows.forEach((row) => {
                const price = parseInt(row.dataset.price || '0', 10);
                const input = row.querySelector('.jk-qty-input');
                const qty = Math.max(0, parseInt(input.value || '0', 10) || 0);
                total += price * qty;
            });
            totalPreview.textContent = formatRupiah(total);
        }

        rows.forEach((row) => {
            const input = row.querySelector('.jk-qty-input');
            const minusBtn = row.querySelector('.jk-qty-minus');
            const plusBtn = row.querySelector('.jk-qty-plus');

            minusBtn.addEventListener('click', () => {
                const current = parseInt(input.value || '0', 10) || 0;
                input.value = Math.max(0, current - 1);
                updateTotal();
            });

            plusBtn.addEventListener('click', () => {
                const current = parseInt(input.value || '0', 10) || 0;
                const maxStock = parseInt(input.getAttribute('max') || '99', 10) || 99;
                input.value = Math.min(maxStock, current + 1);
                updateTotal();
            });

            input.addEventListener('input', updateTotal);
        });

        updateTotal();
    });
</script>
@endpush
