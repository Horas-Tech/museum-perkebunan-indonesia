@extends('layouts.admin')
@section('title', (isset($collection) ? 'Edit' : 'Tambah') . ' Koleksi — Admin Musperin')
@section('breadcrumb', isset($collection) ? 'Edit Koleksi' : 'Tambah Koleksi')

@section('content')
    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-book-open"></i></span>
            <div>
                <h1 class="adm-page-title">{{ isset($collection) ? 'Edit Koleksi' : 'Tambah Koleksi Baru' }}</h1>
                <p class="adm-page-subtitle">Lengkapi informasi detail artefak, sejarah, dan foto dokumentasi koleksi.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.collections.index') }}" class="adm-switch-btn">
                <i class="fas fa-list"></i> Daftar Koleksi
            </a>
            <a href="{{ route('admin.collections.create') }}" class="adm-switch-btn active">
                <i class="fas fa-{{ isset($collection) ? 'pen' : 'plus' }}"></i>
                {{ isset($collection) ? 'Edit Koleksi' : 'Tambah Koleksi' }}
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="adm-alert adm-alert-danger" role="alert">
            <i class="fas fa-circle-exclamation adm-alert-icon"></i>
            <div class="adm-alert-body">
                <div class="adm-alert-title">Terjadi kesalahan:</div>
                <ul class="adm-alert-list">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div id="formPanel" class="adm-card">
        <form class="crud-form" autocomplete="off" id="collectionForm"
              action="{{ isset($collection) ? route('admin.collections.update', $collection) : route('admin.collections.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($collection)) @method('PUT') @endif

            <h2 class="adm-form-section-title">
                <i class="fas fa-circle-info"></i> Informasi Dasar Koleksi
            </h2>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="title" class="adm-label">Nama Koleksi <span class="adm-required">*</span></label>
                    <input type="text" id="title" name="name" class="adm-input" placeholder="Masukkan nama koleksi"
                           value="{{ old('name', $collection->name ?? '') }}" required>
                </div>

                <div class="adm-field">
                    <label for="category" class="adm-label">Kategori <span class="adm-required">*</span></label>
                    <div class="category-input-container">
                        <input type="text" id="category" name="category" list="categoryList" class="adm-input"
                               placeholder="Pilih atau ketik kategori"
                               value="{{ old('category', $collection->category->name ?? '') }}" required>
                        <datalist id="categoryList">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>

                <div class="adm-field">
                    <label for="dimension" class="adm-label">Dimensi (P × L × T)</label>
                    <input type="text" id="dimension" name="dimension" class="adm-input" placeholder="Contoh: 80cm x 50cm x 60cm"
                           value="{{ old('dimension', $collection->dimension ?? '') }}">
                </div>

                <div class="adm-field">
                    <label for="weight" class="adm-label">Berat (kg)</label>
                    <input type="number" id="weight" name="weight" class="adm-input" placeholder="Masukkan berat koleksi" step="0.1"
                           value="{{ old('weight', $collection->weight ?? '') }}">
                </div>

                <div class="adm-field">
                    <label for="material" class="adm-label">Material Utama</label>
                    <input type="text" id="material" name="material" class="adm-input" placeholder="Contoh: Besi Cor, Kayu Jati"
                           value="{{ old('material', $collection->material ?? '') }}">
                </div>

                <div class="adm-field">
                    <label for="condition" class="adm-label">Kondisi</label>
                    @php $cond = old('condition', $collection->condition ?? 'Baik'); @endphp
                    <select id="condition" name="condition" class="adm-select">
                        <option value="Baik"            {{ $cond == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Perlu Perawatan" {{ $cond == 'Perlu Perawatan' ? 'selected' : '' }}>Perlu Perawatan</option>
                        <option value="Rusak Ringan"    {{ $cond == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat"     {{ $cond == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div class="adm-field adm-field-full">
                    <label for="description" class="adm-label">Deskripsi Koleksi <span class="adm-required">*</span></label>
                    <textarea id="description" name="description" class="adm-textarea"
                              placeholder="Deskripsikan koleksi secara lengkap..." required>{{ old('description', $collection->description ?? '') }}</textarea>
                </div>

                <div class="adm-field">
                    <label for="history" class="adm-label">Sejarah Koleksi</label>
                    <textarea id="history" name="history" class="adm-textarea"
                              placeholder="Masukkan sejarah atau asal-usul koleksi...">{{ old('history', $collection->history ?? '') }}</textarea>
                </div>

                <div class="adm-field">
                    <label for="conservation" class="adm-label">Proses Konservasi</label>
                    <textarea id="conservation" name="conservation" class="adm-textarea"
                              placeholder="Deskripsikan proses konservasi yang dilakukan...">{{ old('conservation', $collection->conservation ?? '') }}</textarea>
                </div>

                <div class="adm-field adm-field-full">
                    <label class="adm-label">
                        Gambar Koleksi
                        @if(!isset($collection))<span class="adm-required">*</span>@endif
                    </label>
                    <div class="image-upload-preview-wrapper flex items-start gap-[16px]">
                        <label class="image-upload w-full max-w-[380px] min-h-[176px] py-[24px] px-[20px] border-[2px] border-dashed border-adm-border-strong rounded-[var(--adm-radius-md)] bg-adm-surface-subtle flex flex-col items-center justify-center text-center gap-[8px] cursor-pointer [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] hover:border-adm-primary hover:bg-adm-primary-tint [&.is-dragover]:border-adm-primary [&.is-dragover]:bg-adm-primary-tint [&.has-error]:border-adm-danger-solid [&.has-error]:bg-adm-danger-bg" id="imageUpload"
                               style="display: {{ isset($collection) && $collection->image ? 'none' : 'flex' }};">
                            <span class="upload-badge w-[46px] h-[46px] rounded-[12px] bg-adm-primary-soft text-adm-primary inline-flex items-center justify-center text-[1.25rem]"><i class="fas fa-cloud-arrow-up"></i></span>
                            <span class="upload-main-text text-[0.9rem] font-semibold text-adm-text">Klik atau seret gambar ke sini</span>
                            <span class="upload-sub-text text-[0.78rem] text-adm-text-muted">Format JPG atau PNG, ukuran maksimal 1MB</span>
                            <input type="file" id="imageInput" name="image" accept="image/*" style="display: none;">
                        </label>

                        <div class="image-preview relative w-full max-w-[320px] h-[210px] rounded-[var(--adm-radius-md)] overflow-hidden border border-adm-border bg-adm-surface-subtle items-center justify-center" id="imagePreview"
                             style="display: {{ isset($collection) && $collection->image ? 'flex' : 'none' }};">
                            <img id="previewImage"
                                 class="w-full h-full object-cover cursor-pointer"
                                 src="{{ isset($collection) && $collection->image ? asset('storage/' . $collection->image) : '' }}"
                                 alt="Preview Gambar">
                            <button type="button" class="remove-image-btn absolute top-[10px] right-[10px] w-[32px] h-[32px] rounded-[50%] [border:none] bg-[rgba(185,28,28,0.9)] text-white inline-flex items-center justify-center cursor-pointer [box-shadow:0_2px_8px_rgba(0,0,0,0.2)] [transition:transform_0.18s_ease,background_0.18s_ease] hover:bg-adm-danger hover:[transform:scale(1.06)]" id="removeImageBtn" title="Hapus gambar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @if(isset($collection))
                        <span class="adm-hint">Klik foto untuk mengganti, atau biarkan kosong jika tidak ingin mengubah gambar.</span>
                    @endif
                </div>
            </div>

            <div class="adm-form-footer">
                <a href="{{ route('admin.collections.index') }}" class="adm-btn adm-btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="adm-btn adm-btn-primary" id="saveBtn">
                    <i class="fas fa-save"></i>
                    {{ isset($collection) ? 'Perbarui Koleksi' : 'Simpan Koleksi' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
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
            errEl.className = 'upload-error-text';
            imageUpload.parentNode.insertAdjacentElement('afterend', errEl);
        }
        if (errEl) errEl.textContent = message;
        if (imageUpload) imageUpload.classList.add('has-error');
    }

    function clearImageError() {
        const errEl = document.getElementById('collectionImageError');
        if (errEl) errEl.remove();
        if (imageUpload) imageUpload.classList.remove('has-error');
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
            imageUpload.style.display  = 'flex';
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
            this.classList.add('is-dragover');
        });
        imageUpload.addEventListener('dragleave', function() {
            this.classList.remove('is-dragover');
        });
        imageUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('is-dragover');
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                imageInput.files = e.dataTransfer.files;
                imageInput.dispatchEvent(new Event('change'));
            }
        });
    }
});
</script>
@endpush
