@extends('layouts.admin')
@section('title', 'Manajemen Carousel - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_carousel.css') }}">
@endpush

@section('content')
    <div class="app-container">

        {{-- HEADER di luar kotak putih (sama persis statis) --}}
        <div class="header">
            <h1><i class="fas fa-images"></i> Manajemen Carousel</h1>
            <div class="desc-soft">
                Kelola gambar <span class="hilite">Banner Carousel Beranda</span>.<br>
                Pastikan hanya <b>gambar terbaik</b> yang tampil.
            </div>
        </div>

        {{-- KOTAK PUTIH membungkus info-box dan upload area --}}
        <div class="content-container">

            {{-- Info Box --}}
            <div class="info-box">
                <div class="info-icon"></div>
                <div class="info-details">
                    <div class="info-main">
                        <b>MAKSIMAL 3 GAMBAR</b>
                        <span class="info-dot"></span>
                        <b>RASIO 5:1</b> <span class="hint">(disarankan 2000×400 px)</span>
                        <span class="info-dot"></span>
                        <b>MAKS SIZE 5MB</b>
                    </div>
                    <div class="info-formats">
                        FORMAT:
                        <span class="format-list">JPG</span>
                        <span class="format-list">PNG</span>
                        <span class="format-list">WEBP</span>
                    </div>
                </div>
            </div>

            {{-- Carousel Upload Wrapper --}}
            <div class="carousel-upload-wrapper">
                <h2 class="carousel-title"><i class="fas fa-upload"></i> Input Gambar Carousel</h2>
                <div class="carousel-desc">Unggah gambar banner carousel yang akan tampil di Beranda.</div>

                {{-- Slot Container --}}
                <div id="carouselFlex">
                    @php $slotIndex = 1; @endphp

                    {{-- Render filled slots dari data carousel yang sudah ada --}}
                    @foreach($carousels as $carousel)
                        <div class="carousel-slot filled" data-slot="{{ $slotIndex }}" data-id="{{ $carousel->id }}">
                            <div class="image-container">
                                <img src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel Image">
                            </div>
                            <div class="file-name">Slot {{ $slotIndex }}</div>
                            <div class="slot-btn-group">
                                <button type="button" class="slot-btn slot-btn-change" title="Ganti Gambar"
                                    data-id="{{ $carousel->id }}">
                                    <i class="fas fa-sync-alt"></i> Ganti
                                </button>
                                <button type="button" class="slot-btn slot-btn-delete" title="Hapus Gambar"
                                    data-id="{{ $carousel->id }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                        @php $slotIndex++; @endphp
                    @endforeach

                    {{-- Render 1 slot kosong jika belum mencapai 3 (sama logika dengan statis: filled + 1 empty, max 3)
                    --}}
                    @if($carousels->count() < 3)
                        <div class="carousel-slot empty" data-slot="{{ $slotIndex }}" data-action="add">
                            <div class="placeholder">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Upload Gambar {{ $slotIndex }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Shared editor for add and replace; preview before submitting either form. --}}
                <div id="carouselEditor" class="carousel-editor" hidden>
                    <label for="carouselInput">Gambar Banner Carousel</label>
                    <input type="file" class="file-input" id="carouselInput" accept="image/jpeg,image/png,image/webp"
                        aria-describedby="carouselImageHelp">
                    <p id="carouselImageHelp" class="carousel-image-help">Ukuran disarankan 2000×400 px (rasio 5:1). Gambar dengan rasio lain akan dipotong otomatis. Letakkan teks penting di tengah gambar.</p>
                    <p>Preview Banner (rasio 5:1):</p>
                    <div class="carousel-hero-preview">
                        <img id="carouselPreviewImage" alt="Preview gambar banner carousel" hidden>
                    </div>
                    <div class="carousel-editor__actions">
                        <button id="saveCarouselBtn" type="button" class="btn btn-save" disabled>Simpan</button>
                        <button id="cancelCarouselBtn" type="button" class="btn btn-cancel">Batal</button>
                    </div>
                </div>

                {{-- Hidden Forms untuk submit per aksi --}}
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
        {{-- END KOTAK PUTIH --}}

        {{-- Custom Confirmation Modal (replaces native confirm() for better compatibility) --}}
        <div id="deleteConfirmModal" style="display:none; position:fixed; inset:0; z-index:20000; background:rgba(0,0,0,0.45); align-items:center; justify-content:center;">
            <div style="background:#fff; border-radius:18px; padding:35px 32px 28px; max-width:400px; width:90%; text-align:center; box-shadow:0 12px 40px rgba(0,0,0,0.2); animation: modalFadeIn 0.25s ease;">
                <div style="width:60px; height:60px; background:linear-gradient(135deg,#f44336,#ff7961); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 18px;">
                    <i class="fas fa-trash-alt" style="color:#fff; font-size:1.5rem;"></i>
                </div>
                <h3 style="color:#2c3e50; margin:0 0 10px; font-size:1.25rem;">Hapus Gambar Carousel?</h3>
                <p style="color:#666; margin:0 0 25px; font-size:0.95rem; line-height:1.5;">Apakah Anda yakin ingin menghapus gambar ini? Tindakan ini tidak dapat dibatalkan.</p>
                <div style="display:flex; gap:12px; justify-content:center;">
                    <button id="cancelDeleteBtn" type="button" style="padding:10px 28px; border:2px solid #ddd; background:#fff; color:#555; border-radius:10px; font-size:1rem; font-weight:600; cursor:pointer; transition:all 0.2s;">Batal</button>
                    <button id="confirmDeleteBtn" type="button" style="padding:10px 28px; border:none; background:linear-gradient(135deg,#f44336,#d32f2f); color:#fff; border-radius:10px; font-size:1rem; font-weight:600; cursor:pointer; transition:all 0.2s; box-shadow:0 3px 10px rgba(244,67,54,0.3);">Ya, Hapus</button>
                </div>
            </div>
        </div>
        <style>
            @keyframes modalFadeIn {
                from { opacity:0; transform:scale(0.9) translateY(-10px); }
                to { opacity:1; transform:scale(1) translateY(0); }
            }
            #cancelDeleteBtn:hover { background:#f5f5f5; border-color:#bbb; }
            #confirmDeleteBtn:hover { background:linear-gradient(135deg,#d32f2f,#b71c1c); transform:translateY(-1px); box-shadow:0 5px 15px rgba(244,67,54,0.4); }
        </style>

        @if($errors->any())
            <div
                style="position:fixed; top:20px; right:20px; background:#f44336; color:#fff; padding:14px 22px; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,.18); z-index:10000; max-width:420px;">
                <div style="font-weight:600; margin-bottom:6px;"><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:
                </div>
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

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

            // State sementara: nyimpen aksi yg sedang dipilih sebelum file dipilih
            let currentAction = null; // 'add' atau 'replace'
            let currentId = null; // ID carousel yang akan di-replace
            let currentSlot = null; // Nomor slot untuk add baru

            // Validasi file sebelum submit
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

            // Helper: copy File object ke input lain (pakai DataTransfer)
            function setFileInput(input, file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
            }

            // 1. Klik slot kosong → buka file picker untuk upload baru
            document.querySelectorAll('.carousel-slot.empty').forEach(slot => {
                slot.addEventListener('click', function () {
                    currentAction = 'add';
                    currentSlot = this.dataset.slot;
                    openEditor(this);
                });
            });

            // 2. Klik tombol "Ganti" pada slot terisi → buka file picker untuk replace
            document.querySelectorAll('.slot-btn-change').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    currentAction = 'replace';
                    currentId = this.dataset.id;
                    openEditor(this, this.closest('.carousel-slot').querySelector('img').src);
                });
            });

            // 3. Klik tombol "Hapus" pada slot terisi → tampilkan custom modal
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

            // 4. Klik slot terisi (selain tombol) → tidak melakukan apa-apa (statis behavior)
            document.querySelectorAll('.carousel-slot.filled').forEach(slot => {
                slot.addEventListener('click', function (e) {
                    // Stop biar nggak nyampe ke handler lain
                    if (e.target.closest('.slot-btn')) return;
                });
            });

            // 5. Preview the selected file; saving is an explicit action.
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

            // Auto-hide flash notification
            const notif = document.getElementById('flashNotification');
            if (notif) {
                setTimeout(() => {
                    notif.style.transition = 'opacity 0.4s';
                    notif.style.opacity = '0';
                    setTimeout(() => notif.remove(), 400);
                }, 3500);
            }
        });
    </script>
@endpush
