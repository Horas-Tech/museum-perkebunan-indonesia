@extends('layouts.admin')
@section('title', 'Manajemen Berita — Admin Musperin')
@section('breadcrumb', 'Berita')

@section('content')
    @php
        $shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    @endphp

    <div class="adm-page-header">
        <div class="adm-page-title-group">
            <span class="adm-page-icon"><i class="fas fa-newspaper"></i></span>
            <div>
                <h1 class="adm-page-title">Kelola Berita</h1>
                <p class="adm-page-subtitle">Publikasikan artikel, liputan kegiatan, dan informasi terbaru Museum Perkebunan Indonesia.</p>
            </div>
        </div>

        <div class="adm-switcher">
            <a href="{{ route('admin.news.index') }}" class="adm-switch-btn active">
                <i class="fas fa-newspaper"></i> Daftar Berita
            </a>
            <a href="{{ route('admin.news.create') }}" class="adm-switch-btn">
                <i class="fas fa-plus"></i> Tambah Berita
            </a>
        </div>
    </div>

    <div id="news-list-page" class="adm-card">
        <div class="adm-toolbar">
            <form method="GET" action="{{ route('admin.news.index') }}" class="adm-search-form">
                <div class="adm-search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="news-search" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul atau isi berita...">
                </div>
                <button type="submit" class="adm-btn adm-btn-soft adm-btn-sm">Cari</button>
                <a href="{{ route('admin.news.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">
                    <i class="fas fa-rotate-right"></i> Refresh
                </a>
            </form>

            <span class="adm-card-meta">Total {{ $news->total() }} berita</span>
        </div>

        <div class="news-list flex flex-col gap-[14px]">
            @forelse($news as $item)
                @php
                    $coverImg = $item->images->sortBy('position')->first();
                @endphp
                <article class="news-item grid grid-cols-[120px_minmax(0,1fr)_auto] max-720:grid-cols-1 gap-[18px] items-center p-[16px] rounded-[var(--adm-radius-md)] border border-adm-border bg-adm-surface [transition:border-color_0.22s_cubic-bezier(0.22,1,0.36,1),box-shadow_0.22s_cubic-bezier(0.22,1,0.36,1),background_0.22s_cubic-bezier(0.22,1,0.36,1)] hover:border-adm-primary-border hover:bg-adm-primary-tint hover:[box-shadow:var(--adm-shadow-xs)]">
                    <div class="news-item-media w-[120px] h-[86px] max-720:w-full max-720:h-[160px] rounded-[10px] overflow-hidden bg-adm-surface-muted border border-adm-border flex items-center justify-center">
                        @if($coverImg && $coverImg->image)
                            <img src="{{ asset('storage/' . $coverImg->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover" loading="lazy">
                        @else
                            <span class="news-thumb-fallback text-adm-text-light text-[1.5rem]" aria-hidden="true"><i class="fas fa-newspaper"></i></span>
                        @endif
                    </div>

                    <div class="news-item-body min-w-0">
                        <div class="news-item-meta flex items-center gap-[14px] flex-wrap text-[0.78rem] text-adm-text-muted mb-[5px]">
                            <span>
                                <i class="fas fa-calendar-days text-adm-primary mr-[4px]" aria-hidden="true"></i>
                                {{ $item->created_at->day }} {{ $shortMonths[$item->created_at->month - 1] }} {{ $item->created_at->year }}
                            </span>
                            @if($item->author)
                                <span>
                                    <i class="fas fa-user-pen text-adm-primary mr-[4px]" aria-hidden="true"></i>
                                    {{ $item->author }}
                                </span>
                            @endif
                        </div>

                        <h2 class="news-title mt-0 mx-0 mb-[6px] text-[1.02rem]/[1.35] font-bold text-adm-text">{{ $item->title }}</h2>

                        <p class="news-excerpt mt-0 mx-0 mb-[10px] text-[0.86rem]/[1.5] text-adm-text-secondary line-clamp-2">
                            {{ $item->excerpt ?? Str::limit($item->content, 160) }}
                        </p>

                        @if($item->tags->count() > 0)
                            <div class="news-tags flex flex-wrap gap-[6px]">
                                @foreach($item->tags as $tag)
                                    <span class="adm-badge adm-badge-green">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="news-actions flex flex-col max-720:flex-row gap-[8px] shrink-0">
                        <a href="{{ route('admin.news.edit', $item) }}" class="adm-icon-btn adm-icon-btn-edit w-full min-w-[90px] max-720:flex-1">
                            <i class="fas fa-pen"></i> <span>Edit</span>
                        </a>
                        <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="adm-icon-btn adm-icon-btn-delete w-full min-w-[90px] max-720:flex-1">
                                <i class="fas fa-trash"></i> <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="adm-empty-state">
                    <div class="adm-empty-icon"><i class="fas fa-newspaper"></i></div>
                    <p class="adm-empty-title">
                        @if(request('search'))
                            Tidak ada berita yang sesuai dengan pencarian
                        @else
                            Belum ada berita dipublikasikan
                        @endif
                    </p>
                    <p class="adm-empty-text">Klik tombol "Tambah Berita" untuk menulis artikel baru.</p>
                </div>
            @endforelse
        </div>

        @include('partials.admin.pagination', ['paginator' => $news, 'label' => 'berita'])
    </div>
@endsection
