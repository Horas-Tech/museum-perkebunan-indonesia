@extends('layouts.admin')
@section('title', 'Manajemen Koleksi — Admin Musperin')
@section('breadcrumb', 'Koleksi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_collection.css') }}">
@endpush

@section('content')
    @php
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-book-open"></i></span>
            <div>
                <h1 class="adm-page-title">Kelola Koleksi</h1>
                <p class="adm-page-subtitle">Kelola katalog artefak, dokumentasi sejarah, dan status konservasi koleksi museum.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.collections.index') }}" class="adm-switch-btn active">
                <i class="fas fa-list"></i> Daftar Koleksi
            </a>
            <a href="{{ route('admin.collections.create') }}" class="adm-switch-btn">
                <i class="fas fa-plus"></i> Tambah Koleksi
            </a>
        </div>
    </div>

    <div id="tablePanel" class="adm-card">
        <div class="adm-toolbar">
            <form method="GET" action="{{ route('admin.collections.index') }}" class="adm-search-form">
                <div class="adm-search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau kategori koleksi...">
                </div>
                <button type="submit" class="adm-btn adm-btn-soft adm-btn-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.collections.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">
                        <i class="fas fa-rotate-left"></i> Reset
                    </a>
                @endif
            </form>

            <span class="adm-card-meta">Total {{ $collections->total() }} koleksi</span>
        </div>

        <div class="adm-table-wrap">
            <table id="collectionsTable" class="adm-table">
                <thead>
                    <tr>
                        <th>Koleksi</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Ditambahkan</th>
                        <th style="width: 120px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($collections as $collection)
                        @php
                            $condClass = match ($collection->condition) {
                                'Baik' => 'adm-badge-green',
                                'Perlu Perawatan' => 'adm-badge-warning',
                                'Rusak Ringan', 'Rusak Berat' => 'adm-badge-danger',
                                default => 'adm-badge-neutral',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="adm-cell-media">
                                    @if($collection->image)
                                        <img src="{{ asset('storage/' . $collection->image) }}" alt="{{ $collection->name }}" class="adm-thumb" loading="lazy">
                                    @else
                                        <span class="adm-thumb-placeholder" aria-hidden="true"><i class="fas fa-box-archive"></i></span>
                                    @endif
                                    <div>
                                        <div class="adm-cell-title">{{ $collection->name }}</div>
                                        @if($collection->material)
                                            <div class="adm-cell-sub">{{ $collection->material }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="adm-badge adm-badge-gold">{{ $collection->category->name ?? 'Tanpa Kategori' }}</span>
                            </td>
                            <td>
                                <span class="adm-badge {{ $condClass }}">{{ $collection->condition ?? '-' }}</span>
                            </td>
                            <td class="adm-tabular" style="white-space: nowrap; color: var(--adm-text-muted);">
                                {{ $collection->created_at->day }}
                                {{ $bulan[$collection->created_at->month - 1] }}
                                {{ $collection->created_at->year }}
                            </td>
                            <td style="text-align: right;">
                                <div class="adm-actions">
                                    <a href="{{ route('admin.collections.edit', $collection) }}"
                                       class="adm-icon-btn adm-icon-btn-edit" title="Edit Koleksi">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.collections.destroy', $collection) }}" method="POST"
                                          style="display:inline;" onsubmit="return confirm('Yakin hapus koleksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="adm-icon-btn adm-icon-btn-delete" title="Hapus Koleksi">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="adm-empty-state">
                                    <div class="adm-empty-icon"><i class="fas fa-book-open"></i></div>
                                    <p class="adm-empty-title">
                                        @if(request('search'))
                                            Tidak ada koleksi untuk "{{ request('search') }}"
                                        @else
                                            Belum ada koleksi terdaftar
                                        @endif
                                    </p>
                                    <p class="adm-empty-text">Klik tombol "Tambah Koleksi" untuk menambahkan data koleksi baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.pagination', ['paginator' => $collections, 'label' => 'koleksi'])
    </div>
@endsection
