@extends('layouts.admin')
@section('title', 'Histori Aktivitas — Admin Musperin')
@section('breadcrumb', 'Histori Aktivitas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/history.css') }}">
@endpush

@section('content')
    @php
        $actionLabels = ['created' => 'Menambahkan', 'updated' => 'Mengedit', 'deleted' => 'Menghapus'];
        $actionBadges = [
            'created' => 'adm-badge-green',
            'updated' => 'adm-badge-info',
            'deleted' => 'adm-badge-danger',
        ];
        $actionIcons = ['created' => 'fa-plus', 'updated' => 'fa-pen', 'deleted' => 'fa-trash'];

        $objectIcons = [
            'Koleksi' => 'fa-book-open',
            'Berita' => 'fa-newspaper',
            'Kegiatan' => 'fa-calendar-days',
            'Profile' => 'fa-landmark',
            'Carousel' => 'fa-images',
            'Akun' => 'fa-users-gear',
        ];

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    @endphp

    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-clock-rotate-left"></i></span>
            <div>
                <h1 class="adm-page-title">Histori Aktivitas</h1>
                <p class="adm-page-subtitle">Rekam jejak seluruh perubahan data yang dilakukan oleh pengguna panel admin.</p>
            </div>
        </div>
    </div>

    <div class="adm-card">
        {{-- Filter Controls --}}
        <form method="GET" action="{{ request()->url() }}" class="history-filter-form">
            <div class="history-filter-grid">
                <div class="adm-field">
                    <label for="object-filter" class="adm-label">Objek</label>
                    <select id="object-filter" name="object" class="adm-select" onchange="this.form.submit()">
                        <option value="">Semua Objek</option>
                        @foreach(['Koleksi', 'Berita', 'Kegiatan', 'Profile', 'Carousel', 'Akun'] as $obj)
                            <option value="{{ $obj }}" {{ request('object') === $obj ? 'selected' : '' }}>{{ $obj }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label for="action-filter" class="adm-label">Aksi</label>
                    <select id="action-filter" name="action" class="adm-select" onchange="this.form.submit()">
                        <option value="">Semua Aksi</option>
                        <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Menambahkan</option>
                        <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Mengedit</option>
                        <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Menghapus</option>
                    </select>
                </div>

                <div class="adm-field">
                    <label for="user-filter" class="adm-label">Role</label>
                    <select id="user-filter" name="role" class="adm-select" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        @foreach(['owner', 'admin', 'staff'] as $r)
                            <option value="{{ ucfirst($r) }}" {{ strtolower((string) request('role')) === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label for="date-filter" class="adm-label">Tanggal</label>
                    <input type="date" id="date-filter" name="date" value="{{ request('date') }}" class="adm-input"
                        onchange="this.form.submit()">
                </div>
            </div>

            <div class="history-search-row">
                <div class="adm-search-box" style="flex: 1; max-width: 420px;">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama user, objek, atau keterangan...">
                </div>
                <button type="submit" id="search-button" class="adm-btn adm-btn-soft adm-btn-sm">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="{{ request()->url() }}" id="reset-filters" class="adm-btn adm-btn-secondary adm-btn-sm">
                    <i class="fas fa-rotate-right"></i> Reset
                </a>
                <span class="adm-card-meta" style="margin-left:auto;">Total {{ $logs->total() }} catatan</span>
            </div>
        </form>

        {{-- Audit Log Table --}}
        <div class="adm-table-wrap">
            <table class="adm-table history-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Objek</th>
                        <th>Keterangan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody id="history-table-body">
                    @forelse($logs as $log)
                        @php
                            $action = $log->action ?? 'updated';
                            $object = $log->object ?? '-';
                            $userName = $log->actor_name ?? $log->user->full_name ?? $log->user->name ?? 'System';
                            $role = $log->actor_role ?? $log->user->role ?? '-';
                            $initials = collect(preg_split('/\s+/', trim((string) $userName)) ?: [])
                                ->filter()
                                ->take(2)
                                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                                ->implode('') ?: 'SY';
                            $roleBadge = match ($role) {
                                'owner' => 'adm-badge-gold',
                                'admin' => 'adm-badge-green',
                                default => 'adm-badge-neutral',
                            };
                            $tgl = $log->created_at;
                            $tanggalFormatted = $tgl->day . ' ' . $bulan[$tgl->month - 1] . ' ' . $tgl->year . ', ' . $tgl->format('H:i');
                        @endphp
                        <tr data-object="{{ $object }}" data-action="{{ $actionLabels[$action] ?? $action }}"
                            data-user="{{ $role }}" data-date="{{ $tgl->format('Y-m-d') }}">
                            <td>
                                <div class="history-user-cell">
                                    <span class="adm-avatar-circle" aria-hidden="true">{{ $initials }}</span>
                                    <span class="adm-cell-title">{{ $userName }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="adm-badge {{ $roleBadge }}">{{ ucfirst($role) }}</span>
                            </td>
                            <td>
                                <span class="adm-badge {{ $actionBadges[$action] ?? 'adm-badge-neutral' }}">
                                    <i class="fas {{ $actionIcons[$action] ?? 'fa-circle' }}" aria-hidden="true"></i>
                                    {{ $actionLabels[$action] ?? ucfirst($action) }}
                                </span>
                            </td>
                            <td>
                                <span class="history-object-pill">
                                    <i class="fas {{ $objectIcons[$object] ?? 'fa-cube' }}" aria-hidden="true"></i>
                                    <span>{{ $object }}</span>
                                </span>
                            </td>
                            <td class="history-desc-cell">
                                {{ $log->description ?: '-' }}
                            </td>
                            <td class="adm-tabular" style="white-space: nowrap; color: var(--adm-text-muted); font-size: 0.84rem;">
                                {{ $tanggalFormatted }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="adm-empty-state">
                                    <div class="adm-empty-icon"><i class="fas fa-clock-rotate-left"></i></div>
                                    <p class="adm-empty-title">
                                        @if(request()->hasAny(['search', 'action', 'object', 'role', 'date']))
                                            Tidak ada histori yang cocok dengan filter saat ini
                                        @else
                                            Belum ada histori aktivitas
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.pagination', ['paginator' => $logs, 'label' => 'catatan'])
    </div>
@endsection
