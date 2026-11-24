@extends('layouts.admin')
@section('title', 'Manajemen Profil - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_profile.css') }}">
@endpush

@section('content')
    {{-- Header di luar kotak putih --}}
    <div class="profile-header-outside">
        <h1><i class="fas fa-info-circle icon"></i>Manajemen Profil Museum</h1>
        <p>Kelola berbagai informasi profil museum melalui panel admin</p>
    </div>

    @if($errors->any())
        <div style="background:#fff3f3; border-left:4px solid #f44336; border-radius:8px; padding:14px 20px; margin-bottom:16px;">
            <div style="color:#f44336; font-weight:600; margin-bottom:6px;">
                <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan validasi:
            </div>
            <ul style="margin:0; padding-left:20px; color:#721c24;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-container">
        {{-- Tab navigasi --}}
        <div class="tabs">
            <button class="tab-button active" data-tab="history">
                <i class="fas fa-history"></i> Sejarah
            </button>
            <button class="tab-button" data-tab="vision">
                <i class="fas fa-eye"></i> Visi & Misi
            </button>
            <button class="tab-button" data-tab="structure">
                <i class="fas fa-sitemap"></i> Struktur Organisasi
            </button>
            <button class="tab-button" data-tab="location">
                <i class="fas fa-map-marker-alt"></i> Lokasi
            </button>
            <button class="tab-button" data-tab="achievement">
                <i class="fas fa-trophy"></i> Prestasi
            </button>
            <button class="tab-button" data-tab="partner">
                <i class="fas fa-handshake"></i> Mitra
            </button>
        </div>

        {{-- Konten tab --}}
        <div class="tab-content-container">

            {{-- ============ TAB SEJARAH ============ --}}
            <div id="history" class="tab-content active">
                <div class="tab-header">
                    <h2><i class="fas fa-history"></i> Sejarah Museum</h2>
                    <div class="tab-actions">
                        <button class="action-button list-button active"><i class="fas fa-list"></i> Daftar Sejarah</button>
                        <button class="action-button add-event-button"><i class="fas fa-plus-circle"></i> Tambah
                            Peristiwa</button>
                        <button class="action-button add-image-button"><i class="fas fa-image"></i> Tambah Gambar</button>
                    </div>
                </div>

                {{-- Form Tambah / Edit Peristiwa Sejarah --}}
                <div class="form-container event-form hidden">
                    <form id="history-event-form" action="{{ route('admin.profile.history.store') }}" method="POST"
                        data-default-action="{{ route('admin.profile.history.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="history-event-method" value="POST">
                        <div class="form-group">
                            <label for="history-year">Tahun Peristiwa</label>
                            <input type="number" id="history-year" name="year" placeholder="Contoh: 2010" min="1800"
                                max="{{ date('Y') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="history-title">Judul Peristiwa</label>
                            <input type="text" id="history-title" name="title" placeholder="Contoh: Ide Pendirian" required>
                        </div>
                        <div class="form-group">
                            <label for="history-description">Deskripsi Peristiwa</label>
                            <textarea id="history-description" name="description"
                                placeholder="Deskripsi lengkap peristiwa..." rows="4" required></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="history-save-btn-text">Simpan Peristiwa</span></button>
                        </div>
                    </form>
                </div>

                {{-- Form Tambah / Edit Gambar Sejarah --}}
                <div class="form-container image-form hidden">
                    <form id="history-image-form" action="{{ route('admin.profile.history-image.store') }}" method="POST"
                        enctype="multipart/form-data" data-default-action="{{ route('admin.profile.history-image.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="history-image-method" value="POST">
                        <div class="form-group">
                            <label for="history-image">Gambar/Foto Sejarah</label>
                            <input type="file" id="history-image" name="image" accept="image/*" required>
                            <div class="image-preview" id="history-image-preview">
                                <i class="fas fa-image"></i>
                                <p>Pratinjau gambar akan muncul di sini</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="history-caption">Keterangan Gambar</label>
                            <input type="text" id="history-caption" name="caption"
                                placeholder="Judul atau caption gambar (opsional)...">
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="history-image-save-text">Simpan Gambar</span></button>
                        </div>
                    </form>
                </div>

                {{-- Daftar Sejarah --}}
                <div class="list-container">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Judul Peristiwa</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($histories as $h)
                                    <tr>
                                        <td>{{ $h->year }}</td>
                                        <td>{{ $h->title }}</td>
                                        <td>{{ Str::limit($h->description, 100) }}</td>
                                        <td class="actions">
                                            <button type="button" class="edit-button edit-history-btn" title="Edit Peristiwa"
                                                data-id="{{ $h->id }}"
                                                data-year="{{ $h->year }}"
                                                data-title="{{ $h->title }}"
                                                data-description="{{ $h->description }}"
                                                data-update-url="{{ route('admin.profile.history.update', $h) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.history.destroy', $h) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('Hapus peristiwa ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center; padding:30px;">Belum ada data sejarah</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Galeri Gambar Sejarah --}}
                    <div class="history-gallery">
                        <h3>Galeri Foto Sejarah</h3>
                        <div class="gallery-grid" id="history-gallery-grid">
                            @forelse($historyImages as $img)
                                <div class="gallery-item">
                                    <div class="gallery-image">
                                        <img src="{{ asset('storage/' . $img->image) }}"
                                            alt="{{ $img->caption ?? 'Foto sejarah' }}">
                                        <div class="gallery-img-actions">
                                            <button type="button" class="edit-button edit-history-image-btn" title="Edit gambar"
                                                data-id="{{ $img->id }}"
                                                data-caption="{{ $img->caption }}"
                                                data-image-url="{{ asset('storage/' . $img->image) }}"
                                                data-update-url="{{ route('admin.profile.history-image.update', $img) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.history-image.destroy', $img) }}"
                                                method="POST" style="display:inline;"
                                                onsubmit="return confirm('Hapus gambar ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button" title="Hapus gambar"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="gallery-caption">{{ $img->caption ?? 'Tanpa keterangan' }}</div>
                                </div>
                            @empty
                                <p style="grid-column:1/-1; text-align:center; color:#666;">Belum ada foto sejarah</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ TAB VISI & MISI ============ --}}
            <div id="vision" class="tab-content">
                <div class="tab-header">
                    <h2><i class="fas fa-eye"></i> Visi & Misi Museum</h2>
                    <div class="tab-actions">
                        <button class="action-button list-button active"><i class="fas fa-list"></i> Lihat Visi
                            Misi</button>
                        <button class="action-button add-button"><i class="fas fa-pen-to-square"></i> Edit Visi
                            Misi</button>
                    </div>
                </div>

                {{-- Form Edit Visi Misi --}}
                <div class="form-container hidden">
                    <form id="vision-form" action="{{ route('admin.profile.vision.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="form-group">
                            <label for="vision-text">Visi Museum</label>
                            <textarea id="vision-text" name="vision" placeholder="Masukkan visi museum..." rows="3"
                                required>{{ $visionMission->vision ?? '' }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Misi Museum</label>
                            <div class="mission-list">
                                @if($visionMission && $visionMission->missions)
                                    @foreach($visionMission->missions as $i => $m)
                                        <div class="mission-item">
                                            <input type="text" name="missions[]" value="{{ $m }}" required>
                                            <button type="button" class="remove-mission"><i class="fas fa-times"></i></button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="mission-item">
                                        <input type="text" name="missions[]" placeholder="Misi 1" required>
                                        <button type="button" class="remove-mission"><i class="fas fa-times"></i></button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="add-mission-button">
                                <i class="fas fa-plus"></i> Tambah Misi
                            </button>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> Simpan Visi &
                                Misi</button>
                        </div>
                    </form>
                </div>

                {{-- Tampilan Visi Misi --}}
                <div class="list-container">
                    <div class="vision-container">
                        <div class="vision-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                                <h3 style="margin:0;">Visi Museum</h3>
                                <button type="button" class="edit-button edit-vision-btn" title="Edit Visi & Misi"
                                    style="width:34px; height:34px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; background:#e8f5e9; color:#2e7d32; border:none; cursor:pointer;">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                            <p>{{ $visionMission->vision ?? 'Belum ada visi yang ditetapkan.' }}</p>
                        </div>
                        <div class="mission-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                                <h3 style="margin:0;">Misi Museum</h3>
                                <button type="button" class="edit-button edit-vision-btn" title="Edit Visi & Misi"
                                    style="width:34px; height:34px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; background:#e8f5e9; color:#2e7d32; border:none; cursor:pointer;">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                            @if($visionMission && $visionMission->missions && count($visionMission->missions) > 0)
                                <ul>
                                    @foreach($visionMission->missions as $m)
                                        <li>{{ $m }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p>Belum ada misi yang ditetapkan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ TAB STRUKTUR ORGANISASI ============ --}}
            <div id="structure" class="tab-content">
                <div class="tab-header">
                    <h2><i class="fas fa-sitemap"></i> Struktur Organisasi</h2>
                    <div class="tab-actions">
                        <button class="action-button list-button active"><i class="fas fa-list"></i> Daftar Staf</button>
                        <button class="action-button add-member-button"><i class="fas fa-user-plus"></i> Tambah
                            Anggota</button>
                        <button class="action-button add-staff-button"><i class="fas fa-users"></i> Tambah Staff</button>
                    </div>
                </div>

                {{-- FORM ANGGOTA --}}
                <div class="form-container hidden" id="member-form-container">
                    <form id="member-form" action="{{ route('admin.profile.org.store') }}" method="POST"
                        enctype="multipart/form-data" data-default-action="{{ route('admin.profile.org.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="member-method" value="POST">
                        <input type="hidden" name="is_staff" value="0">
                        <div class="form-group">
                            <label for="staff-name">Nama Lengkap</label>
                            <input type="text" id="staff-name" name="name" placeholder="Contoh: Dr. Ahmad Syafii" required>
                        </div>
                        <div class="form-group">
                            <label for="staff-position">Jabatan</label>
                            <input type="text" id="staff-position" name="position_title"
                                placeholder="Contoh: Direktur Utama" required>
                        </div>
                        <div class="form-group">
                            <label for="staff-rank">Kedudukan (angka)</label>
                            <input type="number" id="staff-rank" name="position_number" placeholder="Contoh: 1" min="1"
                                step="1" required>
                        </div>
                        <div class="form-group">
                            <label for="staff-photo">Foto Profil</label>
                            <input type="file" id="staff-photo" name="photo" accept="image/*">
                            <div class="image-preview" id="staff-photo-preview">
                                <i class="fas fa-image"></i>
                                <p>Pratinjau foto akan muncul di sini</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="staff-details">Detail Tambahan</label>
                            <textarea id="staff-details" name="details" placeholder="Pendidikan, tahun bergabung, dll..."
                                rows="3"></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="member-save-btn-text">Simpan Anggota</span></button>
                        </div>
                    </form>
                </div>

                {{-- FORM STAFF --}}
                <div class="form-container hidden" id="staff-form-container">
                    <form id="staff-form" action="{{ route('admin.profile.org.store') }}" method="POST"
                        data-default-action="{{ route('admin.profile.org.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="staff-method" value="POST">
                        <input type="hidden" name="is_staff" value="1">
                        <div class="form-group">
                            <label for="division-name">Divisi & Jumlah Staf</label>
                            <div class="division-input">
                                <input type="text" id="division-name" name="staff_division" placeholder="Nama Divisi"
                                    required>
                                <input type="number" id="division-staff" name="staff_count" placeholder="Jumlah Staf"
                                    min="1" step="1" required>
                            </div>
                            <div class="division-list">
                                @foreach($orgMembers->where('is_staff', true) as $staff)
                                    <div class="division-item">
                                        <span>{{ $staff->staff_division }} - {{ $staff->staff_count }} staff</span>
                                        <div style="display:inline-flex; gap:6px; align-items:center;">
                                            <button type="button" class="edit-button edit-staff-btn" title="Edit Staf Divisi"
                                                data-id="{{ $staff->id }}"
                                                data-division="{{ $staff->staff_division }}"
                                                data-count="{{ $staff->staff_count }}"
                                                data-update-url="{{ route('admin.profile.org.update', $staff) }}"
                                                style="width:28px; height:28px; border-radius:6px; background:#e8f5e9; color:#2e7d32; border:none; cursor:pointer; display:inline-flex; align-items:center; justify-content:center;">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.org.destroy', $staff) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus divisi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button" title="Hapus Divisi" style="width:28px; height:28px; border-radius:6px;"><i class="fas fa-times"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="staff-save-btn-text">Simpan Staff</span></button>
                        </div>
                    </form>
                </div>

                {{-- Daftar Struktur --}}
                <div class="list-container">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Kedudukan</th>
                                    <th>Detail</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orgMembers->where('is_staff', false) as $m)
                                    <tr>
                                        <td>
                                            <div class="avatar">
                                                @if($m->photo)
                                                    <img src="{{ asset('storage/' . $m->photo) }}" alt="{{ $m->name }}">
                                                @else
                                                    <img src="https://via.placeholder.com/50?text={{ strtoupper(substr($m->name ?? 'NA', 0, 2)) }}"
                                                        alt="{{ $m->name }}">
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $m->name }}</td>
                                        <td>{{ $m->position_title }}</td>
                                        <td>ke {{ $m->position_number }}</td>
                                        <td>{{ $m->details ?? '-' }}</td>
                                        <td class="actions">
                                            <button type="button" class="edit-button edit-member-btn" title="Edit Anggota"
                                                data-id="{{ $m->id }}"
                                                data-name="{{ $m->name }}"
                                                data-position-title="{{ $m->position_title }}"
                                                data-position-number="{{ $m->position_number }}"
                                                data-details="{{ $m->details }}"
                                                data-photo-url="{{ $m->photo ? asset('storage/' . $m->photo) : '' }}"
                                                data-update-url="{{ route('admin.profile.org.update', $m) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.org.destroy', $m) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('Hapus anggota ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align:center; padding:30px;">Belum ada anggota</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="division-summary">
                        <h3>Jumlah Staf per Divisi</h3>
                        @if($orgMembers->where('is_staff', true)->count() > 0)
                            <ul>
                                @foreach($orgMembers->where('is_staff', true) as $staff)
                                    <li style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                        <span>{{ $staff->staff_division }} - {{ $staff->staff_count }} staff</span>
                                        <button type="button" class="edit-button edit-staff-btn" title="Edit Staf Divisi"
                                            data-id="{{ $staff->id }}"
                                            data-division="{{ $staff->staff_division }}"
                                            data-count="{{ $staff->staff_count }}"
                                            data-update-url="{{ route('admin.profile.org.update', $staff) }}"
                                            style="width:26px; height:26px; border-radius:6px; background:#e8f5e9; color:#2e7d32; border:none; cursor:pointer; display:inline-flex; align-items:center; justify-content:center;">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p>Belum ada data divisi.</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ============ TAB LOKASI ============ --}}
            <div id="location" class="tab-content">
                <div class="tab-header">
                    <h2><i class="fas fa-map-marker-alt"></i> Lokasi Museum</h2>
                    <div class="tab-actions">
                        <button class="action-button list-button active"><i class="fas fa-list"></i> Daftar Lokasi</button>
                        <button class="action-button add-button"><i class="fas fa-plus-circle"></i> Tambah Lokasi</button>
                    </div>
                </div>

                <div class="form-container hidden">
                    <form id="location-form" action="{{ route('admin.profile.location.store') }}" method="POST"
                        data-default-action="{{ route('admin.profile.location.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="location-method" value="POST">
                        <div class="form-group">
                            <label for="location-name">Nama Lokasi</label>
                            <input type="text" id="location-name" name="name" placeholder="Contoh: Musperin 1" required>
                        </div>
                        <div class="form-group">
                            <label for="location-address">Alamat Lengkap</label>
                            <textarea id="location-address" name="address" placeholder="Alamat lengkap lokasi museum..."
                                rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="location-hours">Jam Operasional</label>
                            <input type="text" id="location-hours" name="operating_hours"
                                placeholder="Contoh: 08:00 - 17:00 (Senin-Minggu)" required>
                        </div>
                        <div class="form-group">
                            <label for="location-phone">Nomor Telepon</label>
                            <input type="tel" id="location-phone" name="phone" placeholder="Contoh: (061) 1234567" required>
                        </div>
                        <div class="form-group">
                            <label>Fasilitas Lokasi</label>
                            <div class="facility-list" id="location-facilities-list">
                                <div class="facility-item">
                                    <input type="text" name="facilities[]" placeholder="Contoh: Ruang Pamer Utama">
                                    <button type="button" class="remove-facility"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <button type="button" class="add-facility-button">
                                <i class="fas fa-plus"></i> Tambah Fasilitas
                            </button>
                        </div>
                        <div class="form-group">
                            <label for="location-map">Link Peta/Embed Google Maps</label>
                            <textarea id="location-map" name="map_embed" placeholder="Link embed Google Maps (https://www.google.com/maps/embed?...) atau kode iframe"
                                rows="2"></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="location-save-btn-text">Simpan Lokasi</span></button>
                        </div>
                    </form>
                </div>

                <div class="list-container">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nama Lokasi</th>
                                    <th>Alamat</th>
                                    <th>Jam Operasional</th>
                                    <th>Telepon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $loc)
                                    <tr>
                                        <td>{{ $loc->name }}</td>
                                        <td>{{ $loc->address }}</td>
                                        <td>{{ $loc->operating_hours }}</td>
                                        <td>{{ $loc->phone }}</td>
                                        <td class="actions">
                                            <button type="button" class="edit-button edit-location-btn" title="Edit Lokasi"
                                                data-id="{{ $loc->id }}"
                                                data-name="{{ $loc->name }}"
                                                data-address="{{ $loc->address }}"
                                                data-operating-hours="{{ $loc->operating_hours }}"
                                                data-phone="{{ $loc->phone }}"
                                                data-facilities="{{ json_encode($loc->facilities ?? []) }}"
                                                data-map-embed="{{ $loc->map_embed }}"
                                                data-update-url="{{ route('admin.profile.location.update', $loc) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.location.destroy', $loc) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('Hapus lokasi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:30px;">Belum ada lokasi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($locations->count() > 0)
                        <div class="location-details">
                            @foreach($locations as $loc)
                                <div class="location-card">
                                    <h3>{{ $loc->name }}</h3>
                                    <p><strong>Alamat:</strong> {{ $loc->address }}</p>
                                    <p><strong>Jam Operasional:</strong> {{ $loc->operating_hours }}</p>
                                    <p><strong>Telepon:</strong> {{ $loc->phone }}</p>
                                    <div class="map-preview">
                                        @php($locMapUrl = \App\Models\ProfileLocation::extractMapEmbedUrl($loc->map_embed ?? null))
                                        @if($locMapUrl)
                                            <iframe src="{{ $locMapUrl }}" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        @else
                                            <div class="map-placeholder">
                                                <i class="fas fa-map-marked-alt"></i>
                                                <p>Belum ada peta</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- ============ TAB PRESTASI ============ --}}
            <div id="achievement" class="tab-content">
                <div class="tab-header">
                    <h2><i class="fas fa-trophy"></i> Prestasi & Penghargaan</h2>
                    <div class="tab-actions">
                        <button class="action-button list-button active"><i class="fas fa-list"></i> Daftar
                            Prestasi</button>
                        <button class="action-button add-button"><i class="fas fa-plus-circle"></i> Tambah Prestasi</button>
                    </div>
                </div>

                <div class="form-container hidden">
                    <form id="achievement-form" action="{{ route('admin.profile.achievement.store') }}" method="POST"
                        enctype="multipart/form-data" data-default-action="{{ route('admin.profile.achievement.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="achievement-method" value="POST">
                        <div class="form-group">
                            <label for="achievement-year">Tahun Penghargaan</label>
                            <input type="number" id="achievement-year" name="year" placeholder="Contoh: 2020" min="1800"
                                max="{{ date('Y') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="achievement-title">Judul Penghargaan</label>
                            <input type="text" id="achievement-title" name="title"
                                placeholder="Contoh: Museum Terbaik Sumatera Utara" required>
                        </div>
                        <div class="form-group">
                            <label for="achievement-description">Deskripsi Singkat</label>
                            <textarea id="achievement-description" name="description" placeholder="Deskripsi penghargaan..."
                                rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="achievement-image">Gambar/Foto Penghargaan</label>
                            <input type="file" id="achievement-image" name="image" accept="image/*">
                            <div class="image-preview" id="achievement-image-preview">
                                <i class="fas fa-image"></i>
                                <p>Pratinjau gambar akan muncul di sini</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="achievement-category">Kategori/Badge</label>
                            <div class="category-input-container">
                                <input type="text" id="achievement-category" name="category" list="category-datalist"
                                    placeholder="Ketik atau pilih kategori">
                                <datalist id="category-datalist">
                                    <option value="Tata Kelola">
                                    <option value="Inovasi Teknologi">
                                    <option value="ISO">
                                    <option value="Pendidikan">
                                    <option value="Pelayanan">
                                </datalist>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="achievement-save-btn-text">Simpan Prestasi</span></button>
                        </div>
                    </form>
                </div>

                <div class="list-container">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Penghargaan</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($achievements as $a)
                                    <tr>
                                        <td>{{ $a->year }}</td>
                                        <td>{{ $a->title }}</td>
                                        <td>
                                            @if($a->category)
                                                <span class="badge">{{ $a->category }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($a->description, 80) }}</td>
                                        <td class="actions">
                                            <button type="button" class="edit-button edit-achievement-btn" title="Edit Prestasi"
                                                data-id="{{ $a->id }}"
                                                data-year="{{ $a->year }}"
                                                data-title="{{ $a->title }}"
                                                data-category="{{ $a->category }}"
                                                data-description="{{ $a->description }}"
                                                data-image-url="{{ Str::startsWith((string) $a->image, ['http://', 'https://']) ? $a->image : ($a->image ? asset('storage/' . $a->image) : '') }}"
                                                data-update-url="{{ route('admin.profile.achievement.update', $a) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.achievement.destroy', $a) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('Hapus prestasi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:30px;">Belum ada prestasi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ============ TAB MITRA ============ --}}
            <div id="partner" class="tab-content">
                <div class="tab-header">
                    <h2><i class="fas fa-handshake"></i> Mitra Museum</h2>
                    <div class="tab-actions">
                        <button class="action-button list-button active"><i class="fas fa-list"></i> Daftar Mitra</button>
                        <button class="action-button add-button"><i class="fas fa-plus-circle"></i> Tambah Mitra</button>
                    </div>
                </div>

                <div class="form-container hidden">
                    <form id="partner-form" action="{{ route('admin.profile.partner.store') }}" method="POST"
                        enctype="multipart/form-data" data-default-action="{{ route('admin.profile.partner.store') }}">
                        @csrf
                        <input type="hidden" name="_method" id="partner-method" value="POST">
                        <div class="form-group">
                            <label for="partner-logo">Logo Mitra</label>
                            <input type="file" id="partner-logo" name="logo" accept="image/*" required>
                            <div class="image-preview" id="partner-logo-preview">
                                <i class="fas fa-image"></i>
                                <p>Pratinjau logo akan muncul di sini</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="partner-name">Nama Instansi/Mitra</label>
                            <input type="text" id="partner-name" name="name" placeholder="Contoh: Kemendikbud" required>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="cancel-button"><i class="fas fa-times-circle"></i> Batal</button>
                            <button type="submit" class="save-button"><i class="fas fa-save"></i> <span id="partner-save-btn-text">Simpan Mitra</span></button>
                        </div>
                    </form>
                </div>

                <div class="list-container">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Logo</th>
                                    <th>Nama Mitra</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($partners as $p)
                                    <tr>
                                        <td>
                                            <div class="logo-preview">
                                                <img src="{{ asset('storage/' . $p->logo) }}" alt="{{ $p->name }}">
                                            </div>
                                        </td>
                                        <td>{{ $p->name }}</td>
                                        <td class="actions">
                                            <button type="button" class="edit-button edit-partner-btn" title="Edit Mitra"
                                                data-id="{{ $p->id }}"
                                                data-name="{{ $p->name }}"
                                                data-logo-url="{{ $p->logo ? asset('storage/' . $p->logo) : '' }}"
                                                data-update-url="{{ route('admin.profile.partner.update', $p) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.profile.partner.destroy', $p) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('Hapus mitra ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="delete-button"><i
                                                        class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align:center; padding:30px;">Belum ada mitra</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin/add_profile.js') }}"></script>
@endpush