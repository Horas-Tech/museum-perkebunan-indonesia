@extends('layouts.admin')
@section('title', 'Manajemen Berita - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/add_news.css') }}">
@endpush

@section('content')

    {{-- Flash success --}}
    @if(session('success'))
        <div id="success-message" class="success-message show" style="position:fixed;top:20px;right:20px;z-index:9999;">
            <i class="fas fa-check-circle"></i>
            <span id="success-text">{{ session('success') }}</span>
        </div>
    @endif

    <div class="main-content">

        {{-- Header --}}
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-newspaper"></i>
                Kelola Berita
            </h1>
        </div>

        {{-- Switcher: Daftar (aktif) | Tambah (link) --}}
        <div class="page-switcher">
            <a href="{{ route('admin.news.index') }}" class="switch-btn active" style="text-decoration:none;">
                <i class="fas fa-newspaper"></i> Daftar Berita
            </a>
            <a href="{{ route('admin.news.create') }}" class="switch-btn" style="text-decoration:none;">
                <i class="fas fa-plus-circle"></i> Tambah Berita
            </a>
        </div>

        {{-- Halaman Daftar Berita --}}
        <div id="news-list-page" class="page-content active">
            <div class="panel">

                {{-- Search + Refresh --}}
                <form method="GET" action="{{ route('admin.news.index') }}" class="search-container">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="news-search" name="search" value="{{ request('search') }}"
                            placeholder="Cari berita...">
                    </div>
                    <a href="{{ route('admin.news.index') }}" class="refresh-btn" style="text-decoration:none;">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </a>
                </form>

                {{-- Daftar berita sebagai kartu (sama persis statis) --}}
                <div class="news-list">
                    @forelse($news as $item)
                        <div class="news-item">
                            <div class="news-header">
                                <span class="news-title">{{ $item->title }}</span>
                                <span class="news-date">
                                    {{ $item->created_at->day }}
                                    {{ ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][$item->created_at->month - 1] }}
                                    {{ $item->created_at->year }}
                                </span>
                            </div>
                            <div class="news-tags">
                                @foreach($item->tags as $tag)
                                    <span class="news-tag">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                            <div class="news-excerpt">
                                {{ $item->excerpt ?? Str::limit($item->content, 150) }}
                            </div>
                            <div class="news-actions">
                                <a href="{{ route('admin.news.edit', $item) }}" class="action-btn edit-btn"
                                    style="text-decoration:none;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn delete-btn">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="no-news">
                            <i class="fas fa-newspaper"></i><br>
                            @if(request('search'))
                                Tidak ada berita yang sesuai dengan pencarian.
                            @else
                                Tidak ada berita ditemukan.
                            @endif
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($news->hasPages())
                    <div class="pagination-container">
                        <div class="pagination-info">
                            Menampilkan
                            <span id="showing-start">{{ $news->firstItem() }}</span>-<span
                                id="showing-end">{{ $news->lastItem() }}</span>
                            dari <span id="total-items">{{ $news->total() }}</span> berita
                        </div>
                        <div class="pagination" id="pagination">
                            {{-- Prev --}}
                            @if($news->onFirstPage())
                                <button disabled style="opacity:.5;cursor:not-allowed;">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            @else
                                <a href="{{ $news->previousPageUrl() }}" style="text-decoration:none;">
                                    <button><i class="fas fa-chevron-left"></i></button>
                                </a>
                            @endif

                            {{-- Nomor halaman aktif --}}
                            <button class="active">{{ $news->currentPage() }}</button>

                            {{-- Next --}}
                            @if($news->hasMorePages())
                                <a href="{{ $news->nextPageUrl() }}" style="text-decoration:none;">
                                    <button><i class="fas fa-chevron-right"></i></button>
                                </a>
                            @else
                                <button disabled style="opacity:.5;cursor:not-allowed;">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>

@endsection

@push('scripts')
    <script>
        // Auto-hide flash success
        const flashMsg = document.getElementById('success-message');
        if (flashMsg) {
            setTimeout(() => {
                flashMsg.classList.remove('show');
                setTimeout(() => flashMsg.remove(), 300);
            }, 3000);
        }
    </script>
@endpush