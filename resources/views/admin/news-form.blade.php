@extends('layouts.admin')
@section('title', (isset($news) ? 'Edit' : 'Tambah') . ' Berita — Admin Musperin')
@section('breadcrumb', isset($news) ? 'Edit Berita' : 'Tambah Berita')

@section('content')
    @php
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

        $existingSubs = [];
        if (isset($news)) {
            $existingSubs = $news->subsections->sortBy('sort_order')->values()->toArray();
        }
        $oldSubs = old('subsections', $existingSubs);
        if (!is_array($oldSubs)) {
            $oldSubs = $existingSubs;
        }

        $existingImages = [];
        if (isset($news)) {
            $existingImages = $news->images->sortBy('position')->values()->toArray();
        }
    @endphp

    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-newspaper"></i></span>
            <div>
                <h1 class="adm-page-title">{{ isset($news) ? 'Edit Berita' : 'Tambah Berita Baru' }}</h1>
                <p class="adm-page-subtitle">Tulis konten berita lengkap dengan tag kategori, gambar dokumentasi, dan sub bab.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.news.index') }}" class="adm-switch-btn">
                <i class="fas fa-newspaper"></i> Daftar Berita
            </a>
            <a href="{{ route('admin.news.create') }}" class="adm-switch-btn active">
                <i class="fas fa-{{ isset($news) ? 'pen' : 'plus' }}"></i>
                {{ isset($news) ? 'Edit Berita' : 'Tambah Berita' }}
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

    <div id="add-news-page" class="adm-card">
        <form id="news-form" method="POST" enctype="multipart/form-data"
              action="{{ isset($news) ? route('admin.news.update', $news) : route('admin.news.store') }}">
            @csrf
            @if(isset($news)) @method('PUT') @endif

            <input type="hidden" name="tags_array" id="tagsArrayInput" value="{{ json_encode($oldTags) }}">
            <input type="hidden" name="tags" id="tagsStringInput" value="{{ implode(',', $oldTags) }}">
            <input type="hidden" name="subs_titles" id="subsTitlesInput" value="[]">
            <input type="hidden" name="subs_contents" id="subsContentsInput" value="[]">

            <h2 class="adm-form-section-title">
                <i class="fas fa-pen-to-square"></i> Informasi Artikel
            </h2>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label class="adm-label" for="news-title">Judul Berita <span class="adm-required">*</span></label>
                    <input type="text" class="adm-input" id="news-title" name="title"
                           placeholder="Masukkan judul berita" value="{{ old('title', $news->title ?? '') }}" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="news-author">Penulis <span class="adm-required">*</span></label>
                    <input type="text" class="adm-input" id="news-author" name="author" placeholder="Nama penulis"
                           value="{{ old('author', $news->author ?? '') }}" required>
                </div>

                <div class="adm-field adm-field-full">
                    <label class="adm-label" for="news-tags">Kategori / Tags <span class="adm-required">*</span></label>
                    <div class="tags-input-container flex gap-[10px]">
                        <input type="text" class="adm-input" id="news-tags"
                               placeholder="Ketik tag lalu tekan Enter atau Tambah (contoh: sejarah, kelapa sawit)">
                        <button type="button" id="add-tag-btn" class="adm-btn adm-btn-soft">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                    <div class="tags-display flex flex-wrap gap-[8px] mt-[8px]" id="tags-display">
                        @foreach($oldTags as $tag)
                            <div class="tag-item" data-tag="{{ $tag }}">
                                <span>{{ $tag }}</span>
                                <button type="button" class="tag-remove" onclick="removeTagItem(this)" aria-label="Hapus tag">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="adm-field adm-field-full">
                    <label class="adm-label" for="news-excerpt">Kutipan Highlight (Opsional)</label>
                    <textarea class="adm-textarea" id="news-excerpt" name="quote" rows="2"
                              placeholder="Masukkan kutipan penting dari berita...">{{ old('quote', $news->quote ?? '') }}</textarea>
                </div>

                <div class="adm-field adm-field-full">
                    <label class="adm-label" for="news-content">Konten Berita <span class="adm-required">*</span></label>
                    <textarea class="adm-textarea" id="news-content" name="content" rows="7"
                              placeholder="Tulis isi konten berita secara lengkap..." required>{{ old('content', $news->content ?? '') }}</textarea>
                </div>
            </div>

            {{-- Images Section --}}
            <div class="news-form-block mt-[26px] pt-[22px] border-t border-t-adm-border">
                <div class="news-block-header flex items-start justify-between gap-[12px] flex-wrap mb-[16px]">
                    <div>
                        <h3 class="adm-form-section-title [border:none] p-0 m-0">
                            <i class="fas fa-images"></i> Gambar Berita
                        </h3>
                        <span class="adm-hint">Unggah minimal 1 gambar, maksimal 3 gambar (JPG, PNG, WEBP maks 2MB).</span>
                    </div>
                    <button type="button" id="add-image-btn" class="adm-btn adm-btn-soft adm-btn-sm">
                        <i class="fas fa-plus"></i> Tambah Gambar
                    </button>
                </div>

                <div id="image-container" class="news-images-grid grid grid-cols-[repeat(3,minmax(0,1fr))] max-900:grid-cols-1 gap-[16px]">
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
                            <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm upload-btn w-full">
                                <i class="fas fa-upload"></i> Ganti Gambar
                            </button>
                        </div>
                    @empty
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
                            <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm upload-btn w-full">
                                <i class="fas fa-upload"></i> Pilih Gambar
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Subsections Block --}}
            <div class="news-form-block mt-[26px] pt-[22px] border-t border-t-adm-border">
                <div class="news-block-header flex items-start justify-between gap-[12px] flex-wrap mb-[16px]">
                    <div>
                        <h3 class="adm-form-section-title [border:none] p-0 m-0">
                            <i class="fas fa-list-ul"></i> Sub Bab (Opsional)
                        </h3>
                        <span class="adm-hint">Tambahkan maksimal 2 sub bab tambahan untuk memperjelas struktur berita.</span>
                    </div>
                    <button type="button" id="add-subsection-btn" class="adm-btn adm-btn-soft adm-btn-sm">
                        <i class="fas fa-plus"></i> Tambah Sub Bab
                    </button>
                </div>

                <div id="subsection-container" class="subsection-list flex flex-col gap-[14px]">
                    @foreach($oldSubs as $idx => $sub)
                        <div class="sub-section">
                            <div class="sub-section-head">
                                <div class="sub-section-title">
                                    <i class="fas fa-paragraph"></i> Sub Bab {{ $idx + 1 }}
                                </div>
                                <button type="button" class="remove-subsection-btn" title="Hapus Sub Bab">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Judul Sub Bab</label>
                                <input type="text" class="adm-input sub-title-input"
                                       name="subsections[{{ $idx }}][title]"
                                       placeholder="Masukkan judul sub bab" value="{{ $sub['title'] ?? '' }}">
                            </div>
                            <div class="adm-field mb-0">
                                <label class="adm-label">Isi Sub Bab</label>
                                <textarea class="adm-textarea sub-content-input"
                                          name="subsections[{{ $idx }}][content]"
                                          placeholder="Tulis isi sub bab di sini..."
                                          rows="4">{{ $sub['content'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="adm-form-footer">
                <a href="{{ route('admin.news.index') }}" class="adm-btn adm-btn-secondary"
                   onclick="return confirm('Batalkan? Data yang belum disimpan akan hilang.')">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="adm-btn adm-btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i>
                    {{ isset($news) ? 'Perbarui Berita' : 'Simpan Berita' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

                const labelSpan = document.createElement('span');
                labelSpan.textContent = text;

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'tag-remove';
                removeBtn.setAttribute('aria-label', 'Hapus tag');
                removeBtn.addEventListener('click', function () {
                    window.removeTagItem(this);
                });

                const icon = document.createElement('i');
                icon.className = 'fas fa-times';
                removeBtn.appendChild(icon);

                item.appendChild(labelSpan);
                item.appendChild(removeBtn);
                tagsDisplay.appendChild(item);
                tagsInput.value = '';
                syncTagsInput();
            }

            window.removeTagItem = function (btn) {
                btn.closest('.tag-item').remove();
                syncTagsInput();
            };

            addTagBtn.addEventListener('click', addTag);
            tagsInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); addTag(); }
            });
            syncTagsInput();

            function getImageCount() {
                return imageContainer.querySelectorAll('.image-upload-container').length;
            }

            function updateAddImageBtn() {
                addImageBtn.style.display = getImageCount() >= 3 ? 'none' : '';
            }

            function updateImageLabels() {
                imageContainer.querySelectorAll('.image-upload-container').forEach((c, i) => {
                    const pos = i + 1;
                    c.setAttribute('data-position', String(pos));

                    const label = c.querySelector('.image-label');
                    if (label) {
                        label.innerHTML = `<i class="fas fa-image"></i> Gambar ${pos}${pos === 1 ? ' (Utama)' : ''}`;
                    }

                    const fileInput = c.querySelector('input[type="file"]');
                    if (fileInput) {
                        fileInput.name = `image_${pos}`;
                    }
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
                            preview.classList.remove('image-preview-placeholder');
                            preview.innerHTML = `<img src="${evt.target.result}" alt="preview">`;
                        };
                        reader.readAsDataURL(file);
                    });
                }

                if (removeBtn) {
                    removeBtn.addEventListener('click', function () {
                        if (confirm('Hapus gambar ini?')) {
                            const existingId = wrapper.getAttribute('data-existing-id');
                            if (existingId) {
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

            imageContainer.querySelectorAll('.image-upload-container').forEach(attachImageEvents);

            addImageBtn.addEventListener('click', function () {
                if (getImageCount() >= 3) return;
                const pos = getImageCount() + 1;
                const wrapper = document.createElement('div');
                wrapper.className = 'image-upload-container';
                wrapper.setAttribute('data-position', String(pos));
                wrapper.innerHTML = `
                    <div class="image-upload-header">
                        <span class="image-label"><i class="fas fa-image"></i> Gambar ${pos}${pos === 1 ? ' (Utama)' : ''}</span>
                        <button type="button" class="remove-image-btn" title="Hapus Gambar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="image-preview image-preview-placeholder">
                        <div><i class="fas fa-image"></i><br>Belum ada gambar dipilih</div>
                    </div>
                    <input type="file" style="display:none;" accept="image/jpeg,image/png,image/webp" name="image_${pos}">
                    <button type="button" class="adm-btn adm-btn-secondary adm-btn-sm upload-btn" style="width:100%;">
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
                wrapper.querySelectorAll('input, textarea').forEach(el => {
                    el.addEventListener('input', syncSubsections);
                });
            }

            subsectionContainer.querySelectorAll('.sub-section').forEach(attachSubsectionEvents);
            syncSubsections();

            addSubsectionBtn.addEventListener('click', function () {
                if (getSubsectionCount() >= 2) return;
                const idx = getSubsectionCount();
                const count = idx + 1;
                const wrapper = document.createElement('div');
                wrapper.className = 'sub-section';
                wrapper.innerHTML = `
                    <div class="sub-section-head">
                        <div class="sub-section-title">
                            <i class="fas fa-paragraph"></i> Sub Bab ${count}
                        </div>
                        <button type="button" class="remove-subsection-btn" title="Hapus Sub Bab">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Judul Sub Bab</label>
                        <input type="text" class="adm-input sub-title-input" name="subsections[${idx}][title]" placeholder="Masukkan judul sub bab">
                    </div>
                    <div class="adm-field" style="margin-bottom:0;">
                        <label class="adm-label">Isi Sub Bab</label>
                        <textarea class="adm-textarea sub-content-input" name="subsections[${idx}][content]" placeholder="Tulis isi sub bab di sini..." rows="4"></textarea>
                    </div>
                `;
                subsectionContainer.appendChild(wrapper);
                attachSubsectionEvents(wrapper);
                updateSubsectionTitles();
                updateAddSubsectionBtn();
            });

            updateAddSubsectionBtn();

            newsForm.addEventListener('submit', function (e) {
                updateImageLabels();
                updateSubsectionTitles();
                syncTagsInput();
                syncSubsections();

                const tags = getTagsFromDOM();
                if (tags.length === 0) {
                    e.preventDefault();
                    showNotif('Mohon tambahkan minimal satu tag/kategori!', 'error');
                    return;
                }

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

            function showNotif(message, type) {
                const existing = document.querySelector('.js-notif');
                if (existing) existing.remove();
                const notif = document.createElement('div');
                notif.className = 'js-notif';
                notif.style.cssText = `
                    position:fixed; top:20px; right:20px; z-index:9999;
                    background:${type === 'success' ? '#166534' : '#B91C1C'};
                    color:#fff; padding:13px 18px; border-radius:12px;
                    box-shadow:0 10px 26px rgba(0,0,0,0.18);
                    display:flex; align-items:center; gap:10px; font-size:0.88rem; font-weight:600;
                `;
                notif.innerHTML = `<i class="fas fa-${type === 'success' ? 'circle-check' : 'circle-exclamation'}"></i><span>${message}</span>`;
                document.body.appendChild(notif);
                setTimeout(() => { notif.style.opacity = '0'; notif.style.transition = 'opacity 0.25s'; setTimeout(() => notif.remove(), 260); }, 3200);
            }
        });
    </script>
@endpush
