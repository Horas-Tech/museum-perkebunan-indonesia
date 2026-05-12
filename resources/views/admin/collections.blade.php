@extends('layouts.admin')
@section('title', 'Manajemen Koleksi - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_collection.css') }}">
@endpush

@section('content')
    @php
        // Bulan dalam Bahasa Indonesia (untuk format tanggal seperti versi statis)
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="crud-panel-wrapper">

        {{-- Header --}}
        <div class="content-header">
            <h1 class="header-koleksi">
                <span class="header-icon"><i class="fas fa-book"></i></span>
                <span class="header-text">Kelola Koleksi</span>
            </h1>
        </div>

        {{-- Switcher: Daftar (aktif) | Tambah (link ke create) --}}
        <div class="switcher">
            <a href="{{ route('admin.collections.index') }}" class="switch-btn active" style="text-decoration:none;">
                <i class="fas fa-list"></i> Daftar Koleksi
            </a>
            <a href="{{ route('admin.collections.create') }}" class="switch-btn" style="text-decoration:none;">
                <i class="fas fa-plus"></i> Tambah Koleksi
            </a>
        </div>

        {{-- PANEL: DAFTAR KOLEKSI --}}
        <div id="tablePanel" class="crud-card">
            <div class="section-title"><i class="fas fa-table"></i> Daftar Koleksi</div>

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('admin.collections.index') }}" class="search-container-center">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                        placeholder="Cari koleksi..." class="search-input">
                </div>
            </form>

            <div class="table-responsive">
                <table id="collectionsTable">
                    <thead>
                        <tr>
                            <th>Nama Koleksi</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Tanggal Ditambahkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($collections as $collection)
                            <tr>
                                <td>{{ $collection->name }}</td>
                                <td>{{ $collection->category->name ?? '-' }}</td>
                                <td>{{ $collection->condition ?? '-' }}</td>
                                <td>
                                    {{ $collection->created_at->day }}
                                    {{ $bulan[$collection->created_at->month - 1] }}
                                    {{ $collection->created_at->year }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.collections.edit', $collection) }}" class="action-btn edit-btn"
                                        style="text-decoration:none;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.collections.destroy', $collection) }}" method="POST"
                                        style="display:inline;" onsubmit="return confirm('Yakin hapus koleksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn delete-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding:30px; color:#666;">
                                    @if(request('search'))
                                        Tidak ada koleksi yang cocok dengan "{{ request('search') }}"
                                    @else
                                        Belum ada koleksi.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($collections->hasPages())
                <div class="pagination-container">
                    <div class="pagination-info" id="paginationInfo">
                        Menampilkan {{ $collections->firstItem() }}-{{ $collections->lastItem() }} dari
                        {{ $collections->total() }} koleksi
                    </div>
                    <div class="pagination-controls">
                        @if($collections->onFirstPage())
                            <button class="pagination-btn" disabled>
                                <i class="fas fa-chevron-left"></i>
                            </button>
                        @else
                            <a href="{{ $collections->previousPageUrl() }}" class="pagination-btn" style="text-decoration:none;">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        <div class="page-numbers" id="pageNumbers">
                            @php
                                $current = $collections->currentPage();
                                $last = $collections->lastPage();
                                $maxVisible = 5;
                                $start = max(1, $current - intdiv($maxVisible, 2));
                                $end = min($last, $start + $maxVisible - 1);
                                if ($end - $start + 1 < $maxVisible) {
                                    $start = max(1, $end - $maxVisible + 1);
                                }
                            @endphp
                            @for($i = $start; $i <= $end; $i++)
                                <a href="{{ $collections->url($i) }}" class="page-number {{ $i == $current ? 'active' : '' }}"
                                    style="text-decoration:none; color:inherit;">{{ $i }}</a>
                            @endfor
                        </div>

                        @if($collections->hasMorePages())
                            <a href="{{ $collections->nextPageUrl() }}" class="pagination-btn" style="text-decoration:none;">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <button class="pagination-btn" disabled>
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection