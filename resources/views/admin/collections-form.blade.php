@extends('layouts.admin')
@section('title', (isset($collection) ? 'Edit' : 'Tambah') . ' Koleksi - Admin Musperin')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/add_collection.css') }}">
@endpush

@section('content')
<div class="crud-panel-wrapper">

    {{-- Header --}}
    <div class="content-header">
        <h1 class="header-koleksi">
            <span class="header-icon"><i class="fas fa-book"></i></span>
            <span class="header-text">{{ isset($collection) ? 'Edit Koleksi' : 'Kelola Koleksi' }}</span>
        </h1>
    </div>

    {{-- Switcher: Daftar (link) | Tambah/Edit (aktif) --}}
    <div class="switcher">
        <a href="{{ route('admin.collections.index') }}" class="switch-btn" style="text-decoration:none;">
            <i class="fas fa-list"></i> Daftar Koleksi
        </a>
        <a href="{{ route('admin.collections.create') }}" class="switch-btn active" style="text-decoration:none;">
            <i class="fas fa-{{ isset($collection) ? 'edit' : 'plus' }}"></i>
            {{ isset($collection) ? 'Edit Koleksi' : 'Tambah Koleksi' }}
        </a>
    </div>

    {{-- Error Display --}}
    @if($errors->any())
    <div class="crud-card" style="margin-bottom:15px; border-left:4px solid #f44336;">
        <div style="color:#f44336; font-weight:600; margin-bottom:10px;">
            <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:
        </div>
        <ul style="margin:0; padding-left:20px; color:#666;">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- PANEL: FORM KOLEKSI --}}
    <div id="formPanel" class="crud-card">
        <form class="crud-form" autocomplete="off" id="collectionForm"
              action="{{ isset($collection) ? route('admin.collections.update', $collection) : route('admin.collections.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($collection)) @method('PUT') @endif

            <div class="section-title"><i class="fas fa-book"></i> Data Koleksi</div>

            {{-- Baris 1: Nama + Kategori --}}
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Nama Koleksi</label>
                    <input type="text" id="title" name="name" placeholder="Masukkan nama koleksi"
                           value="{{ old('name', $collection->name ?? '') }}" required>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <div class="category-input-container">
                        <input type="text" id="category" name="category" list="categoryList"
                               placeholder="Pilih atau ketik kategori"
                               value="{{ old('category', $collection->category->name ?? '') }}" required>
                        <datalist id="categoryList">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">
                            @endforeach
                        </datalist>
                        <i class="fas fa-caret-down category-dropdown-icon"></i>
                    </div>
                </div>
            </div>

            {{-- Baris 2: Dimensi + Berat --}}
            <div class="form-row">
                <div class="form-group">
                    <label for="dimension">Dimensi (Panjang x Lebar x Tinggi)</label>
                    <input type="text" id="dimension" name="dimension" placeholder="Contoh: 80cm x 50cm x 60cm"
                           value="{{ old('dimension', $collection->dimension ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="weight">Berat (kg)</label>
                    <input type="number" id="weight" name="weight" placeholder="Masukkan berat koleksi" step="0.1"
                           value="{{ old('weight', $collection->weight ?? '') }}">
                </div>
            </div>

            {{-- Baris 3: Material + Kondisi --}}
            <div class="form-row">
                <div class="form-group">
                    <label for="material">Material Utama</label>
                    <input type="text" id="material" name="material" placeholder="Contoh: Besi Cor, Kayu Jati"
                           value="{{ old('material', $collection->material ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="condition">Kondisi</label>
                    @php $cond = old('condition', $collection->condition ?? 'Baik'); @endphp
                    <select id="condition" name="condition">
                        <option value="Baik"            {{ $cond == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Perlu Perawatan" {{ $cond == 'Perlu Perawatan' ? 'selected' : '' }}>Perlu Perawatan</option>
                        <option value="Rusak Ringan"    {{ $cond == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat"     {{ $cond == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label for="description">Deskripsi Koleksi</label>
                <textarea id="description" name="description"
                          placeholder="Deskripsikan koleksi secara lengkap..." required>{{ old('description', $collection->description ?? '') }}</textarea>
            </div>

            {{-- Sejarah Koleksi --}}
            <div class="form-group">
                <label for="history">Sejarah Koleksi</label>
                <textarea id="history" name="history"
                          placeholder="Masukkan sejarah atau asal-usul koleksi...">{{ old('history', $collection->history ?? '') }}</textarea>
            </div>

            {{-- Proses Konservasi --}}
            <div class="form-group">
                <label for="conservation">Proses Konservasi</label>
                <textarea id="conservation" name="conservation"
                          placeholder="Deskripsikan proses konservasi yang dilakukan...">{{ old('conservation', $collection->conservation ?? '') }}</textarea>
            </div>

            {{-- Upload Gambar --}}
            <div class="form-row">
                <div class="form-group image-upload-group">
                    <label>Gambar Koleksi</label>
                    <div class="image-upload-preview-wrapper">
                        <label class="image-upload" id="imageUpload"
                               style="display: {{ isset($collection) && $collection->image ? 'none' : 'block' }};">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Klik/drag gambar</p>
                            <p class="small">Format: JPG, PNG (max 1MB)</p>
                            <input type="file" id="imageInput" name="image" accept="image/*"
                                   style="display: none;">
                        </label>
                        <div class="image-preview" id="imagePreview"
                             style="display: {{ isset($collection) && $collection->image ? 'flex' : 'none' }}; position: relative;">
                            <img id="previewImage"
                                 src="{{ isset($collection) && $collection->image ? asset('storage/' . $collection->image) : '' }}"
                                 alt="Preview Gambar" style="cursor:pointer;">
                            <button type="button" class="remove-image-btn" id="removeImageBtn" title="Hapus gambar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @if(isset($collection))
                    <small style="color:#666; font-style:italic;">
                        Kosongkan jika tidak ingin mengubah gambar.
                    </small>
                    @endif
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="form-actions">
                <a href="{{ route('admin.collections.index') }}" class="btn btn-danger" style="text-decoration:none;">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary" id="saveBtn">
                    <i class="fas fa-save"></i>
                    {{ isset($collection) ? 'Perbarui Koleksi' : 'Simpan Koleksi' }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Image upload preview - bagian relevan dari add_collection.js statis
document.addEventListener('DOMContentLoaded', function() {
    const imageInput   = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const imageUpload  = document.getElementById('imageUpload');
    const removeBtn    = document.getElementById('removeImageBtn');
    const collectionForm = document.getElementById('collectionForm');
    let hasExistingImage = {{ isset($collection) && $collection->image ? 'true' : 'false' }};

    if (!imageInput) return;

    function showImageError(message) {
        let errEl = document.getElementById('collectionImageError');
        if (!errEl && imageUpload && imageUpload.parentNode) {
            errEl = document.createElement('div');
            errEl.id = 'collectionImageError';
            errEl.style.cssText = 'color:#d32f2f;font-size:0.9rem;font-weight:500;margin-top:8px;';
            imageUpload.parentNode.insertAdjacentElement('afterend', errEl);
        }
        if (errEl) errEl.textContent = message;
        if (imageUpload) imageUpload.style.borderColor = '#f44336';
    }

    function clearImageError() {
        const errEl = document.getElementById('collectionImageError');
        if (errEl) errEl.remove();
        if (imageUpload) imageUpload.style.borderColor = '';
    }

    imageInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];

            if (file.size > 1024 * 1024) {
                showImageError('Ukuran gambar maksimal 1MB.');
                this.value = '';
                return;
            }

            clearImageError();
            const reader = new FileReader();
            reader.onload = function(evt) {
                previewImage.src = evt.target.result;
                imagePreview.style.display = 'flex';
                imageUpload.style.display  = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    if (previewImage) {
        previewImage.addEventListener('click', function() {
            imageInput.click();
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            previewImage.removeAttribute('src');
            imagePreview.style.display = 'none';
            imageUpload.style.display  = 'block';
            imageInput.value = '';
            hasExistingImage = false;
        });
    }

    if (collectionForm) {
        collectionForm.addEventListener('submit', function(e) {
            const hasNewFile = imageInput.files && imageInput.files.length > 0;
            if (!hasExistingImage && !hasNewFile) {
                e.preventDefault();
                showImageError('Gambar koleksi wajib diunggah sebelum menyimpan.');
                if (imageUpload) {
                    imageUpload.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }

    if (imageUpload) {
        imageUpload.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.background = '#e0f7fa';
        });
        imageUpload.addEventListener('dragleave', function() {
            this.style.background = '#f1f8e9';
        });
        imageUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.background = '#f1f8e9';
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                imageInput.files = e.dataTransfer.files;
                imageInput.dispatchEvent(new Event('change'));
            }
        });
    }
});
</script>
@endpush