@extends('layouts.admin')

@section('title', 'Manajemen Produk Herbal - Admin Jamu Kita')

@section('content')
<div class="container-fluid px-0" style="max-width: 1120px;">
    {{-- Alert Notifikasi Simulasi UI --}}
    <div id="adminUiAlert" class="alert alert-success border-0 rounded-4 shadow-sm d-none mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <span id="adminUiAlertText">Perubahan produk berhasil disiapkan.</span>
    </div>

    {{-- Header Card Manajemen Produk Herbal (Sesuai Mockup) --}}
    <div class="jk-admin-hero-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
            <div>
                <div class="small fw-bold text-uppercase mb-1 d-flex align-items-center gap-2" style="color: var(--jk-primary); font-size: 0.72rem; letter-spacing: 0.08em;">
                    <span class="d-inline-block rounded-circle" style="width: 7px; height: 7px; background-color: var(--jk-primary);"></span>
                    Katalog Inventaris Herbal
                </div>
                <h1 class="font-serif fw-bold fs-3 mb-1" style="color: var(--jk-text);">
                    Manajemen Produk Herbal
                </h1>
                <p class="small mb-0" style="color: var(--jk-text-muted);">
                    Kelola katalog racikan, harga, status ketersediaan, dan pantauan stok harian Jamu Kita secara real-time.
                </p>
            </div>
            <button
                type="button"
                class="btn jk-btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 text-nowrap align-self-start"
                data-bs-toggle="modal"
                data-bs-target="#editProductModal"
                data-mode="create"
            >
                <i class="bi bi-plus-circle"></i>
                <span>Tambah Produk Baru</span>
            </button>
        </div>

        {{-- 3 Stat Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: var(--jk-primary-soft); color: var(--jk-primary);">
                            <i class="bi bi-clipboard2-data"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Total Produk
                            </div>
                            <div class="jk-stat-value" style="color: var(--jk-text);">18 Racikan</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 text-nowrap" style="background-color: #efe9e2; color: var(--jk-text-muted); font-size: 0.68rem;">
                        Katalog Aktif
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: #e6f4ea; color: #2e7d32;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Siap Jual
                            </div>
                            <div class="jk-stat-value" style="color: var(--jk-text);">15 Tersedia</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 text-nowrap" style="background-color: #e6f4ea; color: #2e7d32; font-size: 0.68rem;">
                        Stok Aman
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="jk-stat-card">
                    <div class="d-flex align-items-center gap-2">
                        <div class="jk-stat-icon" style="background-color: var(--jk-primary-soft); color: var(--jk-primary);">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div>
                            <div class="text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.06em; color: var(--jk-text-subtle);">
                                Perhatian Stok
                            </div>
                            <div class="jk-stat-value" style="color: var(--jk-primary);">3 Menipis</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 text-nowrap" style="background-color: var(--jk-primary-soft); color: var(--jk-primary); font-size: 0.68rem;">
                        Perlu Seduh
                    </span>
                </div>
            </div>
        </div>

        {{-- Search & Filter Bar --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="input-group jk-input-group" style="max-width: 240px;">
                <span class="input-group-text py-2">
                    <i class="bi bi-search small"></i>
                </span>
                <input
                    type="text"
                    id="adminSearchInput"
                    class="form-control py-2 small"
                    placeholder="Cari nama racikan..."
                >
            </div>

            <div class="jk-filter-group">
                <button type="button" class="jk-filter-pill active" data-category="all">Semua Kategori</button>
                <button type="button" class="jk-filter-pill" data-category="Imunitas">Imunitas</button>
                <button type="button" class="jk-filter-pill" data-category="Stamina & Pegal">Stamina &amp; Pegal</button>
                <button type="button" class="jk-filter-pill" data-category="Pencernaan">Pencernaan</button>
            </div>

            <div>
                <select id="adminStockFilter" class="form-select jk-status-select">
                    <option value="all">Semua Status Stok</option>
                    <option value="safe">Stok Aman</option>
                    <option value="low">Stok Menipis</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Subheader Daftar Tabel --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 px-1">
        <div class="small fw-bold text-uppercase" style="color: var(--jk-text-muted); font-size: 0.72rem; letter-spacing: 0.06em;">
            Menampilkan {{ count($products) }} dari 18 Koleksi Botol &amp; Seduhan
        </div>
        <div class="small" style="color: var(--jk-text-subtle); font-size: 0.78rem;">
            Terakhir diperbarui: Hari ini, 08:30 WIB
        </div>
    </div>

    {{-- Tabel Produk (Sesuai Mockup) --}}
    <div class="jk-admin-table-card">
        <div class="table-responsive">
            <table class="table jk-admin-table mb-0">
                <thead>
                    <tr>
                        <th>Produk Racikan</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="adminProductsTableBody">
                    @foreach ($products as $product)
                        <tr
                            class="admin-product-row"
                            data-name="{{ strtolower($product['name']) }}"
                            data-category="{{ $product['category'] }}"
                            data-stock-status="{{ $product['low_stock'] ? 'low' : 'safe' }}"
                        >
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="{{ $product['image'] }}"
                                        alt="{{ $product['name'] }}"
                                        class="jk-table-thumb"
                                    >
                                    <span class="font-serif fw-bold fs-6" style="color: var(--jk-text);">
                                        {{ $product['name'] }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($product['tags'] as $index => $tag)
                                        <span
                                            class="badge rounded-pill px-2 py-1 fw-semibold"
                                            style="font-size: 0.72rem; background-color: {{ $index === 0 ? '#fcebe4' : '#f4eee6' }}; color: {{ $index === 0 ? '#b93818' : '#735e52' }};"
                                        >
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold small" style="color: {{ $product['low_stock'] ? 'var(--jk-primary)' : 'var(--jk-text)' }};">
                                        {{ $product['stock'] }} {{ $product['unit'] }}
                                    </span>
                                    @if ($product['low_stock'])
                                        <span class="badge rounded-pill px-2 py-1" style="background-color: #fcebe4; color: var(--jk-primary); font-size: 0.68rem;">
                                            Menipis
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #e6f4ea; color: #2e7d32; font-size: 0.74rem;">
                                    <span class="d-inline-block rounded-circle me-1" style="width: 6px; height: 6px; background-color: #2e7d32;"></span>
                                    {{ $product['status'] }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button
                                    type="button"
                                    class="btn jk-btn-table-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editProductModal"
                                    data-mode="edit"
                                    data-name="{{ $product['name'] }}"
                                    data-category="{{ $product['category'] }}"
                                    data-price="{{ $product['price'] }}"
                                    data-stock="{{ $product['stock'] }}"
                                    data-image="{{ $product['image'] }}"
                                    data-description="{{ $product['description'] }}"
                                >
                                    <i class="bi bi-pencil me-1"></i>
                                    Ubah
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Pop-Up Ubah Produk (Ukuran Ringkas & Nyaman di Laptop) --}}
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog jk-modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content jk-modal-content">
            <form id="editProductForm">
                {{-- Header Pill --}}
                <div class="mb-3">
                    <button type="button" class="jk-modal-back-pill" data-bs-dismiss="modal" id="editProductModalLabel">
                        <i class="bi bi-arrow-left"></i>
                        <span id="modalTitlePill">Ubah Produk</span>
                    </button>
                </div>

                {{-- Panel Atas: Foto & Info Utama --}}
                <div class="jk-modal-panel mb-2">
                    <div class="row g-3 align-items-center">
                        <div class="col-sm-4 text-center">
                            <img
                                id="modalProductImage"
                                src="https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=400&q=80"
                                alt="Preview Produk"
                                class="jk-modal-thumb"
                            >
                        </div>

                        <div class="col-sm-8">
                            {{-- Nama Produk Racikan --}}
                            <div class="mb-2">
                                <label for="modalProductName" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                    Nama Produk Racikan
                                </label>
                                <input
                                    type="text"
                                    id="modalProductName"
                                    class="form-control jk-modal-input font-serif"
                                    placeholder="Masukkan nama racikan jamu"
                                    required
                                >
                            </div>

                            {{-- Kategori Racikan --}}
                            <div class="mb-2">
                                <label for="modalProductCategory" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                    Kategori Racikan
                                </label>
                                <select id="modalProductCategory" class="form-select jk-modal-select">
                                    <option value="Pencernaan">Pencernaan &amp; Detoks</option>
                                    <option value="Stamina & Pegal">Stamina &amp; Sendi</option>
                                    <option value="Imunitas">Perlindungan Imun</option>
                                </select>
                            </div>

                            {{-- Harga & Stok Tersedia (Botol) --}}
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <label for="modalProductPrice" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Harga (Rp)
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white border-end-0" style="border-color: #eadfd1; color: var(--jk-text-muted); border-radius: 10px 0 0 10px;">
                                            Rp
                                        </span>
                                        <input
                                            type="number"
                                            id="modalProductPrice"
                                            class="form-control jk-modal-input border-start-0"
                                            style="border-radius: 0 10px 10px 0;"
                                            min="0"
                                            step="500"
                                            value="28000"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <label for="modalProductStock" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Stok (Botol)
                                    </label>
                                    <div class="jk-stock-stepper w-100 justify-content-between">
                                        <button type="button" class="jk-stepper-btn jk-stepper-btn-minus" id="btnStockMinus" aria-label="Kurangi stok">
                                            &minus;
                                        </button>
                                        <input
                                            type="number"
                                            id="modalProductStock"
                                            class="jk-stepper-input"
                                            value="42"
                                            min="0"
                                        >
                                        <button type="button" class="jk-stepper-btn jk-stepper-btn-plus" id="btnStockPlus" aria-label="Tambah stok">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panel Bawah: Deskripsi Produk & Khasiat Racikan --}}
                <div class="jk-modal-panel mb-3">
                    <label for="modalProductDescription" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                        Deskripsi Produk &amp; Khasiat Racikan
                    </label>
                    <textarea
                        id="modalProductDescription"
                        class="form-control jk-modal-textarea"
                        rows="3"
                        placeholder="Tuliskan deskripsi produk dan khasiat racikan..."
                    ></textarea>
                </div>

                {{-- Footer Modal --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn jk-btn-modal-cancel" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn jk-btn-primary jk-btn-modal-save d-inline-flex align-items-center gap-1">
                        <i class="bi bi-check-lg"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('editProductModal');
        const modalTitlePill = document.getElementById('modalTitlePill');
        const nameInput = document.getElementById('modalProductName');
        const categorySelect = document.getElementById('modalProductCategory');
        const priceInput = document.getElementById('modalProductPrice');
        const stockInput = document.getElementById('modalProductStock');
        const descriptionInput = document.getElementById('modalProductDescription');
        const imagePreview = document.getElementById('modalProductImage');
        const btnMinus = document.getElementById('btnStockMinus');
        const btnPlus = document.getElementById('btnStockPlus');
        const editForm = document.getElementById('editProductForm');
        const adminUiAlert = document.getElementById('adminUiAlert');
        const adminUiAlertText = document.getElementById('adminUiAlertText');

        // Pencarian & Filter Tabel UI
        const searchInput = document.getElementById('adminSearchInput');
        const filterButtons = document.querySelectorAll('.jk-filter-pill');
        const stockFilter = document.getElementById('adminStockFilter');
        const productRows = document.querySelectorAll('.admin-product-row');

        let activeCategory = 'all';

        function applyFilters() {
            const query = (searchInput?.value || '').trim().toLowerCase();
            const stockStatus = stockFilter?.value || 'all';

            productRows.forEach(function (row) {
                const name = row.getAttribute('data-name') || '';
                const category = row.getAttribute('data-category') || '';
                const rowStock = row.getAttribute('data-stock-status') || '';

                const matchesSearch = name.includes(query);
                const matchesCategory = activeCategory === 'all' || category === activeCategory;
                const matchesStock = stockStatus === 'all' || rowStock === stockStatus;

                row.classList.toggle('d-none', !(matchesSearch && matchesCategory && matchesStock));
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        if (stockFilter) {
            stockFilter.addEventListener('change', applyFilters);
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                filterButtons.forEach(function (btn) {
                    btn.classList.remove('active');
                });
                button.classList.add('active');
                activeCategory = button.getAttribute('data-category') || 'all';
                applyFilters();
            });
        });

        // Isi Data Modal Ubah Produk
        if (modalElement) {
            modalElement.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }

                const mode = trigger.getAttribute('data-mode');
                if (mode === 'create') {
                    modalTitlePill.textContent = 'Tambah Produk';
                    nameInput.value = '';
                    categorySelect.value = 'Pencernaan';
                    priceInput.value = 25000;
                    stockInput.value = 10;
                    descriptionInput.value = '';
                    imagePreview.src = 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=400&q=80';
                } else {
                    modalTitlePill.textContent = 'Ubah Produk';
                    nameInput.value = trigger.getAttribute('data-name') || '';
                    categorySelect.value = trigger.getAttribute('data-category') || 'Pencernaan';
                    priceInput.value = trigger.getAttribute('data-price') || 0;
                    stockInput.value = trigger.getAttribute('data-stock') || 0;
                    descriptionInput.value = trigger.getAttribute('data-description') || '';
                    imagePreview.src = trigger.getAttribute('data-image') || imagePreview.src;
                }
            });
        }

        if (btnMinus && btnPlus && stockInput) {
            btnMinus.addEventListener('click', function () {
                const current = parseInt(stockInput.value || '0', 10);
                stockInput.value = Math.max(0, current - 1);
            });

            btnPlus.addEventListener('click', function () {
                const current = parseInt(stockInput.value || '0', 10);
                stockInput.value = current + 1;
            });
        }

        if (editForm) {
            editForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (modalInstance) {
                    modalInstance.hide();
                }

                if (adminUiAlert && adminUiAlertText) {
                    adminUiAlertText.textContent = 'Perubahan "' + nameInput.value + '" berhasil disiapkan di UI (integrasi database menyusul).';
                    adminUiAlert.classList.remove('d-none');
                }
            });
        }
    });
</script>
@endpush
