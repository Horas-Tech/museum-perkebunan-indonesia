@extends('layouts.admin')
@section('title', 'Manajemen Kegiatan — Admin Musperin')
@section('breadcrumb', 'Kegiatan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_activity.css') }}">
@endpush

@section('content')
    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-calendar-days"></i></span>
            <div>
                <h1 class="adm-page-title">Manajemen Kegiatan</h1>
                <p class="adm-page-subtitle">Atur jadwal pameran tetap, acara khusus, harga tiket, dan highlight program museum.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.activities.index') }}" class="adm-switch-btn active">
                <i class="fas fa-list"></i> Daftar Aktivitas
            </a>
            <a href="{{ route('admin.activities.create') }}" class="adm-switch-btn">
                <i class="fas fa-plus"></i> Tambah Aktivitas
            </a>
        </div>
    </div>

    <div class="adm-card" id="listPage">
        <div class="adm-toolbar">
            <form method="GET" action="{{ route('admin.activities.index') }}" class="adm-search-form">
                <div class="adm-search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul kegiatan...">
                </div>
                <button type="submit" class="adm-btn adm-btn-soft adm-btn-sm">Cari</button>
                <a href="{{ route('admin.activities.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">
                    <i class="fas fa-rotate-right"></i> Refresh
                </a>
            </form>

            <span class="adm-card-meta">Total {{ $activities->total() }} kegiatan</span>
        </div>

        <div class="adm-table-wrap">
            <table id="activityTable" class="adm-table">
                <thead>
                    <tr>
                        <th style="width:52px;">No</th>
                        <th>Kegiatan</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Harga</th>
                        <th style="width:120px; text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="activityTableBody">
                    @forelse($activities as $index => $activity)
                        <tr>
                            <td class="adm-tabular" style="color: var(--adm-text-muted);">{{ $activities->firstItem() + $index }}.</td>
                            <td>
                                <div class="adm-cell-media">
                                    @if($activity->image)
                                        <img src="{{ asset('storage/' . $activity->image) }}" alt="{{ $activity->name }}" class="adm-thumb" loading="lazy">
                                    @else
                                        <span class="adm-thumb-placeholder" aria-hidden="true"><i class="fas fa-calendar-day"></i></span>
                                    @endif
                                    <div>
                                        <div class="adm-cell-title">{{ $activity->name }}</div>
                                        @if($activity->status === 'inactive')
                                            <div class="adm-cell-sub"><span class="adm-badge adm-badge-neutral" style="padding:2px 7px; font-size:0.7rem;">Tidak Aktif</span></div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($activity->type === 'special')
                                    <span class="adm-badge adm-badge-gold">Acara Khusus</span>
                                @else
                                    <span class="adm-badge adm-badge-green">Pameran Tetap</span>
                                @endif
                            </td>
                            <td class="adm-tabular" style="white-space: nowrap; color: var(--adm-text-secondary);">
                                @php
                                    $start = $activity->start_date?->format('d/m/Y');
                                    $end = $activity->end_date?->format('d/m/Y');
                                @endphp
                                {{ $start }}@if($end) s.d. {{ $end }}@endif
                            </td>
                            <td style="white-space: nowrap; color: var(--adm-text-muted);">{{ $activity->time ?? '-' }}</td>
                            <td class="adm-tabular" style="white-space: nowrap;">
                                @if(!$activity->price || $activity->price == 0)
                                    <span class="adm-badge adm-badge-green">Gratis</span>
                                @else
                                    <span style="font-weight:600; color:var(--adm-text);">Rp {{ number_format($activity->price, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div class="adm-actions">
                                    <a href="{{ route('admin.activities.edit', $activity) }}"
                                       class="adm-icon-btn adm-icon-btn-edit" title="Edit Kegiatan">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST"
                                          style="display:inline;" onsubmit="return confirm('Yakin hapus kegiatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="adm-icon-btn adm-icon-btn-delete" title="Hapus Kegiatan">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="adm-empty-state">
                                    <div class="adm-empty-icon"><i class="fas fa-calendar-xmark"></i></div>
                                    <p class="adm-empty-title">
                                        @if(request('search'))
                                            Tidak ada kegiatan yang cocok dengan "{{ request('search') }}"
                                        @else
                                            Belum ada kegiatan terdaftar
                                        @endif
                                    </p>
                                    <p class="adm-empty-text">Klik tombol "Tambah Aktivitas" untuk menambahkan jadwal baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.pagination', ['paginator' => $activities, 'label' => 'kegiatan'])
    </div>
@endsection
