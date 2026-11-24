@extends('layouts.admin')
@section('title', (isset($news) ? 'Edit' : 'Tambah') . ' Berita - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_news.css') }}">
@endpush

@section('content')
    @php
        // Siapkan data existing untuk edit mode
        $existingTags = [];
        if (isset($news)) {
            $existingTags = $news->tags->pluck('name')->toArray();
        }
        if (old('tags_array')) {
            $oldTags = json_decode(old('tags_array'), true) ?: [];
        } elseif (old('tags')) {
            $oldTags = array_values(array_filter(array_map('trim', explode(',', old('tags')))));
        } else {
            $oldTags = $existingTags;
        }

        // Subsection existing
        $existingSubs = [];
        if (isset($news)) {
            $existingSubs = $news->subsections->sortBy('sort_order')->values()->toArray();
        }
        $oldSubs = old('subsections', $existingSubs);
        if (!is_array($oldSubs)) {
            $oldSubs = $existingSubs;
        }

        // Images existing
        $existingImages = [];
        if (isset($news)) {
            $existingImages = $news->images->sortBy('position')->values()->toArray();
        }
    @endphp

    <div class="main-content">

        {{-- Header --}}
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-newspaper"></i>
                Kelola Berita
            </h1>
        </div>

        {{-- Switcher: Daftar (link) | Tambah/Edit (aktif) --}}
        <div class="page-switcher">
            <a href="{{ route('admin.news.index') }}" class="switch-btn" style="text-decoration:none;">
                <i class="fas fa-newspaper"></i> Daftar Berita
            </a>
            <a href="{{ route('admin.news.create') }}" class="switch-btn active" style="text-decoration:none;">
                <i class="fas fa-{{ isset($news) ? 'edit' : 'plus-circle' }}"></i>
                {{ isset($news) ? 'Edit Berita' : 'Tambah Berita' }}
            </a>
        </div>

        {{-- Halaman Form --}}
        <div id="add-news-page" class="page-content active">
            <div class="panel">

                {{-- Error display --}}
                @if($errors->any())
                    <div
                        style="background:#fff3f3; border-left:4px solid #f44336; border-radius:8px; padding:16px 20px; margin-bottom:20px;">
                        <div style="color:#f44336; font-weight:600; margin-bottom:8px;">
                            <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:
                        </div>
                        <ul style="margin:0; padding-left:20px; color:#666;">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <h2 class="section-title">
                    <i class="fas fa-{{ isset($news) ? 'edit' : 'plus-circle' }}"></i>
                    {{ isset($news) ? 'Edit Berita' : 'Form Berita' }}
                </h2>

                <form id="news-form" method="POST" enctype="multipart/form-data"
                    action="{{ isset($news) ? route('admin.news.update', $news) : route('admin.news.store') }}">
                    @csrf
                    @if(isset($news)) @method('PUT') @endif

                    {{-- Hidden inputs diisi JS sebelum submit --}}
                    <input type="hidden" name="tags_array" id="tagsArrayInput" value="{{ json_encode($oldTags) }}">
                    <input type="hidden" name="tags" id="tagsStringInput" value="{{ implode(',', $oldTags) }}">
                    <input type="hidden" name="subs_titles" id="subsTitlesInput" value="[]">
                    <input type="hidden" name="subs_contents" id="subsContentsInput" value="[]">

                    {{-- Judul Berita --}}
                    <div class="form-group">
                        <label class="form-label" for="news-title">Judul Berita <span
                                style="color:#f44336;">*</span></label>
                        <input type="text" class="form-control" id="news-title" name="title"
                            placeholder="Masukkan judul berita" value="{{ old('title', $news->title ?? '') }}" required>
                    </div>

                    {{-- Penulis --}}
                    <div class="form-group">
                        <label class="form-label" for="news-author">Penulis <span style="color:#f44336;">*</span></label>
                        <input type="text" class="form-control" id="news-author" name="author" placeholder="Nama penulis"
                            value="{{ old('author', $news->author ?? '') }}" required>
                    </div>

                    {{-- Kategori/Tags (dinamis seperti statis) --}}
                    <div class="form-group">
                        <label class="form-label" for="news-tags">Kategori/Tags <span
                                style="color:#f44336;">*</span></label>
                        <div class="tags-input-container">
                            <input type="text" class="form-control" id="news-tags"
                                placeholder="Contoh: sejarah, kelapa sawit, ekonomi">
                            <button type="button" id="add-tag-btn" class="add-tag-btn">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </div>
                        <div class="tags-display" id="tags-display">
                            {{-- Render tag existing --}}
                            @foreach($oldTags as $tag)
                                <div class="tag-item" data-tag="{{ $tag }}">
                                    <span>{{ $tag }}</span>
                                    <button type="button" class="tag-remove" onclick="removeTagItem(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Kutipan --}}
                    <div class="form-group">
                        <label class="form-label" for="news-excerpt">Kutipan (jika ada)</label>
                        <textarea class="form-control" id="news-excerpt" name="quote"
                            placeholder="Masukkan kutipan penting dari berita">{{ old('quote', $news->quote ?? '') }}</textarea>
                    </div>

                    {{-- Konten Berita --}}
                    <div class="form-group">
                        <label class="form-label" for="news-content">Konten Berita <span
                                style="color:#f44336;">*</span></label>
                        <textarea class="form-control" id="news-content" name="content"
                            placeholder="Tulis konten berita di sini..." required
                            rows="6">{{ old('content', $news->content ?? '') }}</textarea>
                    </div>

                    {{-- Gambar Berita (dinamis, max 3) --}}
                    <div class="form-group">
                        <div class="image-header">
                            <label class="form-label">Gambar Berita (Maksimal 3)</label>
                            <button type="button" id="add-image-btn" class="btn add-btn">
                                <i class="fas fa-plus"></i> Tambah Gambar
                            </button>
                        </div>
                        <div id="image-container">
                            {{-- Render gambar existing (edit mode) --}}
                            @forelse($existingImages as $idx => $img)
                                <div class="image-upload-container" data-existing-id="{{ $img['id'] }}" data-position="{{ $img['position'] ?? ($idx + 1) }}">
                                    <div class="image-upload-header">
                                        <span class="image-label">
                                            <i class="fas fa-image"></i> Gambar {{ $img['position'] ?? ($idx + 1) }}
                                        </span>
                                        <button type="button" class="remove-image-btn" title="Hapus Gambar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="image-preview">
                                        <img src="{{ asset('storage/' . $img['image']) }}" alt="preview">
                                    </div>
                                    <input type="file" style="display:none;" accept="image/jpeg,image/png,image/webp" name="image_{{ $img['position'] ?? ($idx + 1) }}">
                                    <button type="button" class="btn add-btn upload-btn">
                                        <i class="fas fa-upload"></i> Ganti Gambar
                                    </button>
                                </div>
                            @empty
                                {{-- Default Slot Gambar 1 saat tambah berita baru --}}
                                <div class="image-upload-container" data-position="1">
                                    <div class="image-upload-header">
                                        <span class="image-label"><i class="fas fa-image"></i> Gambar 1 (Utama)</span>
                                        <button type="button" class="remove-image-btn" title="Hapus Gambar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="image-preview image-preview-placeholder">
                                        <div><i class="fas fa-image"></i><br>Belum ada gambar dipilih</div>
                                    </div>
                                    <input type="file" style="display:none;" accept="image/jpeg,image/png,image/webp" name="image_1">
                                    <button type="button" class="btn add-btn upload-btn">
                                        <i class="fas fa-upload"></i> Pilih Gambar
                                    </button>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Sub Bab (dinamis, max 2) --}}
                    <div class="form-group">
                        <div class="section-header">
                            <h3 class="section-title">
                                <i class="fas fa-list"></i> Sub Bab
                            </h3>
                            <span class="max-info">Maksimal 2 Sub Bab</span>
                        </div>
                        <div id="subsection-container">
                            {{-- Render subsection existing / old input --}}
                            @foreach($oldSubs as $idx => $sub)
                                <div class="sub-section">
                                    <button type="button" class="remove-subsection-btn" title="Hapus Sub Bab">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div class="sub-section-title">
                                        <i class="fas fa-paragraph"></i> Sub Bab {{ $idx + 1 }}
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Judul Sub Bab</label>
                                        <input type="text" class="form-control sub-title-input"
                                            name="subsections[{{ $idx }}][title]"
                                            placeholder="Masukkan judul sub bab" value="{{ $sub['title'] ?? '' }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Isi Sub Bab</label>
                                        <textarea class="form-control sub-content-input"
                                            name="subsections[{{ $idx }}][content]"
                                            placeholder="Tulis isi sub bab di sini..."
                                            rows="4">{{ $sub['content'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-subsection-btn" class="btn add-btn">
                            <i class="fas fa-plus"></i> Tambah Sub Bab
                        </button>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="form-actions">
                        <a href="{{ route('admin.news.index') }}" class="btn btn-cancel" style="text-decoration:none;"
                            onclick="return confirm('Batalkan? Data yang belum disimpan akan hilang.')">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-save" id="submitBtn">
                            <i class="fas fa-save"></i>
                            {{ isset($news) ? 'Perbarui Berita' : 'Simpan Berita' }}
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

            // ===== REFERENSI ELEMEN =====
            const tagsInput = document.getElementById('news-tags');
            const addTagBtn = document.getElementById('add-tag-btn');
            const tagsDisplay = document.getElementById('tags-display');
            const tagsArrayInput = document.getElementById('tagsArrayInput');
            const tagsStringInput = document.getElementById('tagsStringInput');

            const addImageBtn = document.getElementById('add-image-btn');
            const imageContainer = document.getElementById('image-container');

            const addSubsectionBtn = document.getElementById('add-subsection-btn');
            const subsectionContainer = document.getElementById('subsection-container');
            const subsTitlesInput = document.getElementById('subsTitlesInput');
            const subsContentsInput = document.getElementById('subsContentsInput');

            const newsForm = document.getElementById('news-form');

            // ===== TAGS =====

            function getTagsFromDOM() {
                return Array.from(tagsDisplay.querySelectorAll('.tag-item'))
                    .map(el => el.getAttribute('data-tag'));
            }

            function syncTagsInput() {
                const tags = getTagsFromDOM();
                tagsArrayInput.value = JSON.stringify(tags);
                if (tagsStringInput) {
                    tagsStringInput.value = tags.join(',');
                }
            }

            function addTag() {
                const text = tagsInput.value.trim();
                if (!text) return;
                const existing = getTagsFromDOM();
                if (existing.includes(text)) {
                    showNotif('Tag sudah ada dalam daftar!', 'error');
                    return;
                }
                const item = document.createElement('div');
                item.className = 'tag-item';
                item.setAttribute('data-tag', text);
                item.innerHTML = `<span>${text}</span><button type="button" class="tag-remove" onclick="removeTagItem(this)"><i class="fas fa-times"></i></button>`;
                tagsDisplay.appendChild(item);
                tagsInput.value = '';
                syncTagsInput();
            }

            // Global supaya bisa dipanggil dari inline onclick
            window.removeTagItem = function (btn) {
                btn.closest('.tag-item').remove();
                syncTagsInput();
            };

            addTagBtn.addEventListener('click', addTag);
            tagsInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); addTag(); }
            });

            // Inisialisasi syncTagsInput untuk tag existing
            syncTagsInput();

            // ===== GAMBAR =====

            function getImageCount() {
                return imageContainer.querySelectorAll('.image-upload-container').length;
            }

            function updateAddImageBtn() {
                addImageBtn.style.display = getImageCount() >= 3 ? 'none' : '';
            }

            function getNextAvailablePosition() {
                const used = Array.from(imageContainer.querySelectorAll('.image-upload-container'))
                    .map(c => parseInt(c.getAttribute('data-position') || '0', 10));
                for (let pos = 1; pos <= 3; pos++) {
                    if (!used.includes(pos)) return pos;
                }
                return getImageCount() + 1;
            }

            function updateImageLabels() {
                const usedPositions = new Set();
                imageContainer.querySelectorAll('.image-upload-container').forEach((c, i) => {
                    let pos = parseInt(c.getAttribute('data-position') || '0', 10);
                    if (!pos || pos < 1 || pos > 3 || usedPositions.has(pos)) {
                        for (let candidate = 1; candidate <= 3; candidate++) {
                            if (!usedPositions.has(candidate)) {
                                pos = candidate;
                                break;
                            }
                        }
                    }
                    usedPositions.add(pos);
                    c.setAttribute('data-position', String(pos));

                    const label = c.querySelector('.image-label');
                    if (label) label.innerHTML = `<i class="fas fa-image"></i> Gambar ${i + 1}`;

                    const fileInput = c.querySelector('input[type="file"]');
                    if (fileInput) fileInput.name = `image_${pos}`;
                });
            }

            function attachImageEvents(wrapper) {
                const uploadBtn = wrapper.querySelector('.upload-btn');
                const fileInput = wrapper.querySelector('input[type="file"]');
                const preview = wrapper.querySelector('.image-preview');
                const removeBtn = wrapper.querySelector('.remove-image-btn');

                if (uploadBtn && fileInput) {
                    uploadBtn.addEventListener('click', () => fileInput.click());
                    fileInput.addEventListener('change', function (e) {
                        const file = e.target.files[0];
                        if (!file) return;
                        if (file.size > 2 * 1024 * 1024) {
                            showNotif('Ukuran file terlalu besar! Maksimal 2MB.', 'error');
                            return;
                        }
                        const reader = new FileReader();
                        reader.onload = evt => {
                            preview.innerHTML = `<img src="${evt.target.result}" alt="preview">`;
                        };
                        reader.readAsDataURL(file);
                    });
                }

                if (removeBtn) {
                    removeBtn.addEventListener('click', function () {
                        if (confirm('Hapus gambar ini?')) {
                            // Kalau edit mode & ada existing id → tandai untuk dihapus
                            const existingId = wrapper.getAttribute('data-existing-id');
                            if (existingId) {
                                // Tambahkan hidden input hapus ke form
                                const delInput = document.createElement('input');
                                delInput.type = 'hidden';
                                delInput.name = 'delete_image_ids[]';
                                delInput.value = existingId;
                                newsForm.appendChild(delInput);
                            }
                            wrapper.remove();
                            updateImageLabels();
                            updateAddImageBtn();
                        }
                    });
                }
            }

            // Attach events ke gambar existing (edit mode)
            imageContainer.querySelectorAll('.image-upload-container').forEach(attachImageEvents);

            addImageBtn.addEventListener('click', function () {
                if (getImageCount() >= 3) return;
                const idx = getImageCount() + 1;
                const pos = getNextAvailablePosition();
                const wrapper = document.createElement('div');
                wrapper.className = 'image-upload-container';
                wrapper.setAttribute('data-position', String(pos));
                wrapper.innerHTML = `
                    <div class="image-upload-header">
                        <span class="image-label"><i class="fas fa-image"></i> Gambar ${idx}</span>
                        <button type="button" class="remove-image-btn" title="Hapus Gambar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="image-preview image-preview-placeholder">
                        <div><i class="fas fa-image"></i><br>Belum ada gambar dipilih</div>
                    </div>
                    <input type="file" style="display:none;" accept="image/jpeg,image/png,image/webp" name="image_${pos}">
                    <button type="button" class="btn add-btn upload-btn">
                        <i class="fas fa-upload"></i> Pilih Gambar
                    </button>
                `;
                imageContainer.appendChild(wrapper);
                attachImageEvents(wrapper);
                updateImageLabels();
                updateAddImageBtn();
            });

            updateImageLabels();
            updateAddImageBtn();

            // ===== SUB BAB =====

            function getSubsectionCount() {
                return subsectionContainer.querySelectorAll('.sub-section').length;
            }

            function updateAddSubsectionBtn() {
                addSubsectionBtn.style.display = getSubsectionCount() >= 2 ? 'none' : '';
            }

            function updateSubsectionTitles() {
                subsectionContainer.querySelectorAll('.sub-section').forEach((s, i) => {
                    const title = s.querySelector('.sub-section-title');
                    if (title) title.innerHTML = `<i class="fas fa-paragraph"></i> Sub Bab ${i + 1}`;
                    const titleInput = s.querySelector('.sub-title-input');
                    if (titleInput) titleInput.name = `subsections[${i}][title]`;
                    const contentInput = s.querySelector('.sub-content-input');
                    if (contentInput) contentInput.name = `subsections[${i}][content]`;
                });
                syncSubsections();
            }

            function syncSubsections() {
                const titles = [];
                const contents = [];
                subsectionContainer.querySelectorAll('.sub-section').forEach(s => {
                    titles.push(s.querySelector('.sub-title-input')?.value ?? '');
                    contents.push(s.querySelector('.sub-content-input')?.value ?? '');
                });
                subsTitlesInput.value = JSON.stringify(titles);
                subsContentsInput.value = JSON.stringify(contents);
            }

            function attachSubsectionEvents(wrapper) {
                wrapper.querySelector('.remove-subsection-btn')?.addEventListener('click', function () {
                    if (confirm('Hapus sub bab ini?')) {
                        wrapper.remove();
                        updateSubsectionTitles();
                        updateAddSubsectionBtn();
                    }
                });
                // Sync on input change
                wrapper.querySelectorAll('input, textarea').forEach(el => {
                    el.addEventListener('input', syncSubsections);
                });
            }

            // Attach events ke subsection existing (edit mode)
            subsectionContainer.querySelectorAll('.sub-section').forEach(attachSubsectionEvents);
            syncSubsections();

            addSubsectionBtn.addEventListener('click', function () {
                if (getSubsectionCount() >= 2) return;
                const idx = getSubsectionCount();
                const count = idx + 1;
                const wrapper = document.createElement('div');
                wrapper.className = 'sub-section';
                wrapper.innerHTML = `
                    <button type="button" class="remove-subsection-btn" title="Hapus Sub Bab">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="sub-section-title">
                        <i class="fas fa-paragraph"></i> Sub Bab ${count}
                    </div>
                    <div class="form-group">
                        <label class="form-label">Judul Sub Bab</label>
                        <input type="text" class="form-control sub-title-input" name="subsections[${idx}][title]" placeholder="Masukkan judul sub bab">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Isi Sub Bab</label>
                        <textarea class="form-control sub-content-input" name="subsections[${idx}][content]" placeholder="Tulis isi sub bab di sini..." rows="4"></textarea>
                    </div>
                `;
                subsectionContainer.appendChild(wrapper);
                attachSubsectionEvents(wrapper);
                updateSubsectionTitles();
                updateAddSubsectionBtn();
            });

            updateAddSubsectionBtn();

            // ===== PRE-SUBMIT: sync semua hidden input =====
            newsForm.addEventListener('submit', function (e) {
                updateImageLabels();
                updateSubsectionTitles();
                syncTagsInput();
                syncSubsections();

                // Validasi minimal 1 tag
                const tags = getTagsFromDOM();
                if (tags.length === 0) {
                    e.preventDefault();
                    showNotif('Mohon tambahkan minimal satu tag/kategori!', 'error');
                    return;
                }

                // Validasi minimal 1 gambar (existing atau upload baru)
                const containers = Array.from(imageContainer.querySelectorAll('.image-upload-container'));
                const hasAnyImage = containers.some(c => {
                    const hasExisting = Boolean(c.getAttribute('data-existing-id'));
                    const fileInput = c.querySelector('input[type="file"]');
                    const hasNewFile = Boolean(fileInput && fileInput.files && fileInput.files.length > 0);
                    return hasExisting || hasNewFile;
                });
                if (!hasAnyImage) {
                    e.preventDefault();
                    showNotif('Mohon unggah minimal satu gambar berita!', 'error');
                    return;
                }
            });

            // ===== NOTIFIKASI =====
            function showNotif(message, type) {
                const existing = document.querySelector('.js-notif');
                if (existing) existing.remove();
                const notif = document.createElement('div');
                notif.className = 'js-notif success-message show';
                notif.style.cssText = `
                    position:fixed; top:20px; right:20px; z-index:9999;
                    background:${type === 'success' ? '#4CAF50' : '#f44336'};
                `;
                notif.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i><span>${message}</span>`;
                document.body.appendChild(notif);
                setTimeout(() => { notif.classList.remove('show'); setTimeout(() => notif.remove(), 300); }, 3000);
            }

            // Auto-hide flash
            const flashMsg = document.getElementById('success-message');
            if (flashMsg) {
                setTimeout(() => { flashMsg.classList.remove('show'); setTimeout(() => flashMsg.remove(), 300); }, 3000);
            }
        });
    </script>
@endpush