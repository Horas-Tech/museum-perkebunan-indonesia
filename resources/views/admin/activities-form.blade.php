@extends('layouts.admin')
@section('title', (isset($activity) ? 'Edit' : 'Tambah') . ' Kegiatan — Admin Musperin')
@section('breadcrumb', isset($activity) ? 'Edit Kegiatan' : 'Tambah Kegiatan')

@section('content')
    @php
        $existingFeatures = [];
        if (isset($activity) && $activity->features) {
            $existingFeatures = is_array($activity->features)
                ? $activity->features
                : json_decode($activity->features, true) ?? [];
        }
        $oldFeatures = old('features_json')
            ? (json_decode(old('features_json'), true) ?: [])
            : old('features', $existingFeatures);
        if (!is_array($oldFeatures)) {
            $oldFeatures = $existingFeatures;
        }
    @endphp

    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-calendar-days"></i></span>
            <div>
                <h1 class="adm-page-title">{{ isset($activity) ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru' }}</h1>
                <p class="adm-page-subtitle">Isi detail jadwal, lokasi jam operasional, kontak, dan highlight acara museum.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.activities.index') }}" class="adm-switch-btn">
                <i class="fas fa-list"></i> Daftar Aktivitas
            </a>
            <a href="{{ route('admin.activities.create') }}" class="adm-switch-btn active">
                <i class="fas fa-{{ isset($activity) ? 'pen' : 'plus' }}"></i>
                {{ isset($activity) ? 'Edit Aktivitas' : 'Tambah Aktivitas' }}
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

    <div class="adm-card" id="addPage">
        <form id="activityForm" enctype="multipart/form-data"
              action="{{ isset($activity) ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
              method="POST">
            @csrf
            @if(isset($activity)) @method('PUT') @endif

            <input type="hidden" name="features_json" id="featuresJson" value="{{ json_encode($oldFeatures) }}">

            <h2 class="adm-form-section-title">
                <i class="fas fa-calendar-check"></i> Detail Kegiatan
            </h2>

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label for="activityType" class="adm-label">Jenis Kegiatan <span class="adm-required">*</span></label>
                    <select id="activityType" name="type" class="adm-select" required>
                        <option value="">Pilih Jenis Kegiatan</option>
                        <option value="special" {{ old('type', $activity->type ?? '') === 'special' ? 'selected' : '' }}>
                            Acara Khusus (Temporary)
                        </option>
                        <option value="permanent" {{ old('type', $activity->type ?? '') === 'permanent' ? 'selected' : '' }}>
                            Pameran Tetap (Permanent)
                        </option>
                    </select>
                </div>

                <div class="adm-field">
                    <label for="activityTitle" class="adm-label">Judul Kegiatan <span class="adm-required">*</span></label>
                    <input type="text" id="activityTitle" name="name" class="adm-input"
                           placeholder="Contoh: Pameran Sejarah Perkebunan"
                           value="{{ old('name', $activity->name ?? '') }}" required>
                </div>

                <div class="adm-field">
                    <label for="activityStartDate" class="adm-label">
                        Tanggal Mulai
                        <span class="adm-required" id="startDateRequiredMark"
                              style="{{ old('type', $activity->type ?? '') === 'permanent' ? 'display:none;' : '' }}">*</span>
                    </label>
                    <input type="date" id="activityStartDate" name="start_date" class="adm-input"
                           value="{{ old('start_date', isset($activity) && $activity->start_date ? \Carbon\Carbon::parse($activity->start_date)->format('Y-m-d') : '') }}"
                           {{ old('type', $activity->type ?? '') === 'special' ? 'required' : '' }}>
                </div>

                <div class="adm-field">
                    <label for="activityEndDate" class="adm-label">
                        Tanggal Berakhir
                        <span class="adm-required" id="endDateRequiredMark"
                              style="{{ old('type', $activity->type ?? '') === 'permanent' ? 'display:none;' : '' }}">*</span>
                    </label>
                    <input type="date" id="activityEndDate" name="end_date" class="adm-input"
                           value="{{ old('end_date', isset($activity) && $activity->end_date ? \Carbon\Carbon::parse($activity->end_date)->format('Y-m-d') : '') }}"
                           {{ old('type', $activity->type ?? '') === 'special' ? 'required' : '' }}>
                </div>

                <div class="adm-field">
                    <label for="activityTime" class="adm-label">Jam Operasional <span class="adm-required">*</span></label>
                    <input type="text" id="activityTime" name="time" class="adm-input" placeholder="Contoh: 09:00 - 17:00 WIB"
                           value="{{ old('time', $activity->time ?? '') }}" required>
                </div>

                <div class="adm-field">
                    <label for="activityPrice" class="adm-label">Harga Tiket / Biaya</label>
                    <input type="text" inputmode="decimal" id="activityPrice" name="price" class="adm-input" placeholder="Contoh: 150.000 atau 0 (Gratis)"
                           value="{{ old('price', isset($activity) ? $activity->formattedPrice() : '') }}">
                </div>

                <div class="adm-field">
                    <label for="activityContact" class="adm-label">Kontak yang Dapat Dihubungi <span class="adm-required">*</span></label>
                    <input type="text" id="activityContact" name="contact" class="adm-input" placeholder="Contoh: +62 822-8723-3036"
                           value="{{ old('contact', $activity->contact ?? '') }}" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label">Status Kegiatan</label>
                    <div class="radio-group flex gap-[10px] flex-wrap pt-[2px]">
                        <label class="radio-pill inline-flex items-center gap-[8px] py-[9px] px-[16px] rounded-[10px] border border-adm-border-strong bg-adm-surface-subtle text-[0.88rem] font-semibold text-adm-text-secondary cursor-pointer [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] has-[input:checked]:bg-adm-primary-soft has-[input:checked]:border-adm-primary has-[input:checked]:text-adm-primary-dark">
                            <input type="radio" name="status" value="active" class="accent-adm-primary m-0" {{ old('status', $activity->status ?? 'active') === 'active' ? 'checked' : '' }}>
                            <span>Aktif</span>
                        </label>
                        <label class="radio-pill inline-flex items-center gap-[8px] py-[9px] px-[16px] rounded-[10px] border border-adm-border-strong bg-adm-surface-subtle text-[0.88rem] font-semibold text-adm-text-secondary cursor-pointer [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] has-[input:checked]:bg-adm-primary-soft has-[input:checked]:border-adm-primary has-[input:checked]:text-adm-primary-dark">
                            <input type="radio" name="status" value="inactive" class="accent-adm-primary m-0" {{ old('status', $activity->status ?? 'active') === 'inactive' ? 'checked' : '' }}>
                            <span>Tidak Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="adm-field adm-field-full">
                    <label for="activityDescription" class="adm-label">Deskripsi Singkat Kegiatan <span class="adm-required">*</span></label>
                    <textarea id="activityDescription" name="description" class="adm-textarea" rows="4"
                              placeholder="Penjelasan/paragraf pendek tentang kegiatan"
                              required>{{ old('description', $activity->description ?? '') }}</textarea>
                </div>

                <div class="adm-field">
                    <label for="activityImage" class="adm-label">
                        Gambar / Foto Kegiatan
                        @if(!isset($activity))<span class="adm-required">*</span>@endif
                    </label>
                    <div class="activity-upload-wrap">
                        <input type="file" id="activityImage" name="image" accept="image/*" class="hidden">
                        <div class="activity-image-preview {{ isset($activity) && $activity->image ? 'has-image' : '' }}" id="imagePreview">
                            @if(isset($activity) && $activity->image)
                                <img src="{{ asset('storage/' . $activity->image) }}" alt="Preview">
                                <button type="button" class="remove-image-btn" id="removeImageBtn" title="Hapus gambar">
                                    <i class="fas fa-times"></i>
                                </button>
                            @else
                                <span class="upload-badge"><i class="fas fa-cloud-arrow-up"></i></span>
                                <p>Klik untuk memilih gambar kegiatan</p>
                                <span class="adm-hint">Format JPG, PNG, WEBP (maks 2MB)</span>
                                <button type="button" class="remove-image-btn hidden" id="removeImageBtn" title="Hapus gambar">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                    @if(isset($activity))
                        <span class="adm-hint">Kosongkan jika tidak ingin mengubah gambar.</span>
                    @endif
                </div>

                <div class="adm-field">
                    <label for="featureField" class="adm-label">Fitur / Highlight Kegiatan</label>
                    <div class="feature-input flex gap-[8px]">
                        <input type="text" id="featureField" class="adm-input"
                               placeholder="Masukkan highlight (misal: Tur interaktif)">
                        <button type="button" class="adm-btn adm-btn-soft" id="addFeatureBtn" aria-label="Tambah highlight">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="feature-list flex flex-wrap gap-[8px] mt-[8px]" id="featureList">
                        @foreach($oldFeatures as $feat)
                            <div class="feature-item" data-feature="{{ $feat }}">
                                <span>{{ $feat }}</span>
                                <button type="button" class="remove-feature" onclick="removeFeatureItem(this)" aria-label="Hapus highlight">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="adm-form-footer">
                <a href="{{ route('admin.activities.index') }}" class="adm-btn adm-btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="adm-btn adm-btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i>
                    {{ isset($activity) ? 'Update Kegiatan' : 'Simpan Kegiatan' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imagePreview = document.getElementById('imagePreview');
            const activityImage = document.getElementById('activityImage');
            const removeImageBtn = document.getElementById('removeImageBtn');
            const featureField = document.getElementById('featureField');
            const addFeatureBtn = document.getElementById('addFeatureBtn');
            const featureList = document.getElementById('featureList');
            const featuresJson = document.getElementById('featuresJson');
            const activityForm = document.getElementById('activityForm');
            const activityType = document.getElementById('activityType');
            const activityStartDate = document.getElementById('activityStartDate');
            const activityEndDate = document.getElementById('activityEndDate');
            const startDateRequiredMark = document.getElementById('startDateRequiredMark');
            const endDateRequiredMark = document.getElementById('endDateRequiredMark');

            function syncDateRequirement() {
                if (!activityType || !activityStartDate) return;
                const isSpecial = activityType.value === 'special';
                activityStartDate.required = isSpecial;
                if (activityEndDate) {
                    activityEndDate.required = isSpecial;
                    activityEndDate.min = activityStartDate.value || '';
                }
                if (startDateRequiredMark) {
                    startDateRequiredMark.style.display = isSpecial ? '' : 'none';
                }
                if (endDateRequiredMark) {
                    endDateRequiredMark.style.display = isSpecial ? '' : 'none';
                }
            }

            if (activityStartDate && activityEndDate) {
                activityStartDate.addEventListener('change', function () {
                    activityEndDate.min = this.value || '';
                });
            }

            if (activityType) {
                activityType.addEventListener('change', syncDateRequirement);
                syncDateRequirement();
            }

            function resetImagePreview() {
                imagePreview.innerHTML = `
                    <span class="upload-badge"><i class="fas fa-cloud-arrow-up"></i></span>
                    <p>Klik untuk memilih gambar kegiatan</p>
                    <span class="adm-hint">Format JPG, PNG, WEBP (maks 2MB)</span>
                    <button type="button" class="remove-image-btn hidden" id="removeImageBtn" title="Hapus gambar">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                imagePreview.classList.remove('has-image');
                reattachRemoveBtn();
            }

            function reattachRemoveBtn() {
                const btn = document.getElementById('removeImageBtn');
                if (btn) {
                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        resetImagePreview();
                        activityImage.value = '';
                    });
                }
            }

            imagePreview.addEventListener('click', function () {
                activityImage.click();
            });

            if (removeImageBtn) {
                removeImageBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    resetImagePreview();
                    activityImage.value = '';
                });
            }

            activityImage.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) { resetImagePreview(); return; }

                if (file.size > 2 * 1024 * 1024) {
                    showNotification('Ukuran gambar tidak boleh lebih dari 2MB!', 'error');
                    resetImagePreview();
                    this.value = '';
                    return;
                }
                if (!file.type.startsWith('image/')) {
                    showNotification('File harus berupa gambar!', 'error');
                    resetImagePreview();
                    this.value = '';
                    return;
                }

                imagePreview.style.borderColor = '';
                const reader = new FileReader();
                reader.addEventListener('load', function () {
                    imagePreview.innerHTML = `
                        <img src="${this.result}" alt="Preview">
                        <button type="button" class="remove-image-btn" id="removeImageBtn" title="Hapus gambar">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    imagePreview.classList.add('has-image');
                    reattachRemoveBtn();
                });
                reader.readAsDataURL(file);
            });

            function getFeaturesFromDOM() {
                return Array.from(featureList.querySelectorAll('.feature-item'))
                    .map(el => el.getAttribute('data-feature'));
            }

            function updateFeaturesJson() {
                featuresJson.value = JSON.stringify(getFeaturesFromDOM());
            }

            function addFeature() {
                const text = featureField.value.trim();
                if (!text) return;

                const existing = getFeaturesFromDOM();
                if (existing.includes(text)) {
                    showNotification('Fitur sudah ada dalam daftar!', 'error');
                    return;
                }

                const item = document.createElement('div');
                item.className = 'feature-item';
                item.setAttribute('data-feature', text);

                const span = document.createElement('span');
                span.textContent = text;
                item.appendChild(span);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-feature';
                removeBtn.setAttribute('aria-label', 'Hapus highlight');
                removeBtn.addEventListener('click', function () {
                    window.removeFeatureItem(this);
                });

                const icon = document.createElement('i');
                icon.className = 'fas fa-times';
                removeBtn.appendChild(icon);

                item.appendChild(removeBtn);
                featureList.appendChild(item);

                featureField.value = '';
                updateFeaturesJson();
            }

            window.removeFeatureItem = function (btn) {
                btn.closest('.feature-item').remove();
                updateFeaturesJson();
            };

            addFeatureBtn.addEventListener('click', addFeature);
            featureField.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); addFeature(); }
            });
            updateFeaturesJson();

            activityForm.addEventListener('submit', function (e) {
                const hasNewFile = activityImage && activityImage.files && activityImage.files.length > 0;
                const hasPreviewImage = imagePreview && imagePreview.classList.contains('has-image');
                if (!hasNewFile && !hasPreviewImage) {
                    e.preventDefault();
                    showNotification('Gambar/foto kegiatan wajib diunggah!', 'error');
                    if (imagePreview) {
                        imagePreview.style.borderColor = '#DC2626';
                        imagePreview.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
            });

            function showNotification(message, type) {
                const existing = document.querySelector('.js-notif');
                if (existing) existing.remove();

                const notif = document.createElement('div');
                notif.className = `js-notif fixed top-[20px] right-[20px] z-[9999] text-white py-[13px] px-[18px] rounded-[12px] [box-shadow:0_10px_26px_rgba(0,0,0,0.18)] flex items-center gap-[10px] text-[0.88rem] font-semibold ${type === 'success' ? 'bg-[#166534]' : 'bg-[#B91C1C]'}`;
                notif.innerHTML = `<i class="fas fa-${type === 'success' ? 'circle-check' : 'circle-exclamation'}"></i><span>${message}</span>`;
                document.body.appendChild(notif);
                setTimeout(() => { notif.style.opacity = '0'; notif.style.transition = 'opacity 0.25s'; setTimeout(() => notif.remove(), 260); }, 3200);
            }
        });
    </script>
@endpush
