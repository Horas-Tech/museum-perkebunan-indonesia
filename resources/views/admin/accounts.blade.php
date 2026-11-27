@extends('layouts.admin')
@section('title', 'Manajemen Akun — Admin Musperin')
@section('breadcrumb', 'Manajemen Akun')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_account.css') }}">
@endpush

@section('content')
    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-users-gear"></i></span>
            <div>
                <h1 class="adm-page-title">Manajemen Akun</h1>
                <p class="adm-page-subtitle">Kelola pengguna panel administrasi beserta hak akses perannya (Owner, Admin, Staff).</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.accounts.index') }}" class="adm-switch-btn active" id="list-tab">
                <i class="fas fa-list"></i> Daftar Akun
            </a>
            <a href="{{ route('admin.accounts.create') }}" class="adm-switch-btn" id="add-tab">
                <i class="fas fa-user-plus"></i> Tambah Akun
            </a>
        </div>
    </div>

    <div id="account-list-container" class="adm-card">
        <div class="adm-toolbar">
            <form method="GET" action="{{ route('admin.accounts.index') }}" class="adm-search-form">
                <div class="adm-search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-input" name="search" placeholder="Cari nama atau username..."
                        value="{{ request('search') }}">
                </div>
                <button type="submit" class="adm-btn adm-btn-soft adm-btn-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.accounts.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">
                        <i class="fas fa-rotate-left"></i> Reset
                    </a>
                @endif
            </form>

            <span class="adm-card-meta">Total {{ $accounts->total() }} akun</span>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table account-table">
                <thead>
                    <tr>
                        <th>Nama Pemilik</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th style="width: 170px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        @php
                            $initials = collect(preg_split('/\s+/', trim((string) ($account->full_name ?? ''))) ?: [])
                                ->filter()
                                ->take(2)
                                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                                ->implode('') ?: 'US';
                            $roleBadgeClass = match ($account->role) {
                                'owner' => 'adm-badge-gold',
                                'admin' => 'adm-badge-green',
                                default => 'adm-badge-neutral',
                            };
                            $canManageAccount = auth()->user()->role === 'owner'
                                || $account->id === auth()->id()
                                || $account->role === 'staff';
                        @endphp
                        <tr data-id="{{ $account->id }}">
                            <td data-field="fullname">
                                <div class="adm-cell-media" style="min-width: 180px;">
                                    <span class="adm-avatar-circle" aria-hidden="true">{{ $initials }}</span>
                                    <div>
                                        <div class="adm-cell-title">
                                            {{ $account->full_name }}
                                            @if($account->id === auth()->id())
                                                <span class="adm-badge adm-badge-info" style="margin-left:6px; padding:2px 7px; font-size:0.68rem;">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td data-field="username" style="color: var(--adm-text-secondary); font-weight: 500;">
                                {{ $account->username }}
                            </td>
                            <td data-field="role">
                                <span class="adm-badge {{ $roleBadgeClass }}">
                                    {{ ucfirst($account->role) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div class="adm-actions">
                                    @if($canManageAccount)
                                        <a href="{{ route('admin.accounts.edit', $account) }}"
                                           class="adm-icon-btn adm-icon-btn-edit">
                                            <i class="fas fa-pen"></i> Edit
                                        </a>
                                    @else
                                        <button type="button" class="adm-icon-btn adm-icon-btn-edit" disabled
                                                title="Tidak dapat mengedit sesama Admin">
                                            <i class="fas fa-pen"></i> Edit
                                        </button>
                                    @endif

                                    @if($account->id !== auth()->id() && $canManageAccount)
                                        <form action="{{ route('admin.accounts.destroy', $account) }}" method="POST"
                                              class="delete-account-form"
                                              style="display:inline;"
                                              data-confirm="Yakin hapus akun {{ $account->username }}?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="adm-icon-btn adm-icon-btn-delete">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="adm-icon-btn adm-icon-btn-delete" disabled
                                                title="{{ $account->id === auth()->id() ? 'Tidak bisa hapus akun sendiri' : 'Tidak dapat menghapus sesama Admin' }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="adm-empty-state">
                                    <div class="adm-empty-icon"><i class="fas fa-users"></i></div>
                                    <p class="adm-empty-title">
                                        @if(request('search'))
                                            Tidak ada akun yang cocok dengan "{{ request('search') }}"
                                        @else
                                            Belum ada akun terdaftar
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.pagination', ['paginator' => $accounts, 'label' => 'akun'])
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-account-form').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    const message = this.getAttribute('data-confirm');
                    if (message && !window.confirm(message)) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush
