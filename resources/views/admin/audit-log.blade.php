@extends('layouts.admin')
@section('title', 'Histori - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/history.css') }}">
@endpush

@section('content')
    @php
        // Mapping action (DB value 'created'/'updated'/'deleted') → label, class, ikon
        $actionLabels = ['created' => 'Menambahkan', 'updated' => 'Mengedit', 'deleted' => 'Menghapus'];
        $actionClasses = ['created' => 'action-create', 'updated' => 'action-edit', 'deleted' => 'action-delete'];
        $actionIcons = ['created' => 'fa-plus', 'updated' => 'fa-edit', 'deleted' => 'fa-trash'];

        // Mapping objek → ikon FontAwesome
        $objectIcons = [
            'Koleksi' => 'fa-book',
            'Berita' => 'fa-newspaper',
            'Kegiatan' => 'fa-calendar-alt',
            'Profile' => 'fa-info-circle',
            'Carousel' => 'fa-images',
            'Akun' => 'fa-user-tie',
        ];

        // Bulan Indonesia untuk format tanggal
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="content-wrapper">

        {{-- Header Section --}}
        <div class="page-header">
            <h1><i class="fas fa-history"></i> History Update</h1>
            <p>Rekam jejak semua aktivitas update di sistem</p>
        </div>

        <div class="history-container">

            {{-- Filter Section (form GET) --}}
            <form method="GET" action="{{ request()->url() }}" class="filter-section">
                <div class="filter-controls">
                    <div class="filter-group">
                        <label for="object-filter"><i class="fas fa-cube"></i> Objek</label>
                        <select id="object-filter" name="object" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Objek</option>
                            @foreach(['Koleksi', 'Berita', 'Kegiatan', 'Profile', 'Carousel', 'Akun'] as $obj)
                                <option value="{{ $obj }}" {{ request('object') === $obj ? 'selected' : '' }}>{{ $obj }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="action-filter"><i class="fas fa-bolt"></i> Aksi</label>
                        <select id="action-filter" name="action" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua Aksi</option>
                            <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Menambahkan
                            </option>
                            <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Mengedit</option>
                            <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Menghapus</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="user-filter"><i class="fas fa-user"></i> User</label>
                        <select id="user-filter" name="role" class="filter-select" onchange="this.form.submit()">
                            <option value="">Semua User</option>
                            @foreach($users->pluck('role')->unique() as $r)
                                <option value="{{ ucfirst($r) }}" {{ request('role') === ucfirst($r) ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="date-filter"><i class="fas fa-calendar"></i> Tanggal</label>
                        <input type="date" id="date-filter" name="date" value="{{ request('date') }}" class="filter-date"
                            onchange="this.form.submit()">
                    </div>

                    <div class="filter-group">
                        <a href="{{ request()->url() }}" id="reset-filters" class="filter-button"
                            style="text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </a>
                    </div>
                </div>

                <div class="search-bar">
                    <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                        placeholder="Cari aktivitas...">
                    <button type="submit" id="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            {{-- History Table --}}
            <div class="history-table-container">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Aksi</th>
                            <th>Objek</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="history-table-body">
                        @forelse($logs as $log)
                            @php
                                $action = $log->action ?? 'updated';
                                $object = $log->object ?? '-';
                                $userName = $log->user->full_name ?? $log->user->name ?? 'System';
                                $role = $log->user->role ?? '-';
                                $tgl = $log->created_at;
                                $tanggalFormatted = $tgl->day . ' ' . $bulan[$tgl->month - 1] . ' ' . $tgl->year . ', ' . $tgl->format('H:i');
                            @endphp
                            <tr data-object="{{ $object }}" data-action="{{ $actionLabels[$action] ?? $action }}"
                                data-user="{{ $role }}" data-date="{{ $tgl->format('Y-m-d') }}">
                                <td style="font-weight: 600; color: #2c3e50;">{{ $userName }}</td>
                                <td style="color: #666;">{{ $role }}</td>
                                <td>
                                    <div class="action-cell {{ $actionClasses[$action] ?? '' }}">
                                        <span class="action-icon"><i
                                                class="fas {{ $actionIcons[$action] ?? 'fa-circle' }}"></i></span>
                                        <span>{{ $actionLabels[$action] ?? ucfirst($action) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="object-cell">
                                        <i class="fas {{ $objectIcons[$object] ?? 'fa-cube' }} object-icon"></i>
                                        <span>{{ $object }}</span>
                                    </div>
                                </td>
                                <td class="date-cell">{{ $tanggalFormatted }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding:30px; color:#666;">
                                    @if(request()->hasAny(['search', 'action', 'object', 'role', 'date']))
                                        Tidak ada histori yang cocok dengan filter saat ini.
                                    @else
                                        Belum ada histori aktivitas.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination (mengikuti struktur statis: prev | page-numbers | next) --}}
            @if($logs->hasPages())
                <div class="pagination" id="pagination">
                    {{-- Tombol Prev --}}
                    @if($logs->onFirstPage())
                        <button class="pagination-button" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    @else
                        <a href="{{ $logs->previousPageUrl() }}" class="pagination-button" style="text-decoration:none;">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    {{-- Nomor halaman dengan ellipsis --}}
                    <div class="page-numbers" id="page-numbers">
                        @php
                            $current = $logs->currentPage();
                            $last = $logs->lastPage();
                            $maxVisible = 5;
                            $start = max(1, $current - intdiv($maxVisible, 2));
                            $end = min($last, $start + $maxVisible - 1);
                            if ($end - $start + 1 < $maxVisible) {
                                $start = max(1, $end - $maxVisible + 1);
                            }
                        @endphp

                        {{-- Halaman pertama + ellipsis --}}
                        @if($start > 1)
                            <a href="{{ $logs->url(1) }}" class="page-number" style="text-decoration:none; color:inherit;">1</a>
                            @if($start > 2)
                                <div class="page-ellipsis">...</div>
                            @endif
                        @endif

                        {{-- Range halaman tengah --}}
                        @for($i = $start; $i <= $end; $i++)
                            <a href="{{ $logs->url($i) }}" class="page-number {{ $i == $current ? 'active' : '' }}"
                                style="text-decoration:none; color:inherit;">{{ $i }}</a>
                        @endfor

                        {{-- Ellipsis + halaman terakhir --}}
                        @if($end < $last)
                            @if($end < $last - 1)
                                <div class="page-ellipsis">...</div>
                            @endif
                            <a href="{{ $logs->url($last) }}" class="page-number"
                                style="text-decoration:none; color:inherit;">{{ $last }}</a>
                        @endif
                    </div>

                    {{-- Tombol Next --}}
                    @if($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}" class="pagination-button" style="text-decoration:none;">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <button class="pagination-button" disabled>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    @endif
                </div>
            @endif

        </div>

        {{-- Notification (untuk pesan sukses dari controller) --}}
        @if(session('success'))
            <div id="notification" class="notification success show" style="opacity:1;">
                <i class="fas fa-check-circle"></i>
                <span id="notification-text">{{ session('success') }}</span>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Animate table rows into view (CSS starts them at opacity:0)
            const rows = document.querySelectorAll('.history-table tbody tr');
            rows.forEach((row, index) => {
                setTimeout(() => {
                    row.classList.add('show');
                }, index * 50);
            });

            // Auto-hide notification setelah 3 detik
            const notif = document.getElementById('notification');
            if (notif && notif.classList.contains('show')) {
                setTimeout(() => notif.classList.remove('show'), 3000);
            }
        });
    </script>
@endpush