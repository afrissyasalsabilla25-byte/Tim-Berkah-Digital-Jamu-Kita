@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - Admin Jamu Kita')
@section('topbar-title', 'Daftar & Manajemen Pesanan')

@section('content')
<div class="container-fluid px-0" style="max-width: 1120px;">
    @if (session('status'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Header Card Manajemen Pesanan --}}
    <div class="jk-admin-hero-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
            <div>
                <div class="small fw-bold text-uppercase mb-1 d-flex align-items-center gap-2" style="color: var(--jk-primary); font-size: 0.72rem; letter-spacing: 0.08em;">
                    <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background-color: var(--jk-primary);"></span>
                    Alur Pemesanan Pelanggan
                </div>
                <h1 class="font-serif fw-bold fs-3 mb-1" style="color: var(--jk-text);">
                    Manajemen Pesanan Jamu
                </h1>
                <p class="small mb-0" style="color: var(--jk-text-muted);">
                    Pantau pesanan yang masuk dari pelanggan, lihat detail item, dan perbarui status pesanan secara langsung.
                </p>
            </div>
        </div>

        {{-- 4 Stat Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: var(--jk-primary-soft); color: var(--jk-primary);">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Total Pesanan
                            </div>
                            <div class="jk-stat-value" style="color: var(--jk-text);">{{ $totalOrders }} Pesanan</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: #fef3e6; color: #b06000;">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Menunggu
                            </div>
                            <div class="jk-stat-value" style="color: #b06000;">{{ $pendingOrders }} Baru</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: #e8f0fe; color: #1a73e8;">
                            <i class="bi bi-cup-hot"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Dikonfirmasi / Proses
                            </div>
                            <div class="jk-stat-value" style="color: #1a73e8;">{{ $processingOrders }} Aktif</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: #e6f4ea; color: #2e7d32;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Selesai
                            </div>
                            <div class="jk-stat-value" style="color: #2e7d32;">{{ $completedOrders }} Selesai</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Search & Filter Bar --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="input-group jk-input-group" style="max-width: 280px;">
                <span class="input-group-text py-2">
                    <i class="bi bi-search small"></i>
                </span>
                <input
                    type="text"
                    id="orderSearchInput"
                    class="form-control py-2 small"
                    placeholder="Cari kode, nama, atau no. HP..."
                >
            </div>

            <div class="jk-filter-group">
                <button type="button" class="jk-filter-pill active" data-status="all">Semua</button>
                @foreach (\App\Models\Order::STATUSES as $statusKey => $statusMeta)
                    <button type="button" class="jk-filter-pill" data-status="{{ $statusKey }}">
                        {{ $statusMeta['label'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Subheader --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 px-1">
        <div class="small fw-bold text-uppercase" style="color: var(--jk-text-muted); font-size: 0.72rem; letter-spacing: 0.06em;">
            Menampilkan {{ $orders->count() }} Pesanan Masuk
        </div>
        <div class="small" style="color: var(--jk-text-subtle); font-size: 0.78rem;">
            Klik badge status untuk mengubah status pesanan
        </div>
    </div>

    {{-- Tabel Pesanan --}}
    <div class="jk-admin-table-card">
        <div class="table-responsive">
            <table class="table jk-admin-table mb-0">
                <thead>
                    <tr>
                        <th>Kode &amp; Waktu</th>
                        <th>Pelanggan</th>
                        <th>Item Pesanan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $currentStatus = \App\Models\Order::STATUSES[$order->status] ?? [
                                'label' => ucfirst($order->status),
                                'bg' => '#efe9e2',
                                'color' => '#6e5a4f',
                            ];

                            $itemsPayload = $order->items->map(static fn ($item): array => [
                                'name' => $item->product?->name ?? 'Produk Dihapus',
                                'quantity' => $item->quantity,
                                'price' => $item->price,
                                'subtotal' => $item->price * $item->quantity,
                            ])->values()->all();
                        @endphp
                        <tr
                            class="admin-order-row"
                            data-search="{{ strtolower($order->order_code.' '.$order->customer_name.' '.$order->phone) }}"
                            data-status="{{ $order->status }}"
                        >
                            <td>
                                <div class="font-serif fw-bold" style="color: var(--jk-text);">
                                    {{ $order->order_code }}
                                </div>
                                <div class="small" style="color: var(--jk-text-subtle); font-size: 0.75rem;">
                                    {{ $order->created_at?->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small" style="color: var(--jk-text);">
                                    {{ $order->customer_name }}
                                </div>
                                <div class="small" style="color: var(--jk-text-muted); font-size: 0.78rem;">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $order->phone }}
                                </div>
                            </td>
                            <td>
                                <div class="small" style="color: var(--jk-text);">
                                    @foreach ($order->items as $item)
                                        <div>
                                            <span class="fw-semibold">{{ $item->quantity }}x</span>
                                            {{ $item->product?->name ?? 'Produk' }}
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="font-serif fw-bold" style="color: var(--jk-primary);">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button
                                        type="button"
                                        class="btn btn-sm dropdown-toggle rounded-pill px-3 py-1 fw-semibold border-0"
                                        style="background-color: {{ $currentStatus['bg'] }}; color: {{ $currentStatus['color'] }}; font-size: 0.76rem;"
                                        data-bs-toggle="dropdown"
                                        data-bs-boundary="viewport"
                                        aria-expanded="false"
                                    >
                                        {{ $currentStatus['label'] }}
                                    </button>
                                    <ul class="dropdown-menu shadow-sm border-0 rounded-3 p-1" style="min-width: 170px;">
                                        @foreach (\App\Models\Order::STATUSES as $statusKey => $statusMeta)
                                            <li>
                                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="{{ $statusKey }}">
                                                    <button
                                                        type="submit"
                                                        class="dropdown-item rounded-2 small d-flex align-items-center justify-content-between py-2 {{ $order->status === $statusKey ? 'fw-bold' : '' }}"
                                                    >
                                                        <span>{{ $statusMeta['label'] }}</span>
                                                        @if ($order->status === $statusKey)
                                                            <i class="bi bi-check2 text-success"></i>
                                                        @endif
                                                    </button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn jk-btn-table-edit btn-order-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#orderDetailModal"
                                    data-code="{{ $order->order_code }}"
                                    data-date="{{ $order->created_at?->format('d M Y, H:i') }}"
                                    data-customer="{{ $order->customer_name }}"
                                    data-phone="{{ $order->phone }}"
                                    data-address="{{ $order->address }}"
                                    data-notes="{{ $order->notes ?? '-' }}"
                                    data-status-label="{{ $currentStatus['label'] }}"
                                    data-total="Rp {{ number_format($order->total, 0, ',', '.') }}"
                                    data-items='@json($itemsPayload)'
                                >
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted small">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada pesanan yang masuk dari pelanggan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Detail Pesanan --}}
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog jk-modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content jk-modal-content">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <button type="button" class="jk-modal-back-pill" data-bs-dismiss="modal" id="orderDetailModalLabel">
                    <i class="bi bi-arrow-left"></i>
                    <span>Detail Pesanan</span>
                </button>
                <span class="badge rounded-pill px-3 py-1" id="detailOrderStatus" style="background-color: #f6efe6; color: var(--jk-text);"></span>
            </div>

            <div class="jk-modal-panel mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-serif fw-bold fs-5" id="detailOrderCode" style="color: var(--jk-text);"></span>
                    <span class="small text-muted" id="detailOrderDate"></span>
                </div>
                <div class="small mb-1">
                    <strong>Pelanggan:</strong> <span id="detailCustomerName"></span>
                </div>
                <div class="small mb-1">
                    <strong>WhatsApp / HP:</strong> <span id="detailCustomerPhone"></span>
                </div>
                <div class="small mb-1">
                    <strong>Alamat:</strong> <span id="detailCustomerAddress"></span>
                </div>
                <div class="small mb-0">
                    <strong>Catatan:</strong> <span id="detailCustomerNotes"></span>
                </div>
            </div>

            <div class="jk-modal-panel mb-3">
                <div class="small fw-bold mb-2" style="color: var(--jk-text);">Daftar Racikan Dipesan</div>
                <div id="detailOrderItems" class="d-flex flex-column gap-2"></div>
                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="border-color: #e2d5c6 !important;">
                    <span class="fw-bold small">Total Pembayaran</span>
                    <span class="font-serif fw-bold fs-5" style="color: var(--jk-primary);" id="detailOrderTotal"></span>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="button" class="btn jk-btn-modal-cancel" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('orderSearchInput');
        const filterButtons = document.querySelectorAll('.jk-filter-pill');
        const orderRows = document.querySelectorAll('.admin-order-row');
        let activeStatus = 'all';

        function applyOrderFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();

            orderRows.forEach(function (row) {
                const searchData = row.getAttribute('data-search') || '';
                const statusData = row.getAttribute('data-status') || '';

                const matchesSearch = searchData.includes(query);
                const matchesStatus = activeStatus === 'all' || statusData === activeStatus;

                row.classList.toggle('d-none', !(matchesSearch && matchesStatus));
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyOrderFilters);
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                filterButtons.forEach(function (btn) {
                    btn.classList.remove('active');
                });
                button.classList.add('active');
                activeStatus = button.getAttribute('data-status') || 'all';
                applyOrderFilters();
            });
        });

        const detailModal = document.getElementById('orderDetailModal');
        if (detailModal) {
            detailModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }

                document.getElementById('detailOrderCode').textContent = trigger.getAttribute('data-code') || '';
                document.getElementById('detailOrderDate').textContent = trigger.getAttribute('data-date') || '';
                document.getElementById('detailCustomerName').textContent = trigger.getAttribute('data-customer') || '';
                document.getElementById('detailCustomerPhone').textContent = trigger.getAttribute('data-phone') || '';
                document.getElementById('detailCustomerAddress').textContent = trigger.getAttribute('data-address') || '';
                document.getElementById('detailCustomerNotes').textContent = trigger.getAttribute('data-notes') || '-';
                document.getElementById('detailOrderStatus').textContent = trigger.getAttribute('data-status-label') || '';
                document.getElementById('detailOrderTotal').textContent = trigger.getAttribute('data-total') || '';

                const itemsContainer = document.getElementById('detailOrderItems');
                itemsContainer.innerHTML = '';

                const items = JSON.parse(trigger.getAttribute('data-items') || '[]');
                items.forEach(function (item) {
                    const row = document.createElement('div');
                    row.className = 'd-flex justify-content-between align-items-center small bg-white rounded-3 px-3 py-2';

                    const left = document.createElement('span');
                    left.textContent = item.quantity + 'x ' + item.name;

                    const right = document.createElement('strong');
                    right.textContent = 'Rp ' + Number(item.subtotal).toLocaleString('id-ID');

                    row.appendChild(left);
                    row.appendChild(right);
                    itemsContainer.appendChild(row);
                });
            });
        }
    });
</script>
@endpush
