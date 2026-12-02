@extends('layouts.admin')
@section('title', 'Manajemen Carousel — Admin Musperin')
@section('breadcrumb', 'Carousel Beranda')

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
        @php $specDotCls = 'spec-dot w-[4px] h-[4px] rounded-[50%] bg-adm-accent'; @endphp
        <div class="carousel-spec-bar flex items-start gap-[14px] py-[16px] px-[18px] rounded-[var(--adm-radius-md)] bg-adm-primary-tint border border-adm-primary-border mb-[24px]">
            <div class="carousel-spec-icon w-[38px] h-[38px] rounded-[10px] bg-adm-primary text-white inline-flex items-center justify-center text-[1rem] shrink-0"><i class="fas fa-circle-info"></i></div>
            <div class="carousel-spec-body flex-1 flex flex-col gap-[8px]">
                <div class="carousel-spec-main flex items-center gap-[10px] flex-wrap text-[0.85rem] text-adm-primary-dark">
                    <span><strong>{{ $activeCount }} / 3 BANNER AKTIF</strong></span>
                    <span class="{{ $specDotCls }}" aria-hidden="true"></span>
                    <span><strong>RASIO 5:1</strong> <em class="spec-hint not-italic text-adm-text-muted font-medium">(disarankan 2000×400 px)</em></span>
                    <span class="{{ $specDotCls }}" aria-hidden="true"></span>
                    <span><strong>MAKS SIZE 5MB</strong></span>
                </div>
                <div class="carousel-spec-formats flex items-center gap-[6px] flex-wrap text-[0.8rem] text-adm-text-muted">
                    <span>Format didukung:</span>
                    <span class="adm-badge adm-badge-green">JPG</span>
                    <span class="adm-badge adm-badge-green">PNG</span>
                    <span class="adm-badge adm-badge-green">WEBP</span>
                </div>
            </div>
        </div>

        <div class="carousel-upload-wrapper">
            <h2 class="adm-card-title mb-[6px]">
                <i class="fas fa-photo-film"></i> Daftar Banner Carousel
            </h2>
            <p class="adm-hint mt-0 mx-0 mb-[18px]">
                Unggah atau ganti banner yang tampil di bagian atas Beranda website.
            </p>

            <div id="carouselFlex" class="carousel-slots-grid flex flex-col gap-[16px]">
                @php $slotIndex = 1; @endphp

                @foreach($carousels as $carousel)
                    <div class="carousel-slot filled border border-adm-border rounded-[var(--adm-radius-md)] overflow-hidden bg-adm-surface [box-shadow:var(--adm-shadow-xs)]" data-slot="{{ $slotIndex }}" data-id="{{ $carousel->id }}">
                        <div class="image-container relative w-full aspect-[5/1] max-768:aspect-[3/1] bg-[#143322] overflow-hidden">
                            <img class="w-full h-full object-cover object-center block" src="{{ asset('storage/' . $carousel->image) }}" alt="Carousel Image">
                            <span class="slot-badge absolute top-[12px] left-[12px] py-[4px] px-[11px] rounded-[999px] bg-[rgba(20,51,34,0.82)] text-white text-[0.75rem] font-bold tracking-[0.03em] [backdrop-filter:blur(4px)]">Slide {{ $slotIndex }}</span>
                        </div>
                        <div class="slot-footer flex items-center justify-between gap-[12px] flex-wrap py-[12px] px-[16px] bg-adm-surface-subtle border-t border-t-adm-border">
                            <div class="file-name text-[0.88rem] font-bold text-adm-text">
                                <span class="adm-badge {{ $carousel->is_active ? 'adm-badge-green' : 'adm-badge-neutral' }}">
                                    {{ $carousel->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="slot-btn-group inline-flex items-center flex-wrap gap-[8px]">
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

                <button type="button" class="carousel-slot empty w-full min-h-[130px] border-[2px] border-dashed border-adm-border-strong rounded-[var(--adm-radius-md)] bg-adm-surface-subtle cursor-pointer py-[24px] px-[16px] flex items-center justify-center [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] hover:border-adm-primary hover:bg-adm-primary-tint" data-slot="{{ min(255, (int) $carousels->max('sort_order') + 1) }}" data-action="add">
                    <div class="placeholder flex flex-col items-center gap-[6px]">
                        <span class="upload-badge w-[44px] h-[44px] rounded-[12px] bg-adm-primary-soft text-adm-primary inline-flex items-center justify-center text-[1.2rem]"><i class="fas fa-cloud-arrow-up"></i></span>
                        <span class="empty-title text-[0.92rem] font-bold text-adm-text">Unggah Banner</span>
                        <span class="empty-sub text-[0.8rem] text-adm-text-muted">{{ $activeCount < 3 ? 'Klik untuk memilih banner rasio 5:1' : 'Banner baru akan disimpan sebagai nonaktif' }}</span>
                    </div>
                </button>
            </div>

            {{-- Shared Editor with 5:1 Live Preview --}}
            <div id="carouselEditor" class="carousel-editor mt-[22px] p-[20px] rounded-[var(--adm-radius-md)] border border-adm-primary-border bg-adm-surface-subtle" hidden>
                <div class="carousel-editor-header flex items-center justify-between gap-[10px] mb-[10px]">
                    <label for="carouselInput" class="adm-label">Gambar Banner Carousel</label>
                    <span class="adm-badge adm-badge-gold">Pratinjau 5:1</span>
                </div>
                <input type="file" class="adm-input file-input" id="carouselInput" accept="image/jpeg,image/png,image/webp"
                    aria-describedby="carouselImageHelp">
                <p id="carouselImageHelp" class="carousel-image-help mt-[8px] mx-0 mb-[14px] text-[0.83rem] text-adm-text-muted leading-[1.5]">Ukuran disarankan 2000×400 px (rasio 5:1). Gambar dengan rasio lain akan dipotong otomatis. Letakkan teks penting di tengah gambar.</p>
                <p class="preview-caption mt-0 mx-0 mb-[8px] text-[0.82rem] font-semibold text-adm-text-secondary">Preview Banner (rasio 5:1):</p>
                <div class="carousel-hero-preview w-full aspect-[5/1] max-768:aspect-[3/1] rounded-[12px] overflow-hidden bg-[#E8ECE7] border border-dashed border-adm-border-strong mb-[16px]">
                    <img id="carouselPreviewImage" class="w-full h-full object-cover object-center block" alt="Preview gambar banner carousel" hidden>
                </div>
                <div class="carousel-editor__actions flex justify-end gap-[10px]">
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
                enctype="multipart/form-data" class="hidden">
                @csrf
                <input type="file" name="image" id="storeFileInput">
                <input type="hidden" name="sort_order" id="storeSortOrder" value="1">
            </form>

            @foreach($carousels as $carousel)
                <form id="updateForm-{{ $carousel->id }}" action="{{ route('admin.carousels.update', $carousel) }}"
                    method="POST" enctype="multipart/form-data" class="hidden">
                    @csrf @method('PATCH')
                    <input type="file" name="image" id="updateFileInput-{{ $carousel->id }}">
                </form>

                <form id="deleteForm-{{ $carousel->id }}" action="{{ route('admin.carousels.destroy', $carousel) }}"
                    method="POST" class="hidden">
                    @csrf @method('DELETE')
                </form>
            @endforeach
        </div>
    </div>

    {{-- Custom Confirmation Modal --}}
    <div id="deleteConfirmModal" class="carousel-modal-backdrop fixed inset-0 z-[2000] bg-[rgba(15,23,19,0.52)] [backdrop-filter:blur(3px)] items-center justify-center p-[16px]" style="display:none;">
        <div class="carousel-modal-dialog bg-adm-surface border border-adm-border rounded-[var(--adm-radius-lg)] pt-[28px] px-[26px] pb-[24px] max-w-[410px] w-full text-center [box-shadow:var(--adm-shadow-lg)] [animation:admFadeIn_0.2s_cubic-bezier(0.22,1,0.36,1)]" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
            <div class="carousel-modal-icon w-[54px] h-[54px] rounded-[50%] bg-adm-danger-bg text-adm-danger-solid border border-adm-danger-border inline-flex items-center justify-center text-[1.35rem] mb-[14px]">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h3 id="deleteModalTitle" class="mt-0 mx-0 mb-[8px] text-[1.15rem] text-adm-text">Hapus Gambar Carousel?</h3>
            <p class="mt-0 mx-0 mb-[22px] text-[0.88rem] text-adm-text-muted leading-[1.55]">Apakah Anda yakin ingin menghapus banner ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="carousel-modal-actions flex justify-center gap-[10px]">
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
