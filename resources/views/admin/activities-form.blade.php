@extends('layouts.admin')
@section('title', (isset($activity) ? 'Edit' : 'Tambah') . ' Kegiatan - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_activity.css') }}">
@endpush

@section('content')
    @php
        // Decode fitur dari JSON (kalau kolom features disimpan sebagai JSON)
        $existingFeatures = [];
        if (isset($activity) && $activity->features) {
            $existingFeatures = is_array($activity->features)
                ? $activity->features
                : json_decode($activity->features, true) ?? [];
        }
        // Nilai old() untuk fitur (form mengirim features_json)
        $oldFeatures = old('features_json')
            ? (json_decode(old('features_json'), true) ?: [])
            : old('features', $existingFeatures);
        if (!is_array($oldFeatures)) {
            $oldFeatures = $existingFeatures;
        }
    @endphp

    <div class="main-content">

        {{-- Judul utama di luar kotak putih --}}
        <div class="main-title">
            <h1><i class="fas fa-calendar-alt"></i> Manajemen Kegiatan</h1>
            <div class="green-line"></div>
        </div>

        {{-- Header dengan tombol navigasi --}}
        <div class="header">
            <div class="page-switcher">
                <a href="{{ route('admin.activities.index') }}" class="page-btn" style="text-decoration:none;">
                    <i class="fas fa-list"></i> Daftar Aktivitas
                </a>
                <a href="{{ route('admin.activities.create') }}" class="page-btn active" style="text-decoration:none;">
                    <i class="fas fa-{{ isset($activity) ? 'edit' : 'plus' }}"></i>
                    {{ isset($activity) ? 'Edit Aktivitas' : 'Tambah Aktivitas' }}
                </a>
            </div>
        </div>

        {{-- Halaman Form --}}
        <div class="page-container active" id="addPage">
            <h2>
                <i class="fas fa-{{ isset($activity) ? 'edit' : 'plus-circle' }}"></i>
                {{ isset($activity) ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru' }}
            </h2>

            {{-- Error Display --}}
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

            <form id="activityForm" enctype="multipart/form-data"
                action="{{ isset($activity) ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
                method="POST">
                @csrf
                @if(isset($activity)) @method('PUT') @endif

                {{-- Hidden input untuk fitur (akan diisi JS sebelum submit) --}}
                <input type="hidden" name="features_json" id="featuresJson" value="{{ json_encode($oldFeatures) }}">

                <div class="form-grid">

                    {{-- ===== KOLOM KIRI ===== --}}
                    <div class="form-column">

                        {{-- Jenis Kegiatan --}}
                        <div class="form-group">
                            <label for="activityType">Jenis Kegiatan <span class="required">*</span></label>
                            <select id="activityType" name="type" required>
                                <option value="">Pilih Jenis Kegiatan</option>
                                <option value="special" {{ old('type', $activity->type ?? '') === 'special' ? 'selected' : '' }}>
                                    Acara Khusus (Temporary)
                                </option>
                                <option value="permanent" {{ old('type', $activity->type ?? '') === 'permanent' ? 'selected' : '' }}>
                                    Pameran Tetap (Permanent)
                                </option>
                            </select>
                        </div>

                        {{-- Judul Kegiatan --}}
                        <div class="form-group">
                            <label for="activityTitle">Judul Kegiatan <span class="required">*</span></label>
                            <input type="text" id="activityTitle" name="name"
                                placeholder="Contoh: 'Pameran Sejarah Perkebunan'"
                                value="{{ old('name', $activity->name ?? '') }}" required>
                        </div>

                        {{-- Gambar/Foto Kegiatan --}}
                        <div class="form-group">
                            <label for="activityImage">
                                Gambar/Foto Kegiatan
                                @if(!isset($activity))<span class="required">*</span>@endif
                            </label>
                            <div class="image-upload-container">
                                <input type="file" id="activityImage" name="image" accept="image/*">
                                <div class="image-preview {{ isset($activity) && $activity->image ? 'has-image' : '' }}"
                                    id="imagePreview">
                                    @if(isset($activity) && $activity->image)
                                        <img src="{{ asset('storage/' . $activity->image) }}" alt="Preview">
                                        <div class="remove-image-btn" id="removeImageBtn">
                                            <i class="fas fa-times"></i>
                                        </div>
                                    @else
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <p>Klik untuk memilih gambar</p>
                                        <div class="remove-image-btn" id="removeImageBtn" style="display:none;">
                                            <i class="fas fa-times"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if(isset($activity))
                                <small style="color:#666; font-style:italic;">Kosongkan jika tidak ingin mengubah
                                    gambar.</small>
                            @endif
                        </div>

                        {{-- Tanggal Mulai --}}
                        <div class="form-group">
                            <label for="activityStartDate">Tanggal Mulai <span class="required" id="startDateRequiredMark" style="{{ old('type', $activity->type ?? '') === 'permanent' ? 'display:none;' : '' }}">*</span></label>
                            <input type="date" id="activityStartDate" name="start_date"
                                value="{{ old('start_date', isset($activity) && $activity->start_date ? \Carbon\Carbon::parse($activity->start_date)->format('Y-m-d') : '') }}"
                                {{ old('type', $activity->type ?? '') === 'special' ? 'required' : '' }}>
                        </div>

                        {{-- Tanggal Berakhir --}}
                        <div class="form-group">
                            <label for="activityEndDate">Tanggal Berakhir</label>
                            <input type="date" id="activityEndDate" name="end_date"
                                value="{{ old('end_date', isset($activity) && $activity->end_date ? \Carbon\Carbon::parse($activity->end_date)->format('Y-m-d') : '') }}">
                        </div>

                        {{-- Jam Operasional --}}
                        <div class="form-group">
                            <label for="activityTime">Jam Operasional <span class="required">*</span></label>
                            <input type="text" id="activityTime" name="time" placeholder="Contoh: 09:00 - 17:00 WIB"
                                value="{{ old('time', $activity->time ?? '') }}" required>
                        </div>

                    </div>{{-- END KOLOM KIRI --}}

                    {{-- ===== KOLOM KANAN ===== --}}
                    <div class="form-column">

                        {{-- Harga Tiket --}}
                        <div class="form-group">
                            <label for="activityPrice">Harga Tiket / Biaya</label>
                            <input type="text" id="activityPrice" name="price" placeholder="Contoh: 150.000 atau 0 (Gratis)"
                                value="{{ old('price', isset($activity) && $activity->price ? number_format($activity->price, 0, ',', '.') : '') }}">
                        </div>

                        {{-- Deskripsi --}}
                        <div class="form-group">
                            <label for="activityDescription">Deskripsi Singkat Kegiatan <span
                                    class="required">*</span></label>
                            <textarea id="activityDescription" name="description" rows="4"
                                placeholder="Penjelasan/paragraf pendek tentang kegiatan"
                                required>{{ old('description', $activity->description ?? '') }}</textarea>
                        </div>

                        {{-- Fitur/Highlight --}}
                        <div class="form-group">
                            <label for="featureField">Fitur/Highlight Kegiatan</label>
                            <div class="features-container">
                                <div class="feature-input">
                                    <input type="text" id="featureField" class="feature-field"
                                        placeholder="Masukkan fitur (misal: Tur interaktif)">
                                    <button type="button" class="add-feature-btn" id="addFeatureBtn">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <div class="feature-list" id="featureList">
                                    {{-- Fitur lama (dari DB atau old input) --}}
                                    @foreach($oldFeatures as $feat)
                                        <div class="feature-item" data-feature="{{ $feat }}">
                                            {{ $feat }}
                                            <button type="button" class="remove-feature" onclick="removeFeatureItem(this)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Kontak --}}
                        <div class="form-group">
                            <label for="activityContact">Kontak yang Dapat Dihubungi <span class="required">*</span></label>
                            <input type="text" id="activityContact" name="contact" placeholder="Contoh: +62 822-8723-3036"
                                value="{{ old('contact', $activity->contact ?? '') }}" required>
                        </div>

                        {{-- Status Kegiatan --}}
                        <div class="form-group">
                            <label>Status Kegiatan</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="status" value="active" {{ old('status', $activity->status ?? 'active') === 'active' ? 'checked' : '' }}>
                                    <span class="radio-custom"></span>
                                    Aktif
                                </label>
                                <label>
                                    <input type="radio" name="status" value="inactive" {{ old('status', $activity->status ?? 'active') === 'inactive' ? 'checked' : '' }}>
                                    <span class="radio-custom"></span>
                                    Tidak Aktif
                                </label>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="form-actions">
                            <a href="{{ route('admin.activities.index') }}" class="reset-btn" style="text-decoration:none;">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="submit-btn" id="submitBtn">
                                <i class="fas fa-save"></i>
                                {{ isset($activity) ? 'Update Kegiatan' : 'Simpan Kegiatan' }}
                            </button>
                        </div>

                    </div>{{-- END KOLOM KANAN --}}
                </div>
            </form>
        </div>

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
            const priceInput = document.getElementById('activityPrice');
            const activityForm = document.getElementById('activityForm');
            const activityType = document.getElementById('activityType');
            const activityStartDate = document.getElementById('activityStartDate');
            const startDateRequiredMark = document.getElementById('startDateRequiredMark');

            function syncDateRequirement() {
                if (!activityType || !activityStartDate) return;
                const isSpecial = activityType.value === 'special';
                activityStartDate.required = isSpecial;
                if (startDateRequiredMark) {
                    startDateRequiredMark.style.display = isSpecial ? '' : 'none';
                }
            }

            if (activityType) {
                activityType.addEventListener('change', syncDateRequirement);
                syncDateRequirement();
            }

            // ===== IMAGE PREVIEW =====

            function resetImagePreview() {
                imagePreview.innerHTML = `
                <i class="fas fa-cloud-upload-alt upload-icon"></i>
                <p>Klik untuk memilih gambar</p>
                <div class="remove-image-btn" id="removeImageBtn" style="display:none;">
                    <i class="fas fa-times"></i>
                </div>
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

            // Klik preview area → trigger file input
            imagePreview.addEventListener('click', function () {
                activityImage.click();
            });

            // Tombol hapus gambar (initial attach)
            if (removeImageBtn) {
                removeImageBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    resetImagePreview();
                    activityImage.value = '';
                });
            }

            // Saat file dipilih → tampilkan preview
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
                    <div class="remove-image-btn" id="removeImageBtn">
                        <i class="fas fa-times"></i>
                    </div>
                `;
                    imagePreview.classList.add('has-image');
                    reattachRemoveBtn();
                });
                reader.readAsDataURL(file);
            });

            // ===== FEATURE LIST =====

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
                item.appendChild(document.createTextNode(text + ' '));

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-feature';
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

            // Fungsi hapus fitur (global supaya bisa dipanggil dari onclick)
            window.removeFeatureItem = function (btn) {
                btn.closest('.feature-item').remove();
                updateFeaturesJson();
            };

            addFeatureBtn.addEventListener('click', addFeature);
            featureField.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); addFeature(); }
            });

            // Inisialisasi featuresJson dari fitur yang sudah ada di DOM
            updateFeaturesJson();

            // ===== FORMAT HARGA =====
            priceInput.addEventListener('input', function () {
                let val = this.value.replace(/[^0-9]/g, '');
                if (val) {
                    this.value = parseInt(val).toLocaleString('id-ID');
                }
            });

            // Sebelum submit: validasi gambar wajib & hapus format ribuan dari harga
            activityForm.addEventListener('submit', function (e) {
                const hasNewFile = activityImage && activityImage.files && activityImage.files.length > 0;
                const hasPreviewImage = imagePreview && imagePreview.classList.contains('has-image');
                if (!hasNewFile && !hasPreviewImage) {
                    e.preventDefault();
                    showNotification('Gambar/foto kegiatan wajib diunggah!', 'error');
                    if (imagePreview) {
                        imagePreview.style.borderColor = '#f44336';
                        imagePreview.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
                priceInput.value = priceInput.value.replace(/[^0-9]/g, '');
            });

            // ===== NOTIFICATION =====
            function showNotification(message, type) {
                const existing = document.querySelector('.js-notif');
                if (existing) existing.remove();

                const notif = document.createElement('div');
                notif.className = 'js-notif';
                notif.style.cssText = `
                position:fixed; top:20px; right:20px;
                background:${type === 'success' ? '#4CAF50' : '#f44336'};
                color:#fff; padding:15px 20px; border-radius:8px;
                box-shadow:0 4px 12px rgba(0,0,0,.15); z-index:1000;
                display:flex; align-items:center; gap:10px;
                font-weight:500; max-width:400px;
                transform:translateX(400px); transition:all .3s ease;
            `;
                notif.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i><span>${message}</span>`;
                document.body.appendChild(notif);

                setTimeout(() => { notif.style.transform = 'translateX(0)'; }, 10);
                setTimeout(() => {
                    notif.style.transform = 'translateX(400px)';
                    setTimeout(() => notif.remove(), 300);
                }, 3000);
            }

            // Auto-hide flash dari server
            const flashNotif = document.getElementById('flashNotif');
            if (flashNotif) {
                setTimeout(() => {
                    flashNotif.style.transform = 'translateX(400px)';
                    setTimeout(() => flashNotif.remove(), 300);
                }, 3000);
            }
        });
    </script>
@endpush
