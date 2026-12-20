@extends('layouts.admin')

@section('title', 'Manajemen Produk Herbal - Admin Jamu Kita')

@section('content')
<div class="container-fluid px-0" style="max-width: 1120px;">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <span>{{ session('status') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm mb-3" role="alert">
            <div class="fw-bold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal menyimpan perubahan produk:
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Header Card Manajemen Produk Herbal --}}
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
                    Kelola katalog racikan, foto produk, harga, status ketersediaan, dan stok harian Jamu Kita langsung ke database.
                </p>
            </div>
            <button
                type="button"
                class="btn jk-btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 text-nowrap align-self-start"
                data-bs-toggle="modal"
                data-bs-target="#editProductModal"
                data-mode="create"
                data-store-url="{{ route('admin.products.store') }}"
                data-default-image="{{ asset('images/kunyit-asam.jpg') }}"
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
                            <div class="jk-stat-value" style="color: var(--jk-text);">{{ $totalProducts }} Racikan</div>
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
                            <div class="jk-stat-value" style="color: var(--jk-text);">{{ $availableProducts }} Tersedia</div>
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
                            <div class="jk-stat-value" style="color: var(--jk-primary);">{{ $lowStockProducts }} Menipis</div>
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
            Menampilkan {{ $totalProducts }} Koleksi Botol &amp; Seduhan
        </div>
        <div class="small" style="color: var(--jk-text-subtle); font-size: 0.78rem;">
            Terakhir diperbarui: {{ $lastUpdatedAt ? $lastUpdatedAt->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB' : 'Belum ada data' }}
        </div>
    </div>

    {{-- Tabel Produk --}}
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
                    @forelse ($products as $product)
                        @php
                            $displayTags = ($product->tags && count($product->tags) > 0)
                                ? $product->tags
                                : [$product->category];
                            $isLowStock = $product->isLowStock();
                        @endphp
                        <tr
                            class="admin-product-row"
                            data-name="{{ strtolower($product->name) }}"
                            data-category="{{ $product->category }}"
                            data-stock-status="{{ $isLowStock ? 'low' : 'safe' }}"
                        >
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img
                                        src="{{ $product->imageUrl() }}"
                                        alt="{{ $product->name }}"
                                        class="jk-table-thumb"
                                    >
                                    <div>
                                        <div class="font-serif fw-bold fs-6" style="color: var(--jk-text);">
                                            {{ $product->name }}
                                        </div>
                                        <div class="small" style="color: var(--jk-text-muted); font-size: 0.78rem;">
                                            Rp {{ number_format($product->price, 0, ',', '.') }} &bull; {{ $product->category }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($displayTags as $index => $tag)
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
                                <div class="d-flex align-items-center gap-2 flex-nowrap text-nowrap">
                                    <span class="fw-bold small" style="color: {{ $isLowStock ? 'var(--jk-primary)' : 'var(--jk-text)' }};">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                    @if ($isLowStock)
                                        <span class="badge rounded-pill px-2 py-1" style="background-color: #fcebe4; color: var(--jk-primary); font-size: 0.68rem;">
                                            Menipis
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-nowrap">
                                @if (! $product->is_available)
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #efe9e2; color: #735e52; font-size: 0.74rem;">
                                        <span class="d-inline-block rounded-circle me-1" style="width: 6px; height: 6px; background-color: #735e52;"></span>
                                        Nonaktif
                                    </span>
                                @elseif ($product->stock === 0)
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #fcebe4; color: #b93818; font-size: 0.74rem;">
                                        <span class="d-inline-block rounded-circle me-1" style="width: 6px; height: 6px; background-color: #b93818;"></span>
                                        Habis
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #e6f4ea; color: #2e7d32; font-size: 0.74rem;">
                                        <span class="d-inline-block rounded-circle me-1" style="width: 6px; height: 6px; background-color: #2e7d32;"></span>
                                        Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <button
                                    type="button"
                                    class="btn jk-btn-table-edit text-nowrap"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editProductModal"
                                    data-mode="edit"
                                    data-update-url="{{ route('admin.products.update', $product) }}"
                                    data-destroy-url="{{ route('admin.products.destroy', $product) }}"
                                    data-name="{{ $product->name }}"
                                    data-category="{{ $product->category }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock }}"
                                    data-unit="{{ $product->unit }}"
                                    data-is-available="{{ $product->is_available ? '1' : '0' }}"
                                    data-tags="{{ implode(', ', $product->tags ?? []) }}"
                                    data-image="{{ $product->imageUrl() }}"
                                    data-description="{{ $product->description ?? '' }}"
                                >
                                    <i class="bi bi-pencil me-1"></i>
                                    Ubah
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5" style="color: var(--jk-text-muted);">
                                Belum ada produk jamu di database. Klik <strong>Tambah Produk Baru</strong> untuk menambahkan racikan pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Form Tersembunyi untuk Hapus Produk --}}
<form id="deleteProductForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Pop-Up Tambah / Ubah Produk --}}
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog jk-modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content jk-modal-content">
            <form
                id="editProductForm"
                method="POST"
                action="{{ old('_form_action', route('admin.products.store')) }}"
                enctype="multipart/form-data"
                class="d-flex flex-column overflow-hidden"
                style="min-height: 0; max-height: 100%;"
            >
                @csrf
                <input type="hidden" name="_method" id="modalFormMethod" value="{{ old('_method', 'POST') }}">
                <input type="hidden" name="_modal_mode" id="modalModeInput" value="{{ old('_modal_mode', 'create') }}">
                <input type="hidden" name="_form_action" id="modalFormActionInput" value="{{ old('_form_action', route('admin.products.store')) }}">
                <input type="hidden" name="_destroy_url" id="modalDestroyUrlInput" value="{{ old('_destroy_url', '') }}">
                <input type="hidden" name="_preview_image" id="modalPreviewImageInput" value="{{ old('_preview_image', asset('images/kunyit-asam.jpg')) }}">

                {{-- Header Pill --}}
                <div class="mb-3 flex-shrink-0">
                    <button type="button" class="jk-modal-back-pill" data-bs-dismiss="modal" id="editProductModalLabel">
                        <i class="bi bi-arrow-left"></i>
                        <span id="modalTitlePill">{{ old('_modal_mode') === 'create' ? 'Tambah Produk' : 'Ubah Produk' }}</span>
                    </button>
                </div>

                <div class="modal-body p-0 pe-1" style="min-height: 0; overflow-y: auto;">

                {{-- Panel Atas: Foto & Info Utama --}}
                <div class="jk-modal-panel mb-2">
                    <div class="row g-3 align-items-start">
                        <div class="col-sm-4 text-center">
                            <img
                                id="modalProductImage"
                                src="{{ old('_preview_image', asset('images/kunyit-asam.jpg')) }}"
                                alt="Preview Produk"
                                class="jk-modal-thumb mb-2"
                            >
                            <div>
                                <label for="modalProductImageInput" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1" style="font-size: 0.74rem;">
                                    <i class="bi bi-camera me-1"></i>Ganti Foto
                                </label>
                                <input
                                    type="file"
                                    name="image"
                                    id="modalProductImageInput"
                                    class="d-none"
                                    accept="image/jpeg,image/png,image/webp"
                                >
                                <div id="modalImageFileName" class="text-muted mt-1 text-truncate" style="font-size: 0.68rem;">
                                    JPG/PNG/WEBP maks. 2 MB
                                </div>
                                @error('image')
                                    <div class="text-danger mt-1" style="font-size: 0.72rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-sm-8">
                            {{-- Nama Produk Racikan --}}
                            <div class="mb-2">
                                <label for="modalProductName" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                    Nama Produk Racikan
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    id="modalProductName"
                                    value="{{ old('name') }}"
                                    class="form-control jk-modal-input fw-semibold @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama racikan jamu"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback" style="font-size: 0.72rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kategori & Status Ketersediaan --}}
                            <div class="row g-2 mb-2">
                                <div class="col-sm-7">
                                    <label for="modalProductCategory" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Kategori Racikan
                                    </label>
                                    <select name="category" id="modalProductCategory" class="form-select jk-modal-select @error('category') is-invalid @enderror">
                                        <option value="Pencernaan" @selected(old('category', 'Pencernaan') === 'Pencernaan')>Pencernaan &amp; Detoks</option>
                                        <option value="Stamina & Pegal" @selected(old('category') === 'Stamina & Pegal')>Stamina &amp; Sendi</option>
                                        <option value="Imunitas" @selected(old('category') === 'Imunitas')>Perlindungan Imun</option>
                                    </select>
                                </div>

                                <div class="col-sm-5">
                                    <label for="modalProductAvailability" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Status
                                    </label>
                                    <select name="is_available" id="modalProductAvailability" class="form-select jk-modal-select">
                                        <option value="1" @selected(old('is_available', '1') === '1')>Aktif</option>
                                        <option value="0" @selected(old('is_available') === '0')>Nonaktif</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Harga, Stok & Satuan --}}
                            <div class="row g-2">
                                <div class="col-sm-5">
                                    <label for="modalProductPrice" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Harga (Rp)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0" style="border-color: #eadfd1; color: var(--jk-text-muted); border-radius: 10px 0 0 10px; font-size: 0.86rem;">
                                            Rp
                                        </span>
                                        <input
                                            type="number"
                                            name="price"
                                            id="modalProductPrice"
                                            class="form-control jk-modal-input border-start-0 @error('price') is-invalid @enderror"
                                            style="border-radius: 0 10px 10px 0;"
                                            min="0"
                                            step="500"
                                            value="{{ old('price', 28000) }}"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <label for="modalProductStock" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Stok
                                    </label>
                                    <div class="jk-stock-stepper w-100 justify-content-between">
                                        <button type="button" class="jk-stepper-btn jk-stepper-btn-minus" id="btnStockMinus" aria-label="Kurangi stok">
                                            &minus;
                                        </button>
                                        <input
                                            type="number"
                                            name="stock"
                                            id="modalProductStock"
                                            class="jk-stepper-input"
                                            value="{{ old('stock', 10) }}"
                                            min="0"
                                            required
                                        >
                                        <button type="button" class="jk-stepper-btn jk-stepper-btn-plus" id="btnStockPlus" aria-label="Tambah stok">
                                            +
                                        </button>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <label for="modalProductUnit" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                                        Satuan
                                    </label>
                                    <select name="unit" id="modalProductUnit" class="form-select jk-modal-select">
                                        <option value="btl" @selected(old('unit', 'btl') === 'btl')>btl</option>
                                        <option value="pack" @selected(old('unit') === 'pack')>pack</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panel Bawah: Tag Manfaat & Deskripsi Produk --}}
                <div class="jk-modal-panel mb-3">
                    <div class="mb-2">
                        <label for="modalProductTags" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                            Tag Manfaat (pisahkan dengan koma)
                        </label>
                        <input
                            type="text"
                            name="tags"
                            id="modalProductTags"
                            value="{{ old('tags') }}"
                            class="form-control jk-modal-input"
                            placeholder="Contoh: Detoksifikasi, Perut Nyaman"
                        >
                    </div>

                    <div>
                        <label for="modalProductDescription" class="form-label small fw-bold mb-1" style="color: var(--jk-text); font-size: 0.78rem;">
                            Deskripsi Produk &amp; Khasiat Racikan
                        </label>
                        <textarea
                            name="description"
                            id="modalProductDescription"
                            class="form-control jk-modal-textarea"
                            rows="3"
                            placeholder="Tuliskan deskripsi produk dan khasiat racikan..."
                        >{{ old('description') }}</textarea>
                    </div>
                </div>
                </div>

                {{-- Footer Modal --}}
                <div class="d-flex justify-content-between align-items-center gap-2 pt-2 flex-shrink-0">
                    <div>
                        <button
                            type="button"
                            id="btnDeleteProduct"
                            class="btn btn-sm btn-outline-danger rounded-pill px-3 py-2 d-none"
                        >
                            <i class="bi bi-trash me-1"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn jk-btn-modal-cancel" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn jk-btn-primary jk-btn-modal-save d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check-lg"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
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
        const editForm = document.getElementById('editProductForm');
        const deleteForm = document.getElementById('deleteProductForm');
        const modalFormMethod = document.getElementById('modalFormMethod');
        const modalModeInput = document.getElementById('modalModeInput');
        const modalFormActionInput = document.getElementById('modalFormActionInput');
        const modalDestroyUrlInput = document.getElementById('modalDestroyUrlInput');
        const modalPreviewImageInput = document.getElementById('modalPreviewImageInput');
        const modalTitlePill = document.getElementById('modalTitlePill');
        const nameInput = document.getElementById('modalProductName');
        const categorySelect = document.getElementById('modalProductCategory');
        const availabilitySelect = document.getElementById('modalProductAvailability');
        const priceInput = document.getElementById('modalProductPrice');
        const stockInput = document.getElementById('modalProductStock');
        const unitSelect = document.getElementById('modalProductUnit');
        const tagsInput = document.getElementById('modalProductTags');
        const descriptionInput = document.getElementById('modalProductDescription');
        const imagePreview = document.getElementById('modalProductImage');
        const imageInput = document.getElementById('modalProductImageInput');
        const imageFileName = document.getElementById('modalImageFileName');
        const btnMinus = document.getElementById('btnStockMinus');
        const btnPlus = document.getElementById('btnStockPlus');
        const btnDeleteProduct = document.getElementById('btnDeleteProduct');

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

        function syncDeleteButtonVisibility() {
            if (!btnDeleteProduct) {
                return;
            }
            const isEditMode = modalModeInput.value === 'edit' && modalDestroyUrlInput.value !== '';
            btnDeleteProduct.classList.toggle('d-none', !isEditMode);
        }

        // Isi Data Modal Tambah / Ubah Produk
        if (modalElement) {
            modalElement.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    syncDeleteButtonVisibility();
                    return;
                }

                if (imageInput) {
                    imageInput.value = '';
                }
                if (imageFileName) {
                    imageFileName.textContent = 'JPG/PNG/WEBP maks. 2 MB';
                }

                const mode = trigger.getAttribute('data-mode') || 'edit';
                modalModeInput.value = mode;

                if (mode === 'create') {
                    const storeUrl = trigger.getAttribute('data-store-url') || '';
                    const defaultImage = trigger.getAttribute('data-default-image') || imagePreview.src;

                    modalTitlePill.textContent = 'Tambah Produk';
                    editForm.action = storeUrl;
                    modalFormActionInput.value = storeUrl;
                    modalFormMethod.value = 'POST';
                    modalDestroyUrlInput.value = '';
                    modalPreviewImageInput.value = defaultImage;

                    nameInput.value = '';
                    categorySelect.value = 'Pencernaan';
                    availabilitySelect.value = '1';
                    priceInput.value = 25000;
                    stockInput.value = 10;
                    unitSelect.value = 'btl';
                    tagsInput.value = '';
                    descriptionInput.value = '';
                    imagePreview.src = defaultImage;
                } else {
                    const updateUrl = trigger.getAttribute('data-update-url') || '';
                    const destroyUrl = trigger.getAttribute('data-destroy-url') || '';
                    const currentImage = trigger.getAttribute('data-image') || imagePreview.src;

                    modalTitlePill.textContent = 'Ubah Produk';
                    editForm.action = updateUrl;
                    modalFormActionInput.value = updateUrl;
                    modalFormMethod.value = 'PUT';
                    modalDestroyUrlInput.value = destroyUrl;
                    modalPreviewImageInput.value = currentImage;

                    nameInput.value = trigger.getAttribute('data-name') || '';
                    categorySelect.value = trigger.getAttribute('data-category') || 'Pencernaan';
                    availabilitySelect.value = trigger.getAttribute('data-is-available') || '1';
                    priceInput.value = trigger.getAttribute('data-price') || 0;
                    stockInput.value = trigger.getAttribute('data-stock') || 0;
                    unitSelect.value = trigger.getAttribute('data-unit') || 'btl';
                    tagsInput.value = trigger.getAttribute('data-tags') || '';
                    descriptionInput.value = trigger.getAttribute('data-description') || '';
                    imagePreview.src = currentImage;
                }

                syncDeleteButtonVisibility();
            });
        }

        // Preview gambar langsung saat memilih file
        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function () {
                const file = imageInput.files && imageInput.files[0];
                if (!file) {
                    return;
                }

                if (imageFileName) {
                    imageFileName.textContent = file.name;
                }

                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    if (loadEvent.target && typeof loadEvent.target.result === 'string') {
                        imagePreview.src = loadEvent.target.result;
                    }
                };
                reader.readAsDataURL(file);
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

        if (btnDeleteProduct && deleteForm) {
            btnDeleteProduct.addEventListener('click', function () {
                const destroyUrl = modalDestroyUrlInput.value;
                if (!destroyUrl) {
                    return;
                }

                const productName = nameInput.value || 'produk ini';
                if (window.confirm('Yakin ingin menghapus "' + productName + '" dari database?')) {
                    deleteForm.action = destroyUrl;
                    deleteForm.submit();
                }
            });
        }

        @if ($errors->any())
            if (modalElement) {
                syncDeleteButtonVisibility();
                const errorModal = new bootstrap.Modal(modalElement);
                errorModal.show();
            }
        @endif
    });
</script>
@endpush
