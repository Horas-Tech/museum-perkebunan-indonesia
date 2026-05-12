@extends('layouts.admin')
@section('title', 'Manajemen Kegiatan - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_activity.css') }}">
@endpush

@section('content')
    @php
        // Format tanggal dd/mm/yyyy seperti statis
        function fmtDate($d)
        {
            return $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : null;
        }
    @endphp

    <div class="main-content">

        {{-- Judul utama di luar kotak putih --}}
        <div class="main-title">
            <h1><i class="fas fa-calendar-alt"></i> Manajemen Kegiatan</h1>
            <div class="green-line"></div>
        </div>

        {{-- Header dengan tombol navigasi di dalam kotak putih --}}
        <div class="header">
            <div class="page-switcher">
                <a href="{{ route('admin.activities.index') }}" class="page-btn active" style="text-decoration:none;">
                    <i class="fas fa-list"></i> Daftar Aktivitas
                </a>
                <a href="{{ route('admin.activities.create') }}" class="page-btn" style="text-decoration:none;">
                    <i class="fas fa-plus"></i> Tambah Aktivitas
                </a>
            </div>
        </div>

        {{-- Halaman Daftar Aktivitas --}}
        <div class="page-container active" id="listPage">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> Daftar Kegiatan</h2>
                <div class="table-controls">
                    <form method="GET" action="{{ route('admin.activities.index') }}" class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                            placeholder="Cari kegiatan...">
                    </form>
                    <a href="{{ route('admin.activities.index') }}" class="refresh-btn" style="text-decoration:none;">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </a>
                </div>
            </div>

            <div class="table-container">
                <table id="activityTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Kegiatan</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="activityTableBody">
                        @forelse($activities as $index => $activity)
                            <tr>
                                <td>{{ $activities->firstItem() + $index }}.</td>
                                <td>{{ $activity->name }}</td>
                                <td>{{ $activity->type === 'temporary' ? 'Acara Khusus' : 'Pameran Tetap' }}</td>
                                <td>
                                    @php
                                        $start = fmtDate($activity->start_date);
                                        $end = fmtDate($activity->end_date);
                                    @endphp
                                    {{ $start }}@if($end) s.d. {{ $end }}@endif
                                </td>
                                <td>{{ $activity->time ?? '-' }}</td>
                                <td>
                                    @if(!$activity->price || $activity->price == 0)
                                        Gratis
                                    @else
                                        Rp {{ number_format($activity->price, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.activities.edit', $activity) }}" class="action-btn edit-btn"
                                            style="text-decoration:none;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST"
                                            style="display:inline;" onsubmit="return confirm('Yakin hapus kegiatan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding:40px; color:#888;">
                                    <i class="fas fa-calendar-times"
                                        style="font-size:3rem; margin-bottom:15px; display:block;"></i>
                                    <p style="font-size:1.1rem; margin:0;">
                                        @if(request('search'))
                                            Tidak ada kegiatan yang cocok dengan "{{ request('search') }}"
                                        @else
                                            Tidak ada kegiatan ditemukan
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Table Footer: info + pagination --}}
            <div class="table-footer">
                <div class="pagination-info">
                    @if($activities->total() > 0)
                        Menampilkan <span id="currentCount">{{ $activities->count() }}</span>
                        dari <span id="totalCount">{{ $activities->total() }}</span> kegiatan
                    @else
                        Menampilkan 0 dari 0 kegiatan
                    @endif
                </div>

                @if($activities->hasPages())
                    <div class="pagination-controls">
                        @if($activities->onFirstPage())
                            <button id="prevBtn" disabled style="opacity:.5; cursor:not-allowed;">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        @else
                            <a href="{{ $activities->previousPageUrl() }}" id="prevBtn" style="text-decoration:none;">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        <span id="currentPage">{{ $activities->currentPage() }}</span>

                        @if($activities->hasMorePages())
                            <a href="{{ $activities->nextPageUrl() }}" id="nextBtn" style="text-decoration:none;">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <button id="nextBtn" disabled style="opacity:.5; cursor:not-allowed;">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- Flash notification --}}
        @if(session('success'))
            <div id="flashNotif" class="notification" style="
                position:fixed; top:20px; right:20px;
                background:#4CAF50; color:#fff; padding:15px 20px;
                border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,.15);
                z-index:1000; display:flex; align-items:center; gap:10px;
                font-weight:500; max-width:400px;
                transform:translateX(0); transition:all .3s ease;">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        // Auto-hide flash notification
        const flashNotif = document.getElementById('flashNotif');
        if (flashNotif) {
            setTimeout(() => {
                flashNotif.style.transform = 'translateX(400px)';
                setTimeout(() => flashNotif.remove(), 300);
            }, 3000);
        }
    </script>
@endpush