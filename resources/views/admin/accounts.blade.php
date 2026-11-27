@extends('layouts.admin')
@section('title', 'Manajemen Akun - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_account.css') }}">
@endpush

@section('content')

    <div class="main-content">

        {{-- Page Header --}}
        <div class="page-header">
            <div class="header-title">
                <i class="fas fa-users-cog header-icon"></i>
                <span>Manajemen Akun</span>
            </div>
            <div class="header-divider"></div>
        </div>

        {{-- Tab Navigasi (Daftar Akun aktif, Tambah Akun link ke create) --}}
        <div class="account-tabs">
            <a href="{{ route('admin.accounts.index') }}" class="tab-button active" id="list-tab"
                style="text-decoration:none;">
                <i class="fas fa-list"></i>
                <span>Daftar Akun</span>
            </a>
            <a href="{{ route('admin.accounts.create') }}" class="tab-button" id="add-tab" style="text-decoration:none;">
                <i class="fas fa-user-plus"></i>
                <span>Tambah Akun</span>
            </a>
        </div>

        {{-- Daftar Akun --}}
        <div id="account-list-container" class="account-list-container fade-in">

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('admin.accounts.index') }}" class="search-container">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="search-input" name="search" class="search-input" placeholder="Cari akun..."
                        value="{{ request('search') }}">
                </div>
            </form>

            <div class="table-wrapper">
                <table class="account-table">
                    <thead>
                        <tr>
                            <th>Nama Pemilik</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accounts as $account)
                            <tr data-id="{{ $account->id }}">
                                <td data-field="fullname">{{ $account->full_name }}</td>
                                <td data-field="username">{{ $account->username }}</td>
                                <td data-field="role">
                                    <span class="role-badge {{ $account->role === 'staff' ? 'role-staff' : '' }}">
                                        {{ ucfirst($account->role) }}
                                    </span>
                                </td>
                                <td class="action-buttons">
                                    @php
                                        $canManageAccount = auth()->user()->role === 'owner'
                                            || $account->id === auth()->id()
                                            || $account->role === 'staff';
                                    @endphp
                                    @if($canManageAccount)
                                        <a href="{{ route('admin.accounts.edit', $account) }}" class="btn btn-edit"
                                            style="text-decoration:none;">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    @else
                                        <button class="btn btn-edit" disabled style="opacity:.4;cursor:not-allowed;"
                                            title="Tidak dapat mengedit sesama Admin">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    @endif
                                    @if($account->id !== auth()->id() && $canManageAccount)
                                        <form action="{{ route('admin.accounts.destroy', $account) }}" method="POST"
                                            class="delete-account-form"
                                            style="display:inline;"
                                            data-confirm="Yakin hapus akun {{ $account->username }}?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-delete">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-delete" disabled style="opacity:.4;cursor:not-allowed;"
                                            title="{{ $account->id === auth()->id() ? 'Tidak bisa hapus akun sendiri' : 'Tidak dapat menghapus sesama Admin' }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; padding:30px; color:#888;">
                                    @if(request('search'))
                                        Tidak ada akun yang cocok dengan "{{ request('search') }}"
                                    @else
                                        Belum ada akun.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="pagination-container">
                <div class="pagination-info">
                    @if($accounts->total() > 0)
                        <span id="pagination-info">
                            Menampilkan
                            <strong>{{ $accounts->firstItem() }}-{{ $accounts->lastItem() }}</strong>
                            dari <strong>{{ $accounts->total() }}</strong> data
                        </span>
                    @else
                        <span id="pagination-info">Tidak ada data yang ditemukan</span>
                    @endif
                </div>

                @if($accounts->hasPages())
                    <div class="pagination-controls">
                        {{-- Prev --}}
                        @if($accounts->onFirstPage())
                            <button class="pagination-btn" id="prev-btn" disabled>
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        @else
                            <a href="{{ $accounts->previousPageUrl() }}" style="text-decoration:none;">
                                <button class="pagination-btn" id="prev-btn">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            </a>
                        @endif

                        {{-- Nomor halaman dengan ellipsis --}}
                        <div class="pagination-numbers" id="pagination-numbers">
                            @php
                                $current = $accounts->currentPage();
                                $last = $accounts->lastPage();
                                $maxVisible = 5;
                                $start = max(1, $current - intdiv($maxVisible, 2));
                                $end = min($last, $start + $maxVisible - 1);
                                if ($end - $start + 1 < $maxVisible) {
                                    $start = max(1, $end - $maxVisible + 1);
                                }
                            @endphp

                            @if($start > 1)
                                <a href="{{ $accounts->url(1) }}" style="text-decoration:none;">
                                    <button class="page-number">1</button>
                                </a>
                                @if($start > 2)
                                    <span style="align-self:center; color:#999; padding:0 4px;">...</span>
                                @endif
                            @endif

                            @for($i = $start; $i <= $end; $i++)
                                <a href="{{ $accounts->url($i) }}" style="text-decoration:none;">
                                    <button class="page-number {{ $i == $current ? 'active' : '' }}">{{ $i }}</button>
                                </a>
                            @endfor

                            @if($end < $last)
                                @if($end < $last - 1)
                                    <span style="align-self:center; color:#999; padding:0 4px;">...</span>
                                @endif
                                <a href="{{ $accounts->url($last) }}" style="text-decoration:none;">
                                    <button class="page-number">{{ $last }}</button>
                                </a>
                            @endif
                        </div>

                        {{-- Next --}}
                        @if($accounts->hasMorePages())
                            <a href="{{ $accounts->nextPageUrl() }}" style="text-decoration:none;">
                                <button class="pagination-btn" id="next-btn">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </a>
                        @else
                            <button class="pagination-btn" id="next-btn" disabled>
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                @endif
            </div>

        </div>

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