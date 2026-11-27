@extends('layouts.admin')
@section('title', 'Manajemen Carousel — Admin Musperin')
@section('breadcrumb', 'Carousel Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_carousel.css') }}">
@endpush

@section('content')
    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-images"></i></span>
            <div>
                <h1 class="adm-page-title">Manajemen Carousel</h1>
                <p class="adm-page-subtitle">Kelola banner carousel Beranda. Maksimal 3 banner aktif.</p>
            </div>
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

    <div class="adm-card">
        {{-- Spec Info Banner --}}
        <div class="carousel-spec-bar">
            <div class="carousel-spec-icon"><i class="fas fa-circle-info"></i></div>
            <div class="carousel-spec-body">
                <div class="carousel-spec-main">
                    <span><strong>{{ $activeCount }} / 3 BANNER AKTIF</strong></span>
                    <span class="spec-dot" aria-hidden="true"></span>
                    <span><strong>RASIO 5:1</strong> <em class="spec-hint">(disarankan 2000×400 px)</em></span>
                    <span class="spec-dot" aria-hidden="true"></span>
                    <span><strong>MAKS SIZE 5MB</strong></span>
                </div>
                <div class="carousel-spec-formats">
                    <span>Format didukung:</span>
                    <span class="adm-badge adm-badge-green">JPG</span>
                    <span class="adm-badge adm-badge-green">PNG</span>
                    <span class="adm-badge adm-badge-green">WEBP</span>
                </div>
            </div>
        </div>

        <div class="carousel-upload-wrapper">
            <h2 class="adm-card-title" style="margin-bottom: 6px;">
                <i class="fas fa-photo-film"></i> Daftar Banner Carousel
            </h2>
            <p class="adm-hint" style="margin: 0 0 18px;">
                Unggah atau ganti banner yang tampil di bagian atas Beranda website.
            </p>

            <div id="carouselFlex" class="carousel-slots-grid">
                @php $slotIndex = 1; @endphp

                @foreach($carousels as $carousel)
                    <div class="carousel-slot filled" data-slot="{{ $slotIndex }}" data-id="{{ $carousel->id }}">
                        <div class="image-container">
                            <img src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel Image">
                            <span class="slot-badge">Slide {{ $slotIndex }}</span>
                        </div>
                        <div class="slot-footer">
                            <div class="file-name">
                                <span class="adm-badge {{ $carousel->is_active ? 'adm-badge-green' : 'adm-badge-neutral' }}">
                                    {{ $carousel->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="slot-btn-group">
                                <button type="button" class="adm-btn adm-btn-soft adm-btn-sm slot-btn slot-btn-change"
                                    title="Ganti Gambar" data-id="{{ $carousel->id }}">
                                    <i class="fas fa-arrows-rotate"></i> Ganti
                                </button>
                                <button type="button" class="adm-icon-btn adm-icon-btn-delete slot-btn slot-btn-delete"
                                    title="Hapus Gambar" data-id="{{ $carousel->id }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                                <form action="{{ route('admin.carousels.toggle', $carousel) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="adm-btn adm-btn-soft adm-btn-sm">
                                        {{ $carousel->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @php $slotIndex++; @endphp
                @endforeach

                <button type="button" class="carousel-slot empty" data-slot="{{ min(255, (int) $carousels->max('sort_order') + 1) }}" data-action="add">
                    <div class="placeholder">
                        <span class="upload-badge"><i class="fas fa-cloud-arrow-up"></i></span>
                        <span class="empty-title">Unggah Banner</span>
                        <span class="empty-sub">{{ $activeCount < 3 ? 'Klik untuk memilih banner rasio 5:1' : 'Banner baru akan disimpan sebagai nonaktif' }}</span>
                    </div>
                </button>
            </div>

            {{-- Shared Editor with 5:1 Live Preview --}}
            <div id="carouselEditor" class="carousel-editor" hidden>
                <div class="carousel-editor-header">
                    <label for="carouselInput" class="adm-label">Gambar Banner Carousel</label>
                    <span class="adm-badge adm-badge-gold">Pratinjau 5:1</span>
                </div>
                <input type="file" class="adm-input file-input" id="carouselInput" accept="image/jpeg,image/png,image/webp"
                    aria-describedby="carouselImageHelp">
                <p id="carouselImageHelp" class="carousel-image-help">Ukuran disarankan 2000×400 px (rasio 5:1). Gambar dengan rasio lain akan dipotong otomatis. Letakkan teks penting di tengah gambar.</p>
                <p class="preview-caption">Preview Banner (rasio 5:1):</p>
                <div class="carousel-hero-preview">
                    <img id="carouselPreviewImage" alt="Preview gambar banner carousel" hidden>
                </div>
                <div class="carousel-editor__actions">
                    <button id="cancelCarouselBtn" type="button" class="adm-btn adm-btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button id="saveCarouselBtn" type="button" class="adm-btn adm-btn-primary" disabled>
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </div>

            {{-- Hidden Forms --}}
            <form id="storeForm" action="{{ route('admin.carousels.store') }}" method="POST"
                enctype="multipart/form-data" style="display:none;">
                @csrf
                <input type="file" name="image" id="storeFileInput">
                <input type="hidden" name="sort_order" id="storeSortOrder" value="1">
            </form>

            @foreach($carousels as $carousel)
                <form id="updateForm-{{ $carousel->id }}" action="{{ route('admin.carousels.update', $carousel) }}"
                    method="POST" enctype="multipart/form-data" style="display:none;">
                    @csrf @method('PATCH')
                    <input type="file" name="image" id="updateFileInput-{{ $carousel->id }}">
                </form>

                <form id="deleteForm-{{ $carousel->id }}" action="{{ route('admin.carousels.destroy', $carousel) }}"
                    method="POST" style="display:none;">
                    @csrf @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>

    {{-- Custom Confirmation Modal --}}
    <div id="deleteConfirmModal" class="carousel-modal-backdrop" style="display:none;">
        <div class="carousel-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
            <div class="carousel-modal-icon">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h3 id="deleteModalTitle">Hapus Gambar Carousel?</h3>
            <p>Apakah Anda yakin ingin menghapus banner ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="carousel-modal-actions">
                <button id="cancelDeleteBtn" type="button" class="adm-btn adm-btn-secondary">Batal</button>
                <button id="confirmDeleteBtn" type="button" class="adm-btn adm-btn-danger">Ya, Hapus</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('carouselInput');
            const storeForm = document.getElementById('storeForm');
            const storeFileInput = document.getElementById('storeFileInput');
            const storeSortOrder = document.getElementById('storeSortOrder');
            const editor = document.getElementById('carouselEditor');
            const previewImage = document.getElementById('carouselPreviewImage');
            const saveBtn = document.getElementById('saveCarouselBtn');
            let previewUrl = null;
            let editorTrigger = null;

            function clearPreview() {
                previewImage.removeAttribute('src');
                previewImage.hidden = true;
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = null;
                saveBtn.disabled = true;
            }

            function openEditor(trigger, image = null) {
                editorTrigger = trigger;
                clearPreview();
                fileInput.value = '';
                if (image) {
                    previewImage.src = image;
                    previewImage.hidden = false;
                }
                editor.hidden = false;
                editor.scrollIntoView({ behavior: 'smooth', block: 'center' });
                fileInput.click();
            }

            document.getElementById('cancelCarouselBtn').addEventListener('click', function () {
                clearPreview();
                fileInput.value = '';
                editor.hidden = true;
                if (editorTrigger) editorTrigger.focus();
            });

            let currentAction = null;
            let currentId = null;
            let currentSlot = null;

            function validateFile(file) {
                const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Format gambar harus JPG, PNG, atau WEBP.');
                    return false;
                }
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 5MB.');
                    return false;
                }
                return true;
            }

            function setFileInput(input, file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
            }

            document.querySelectorAll('.carousel-slot.empty').forEach(slot => {
                slot.addEventListener('click', function () {
                    currentAction = 'add';
                    currentSlot = this.dataset.slot;
                    openEditor(this);
                });
            });

            document.querySelectorAll('.slot-btn-change').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    currentAction = 'replace';
                    currentId = this.dataset.id;
                    openEditor(this, this.closest('.carousel-slot').querySelector('img').src);
                });
            });

            let pendingDeleteId = null;
            const deleteModal = document.getElementById('deleteConfirmModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');

            function showDeleteModal(id) {
                pendingDeleteId = id;
                deleteModal.style.display = 'flex';
            }

            function hideDeleteModal() {
                deleteModal.style.display = 'none';
                pendingDeleteId = null;
            }

            document.querySelectorAll('.slot-btn-delete').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    showDeleteModal(this.dataset.id);
                });
            });

            confirmBtn.addEventListener('click', function () {
                if (pendingDeleteId) {
                    const form = document.getElementById('deleteForm-' + pendingDeleteId);
                    if (form) form.submit();
                }
                hideDeleteModal();
            });

            cancelBtn.addEventListener('click', hideDeleteModal);

            deleteModal.addEventListener('click', function (e) {
                if (e.target === deleteModal) hideDeleteModal();
            });

            fileInput.addEventListener('change', function (e) {
                clearPreview();
                const file = e.target.files[0];
                if (!file) return;
                if (!validateFile(file)) {
                    this.value = '';
                    return;
                }

                previewUrl = URL.createObjectURL(file);
                previewImage.src = previewUrl;
                previewImage.hidden = false;
                saveBtn.disabled = false;
            });

            saveBtn.addEventListener('click', function () {
                const file = fileInput.files[0];
                if (!file || !validateFile(file)) return;

                if (currentAction === 'add') {
                    setFileInput(storeFileInput, file);
                    storeSortOrder.value = currentSlot;
                    storeForm.submit();
                } else if (currentAction === 'replace') {
                    const updInput = document.getElementById('updateFileInput-' + currentId);
                    const updForm = document.getElementById('updateForm-' + currentId);
                    setFileInput(updInput, file);
                    updForm.submit();
                }
            });
        });
    </script>
@endpush
