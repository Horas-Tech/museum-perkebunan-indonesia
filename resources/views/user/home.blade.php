@extends('layouts.user')
@section('title', 'Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-home.css')
@endpush

@section('content')
<!-- Carousel -->
@include('partials.user.carousel')

<div class="content custom-content">
  <h1 class="museum-welcome">Selamat Datang di<br><span>Museum Perkebunan Indonesia!</span></h1>
  <div class="museum-buildings">
    <div class="building">
      <img src="{{ asset('images/profile/bangunan.jpg') }}" alt="Gedung Musperin 1" class="building-img" loading="lazy" decoding="async" />
      <div class="building-label">Gedung 1</div>
    </div>
    <div class="building">
      <img src="{{ asset('images/profile/musperin 2.jpg') }}" alt="Gedung Musperin 2" class="building-img" loading="lazy" decoding="async" />
      <div class="building-label">Gedung 2</div>
    </div>
  </div>
  <div class="museum-times">
    @if(isset($publicLocations) && $publicLocations->count() > 0)
      @foreach($publicLocations as $idx => $loc)
      <div class="time-card glass-card">
        <div class="tc-header">
          <i class="fas {{ $idx === 0 ? 'fa-university tc-icon' : 'fa-building' }}"></i>
          <span class="gedung-name">{{ $loc->name }}</span>
        </div>
        <div class="jam-buka"><i class="far fa-clock"></i> {{ $loc->operating_hours }}</div>
      </div>
      @endforeach
    @else
      <div class="time-card glass-card">
        <div class="tc-header">
          <i class="fas fa-university tc-icon"></i>
          <span class="gedung-name">Musperin 1</span>
        </div>
        <div class="jam-buka"><i class="far fa-clock"></i> Selasa-Minggu, 08:00-16:00 WIB</div>
      </div>
      <div class="time-card glass-card">
        <div class="tc-header">
          <i class="fa-solid fa-building"></i>
          <span class="gedung-name">Musperin 2</span>
        </div>
        <div class="jam-buka"><i class="far fa-clock"></i> Rabu-Minggu, 09:00-17:00 WIB</div>
      </div>
    @endif
  </div>
</div>

<!-- Informasi Terbaru -->
<div class="info-section">
    <h2>Informasi Terbaru</h2>
    <div class="news-container">
        @forelse($latestItems as $item)
        <div class="news-card">
            <div class="news-image">
                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/layouts/no-image.png') }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                <div class="news-badge">
                    @if($item->type === 'koleksi') Koleksi
                    @elseif($item->type === 'kegiatan') Kegiatan
                    @else Berita
                    @endif
                </div>
            </div>
            <div class="news-content">
                <h3>{{ $item->title }}</h3>
                <p>{{ Str::limit(strip_tags($item->description), 120) }}</p>
                <div class="news-meta">
                    <span><i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}</span>
                    @if($item->type === 'koleksi')
                    <a href="{{ route('collections.show', $item->id) }}" class="news-button">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    @elseif($item->type === 'berita')
                    <a href="{{ route('news.show', $item->slug) }}" class="news-button">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    @else
                    <a href="{{ route('activities.index') }}" class="news-button">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="empty-message" style="width:100%;text-align:center;color:#666;">Belum ada informasi terbaru.</p>
        @endforelse
    </div>
</div>

<!-- Tentang Kami -->
<div class="about-section">
    <h2>Tentang Kami</h2>
    <p>
        <span class="highlight">Museum Perkebunan Indonesia (Musperin)</span> didirikan oleh <span class="highlight">Soedjai Kartasasmita</span>, seorang tokoh perkebunan Indonesia, pada tahun 2016. Musperin merupakan museum perkebunan pertama di Sumatera Utara dan Indonesia.
        <br><br>
        <strong>Pendirian</strong><br>
        Museum Perkebunan Indonesia didirikan melalui Yayasan Museum Perkebunan Indonesia. Pembangunan museum direncanakan pada <span class="highlight">10 Desember 2010</span>, bertepatan dengan hari perkebunan Indonesia di Medan. Museum Perkebunan Indonesia diresmikan pada <span class="highlight">10 Desember 2016</span> oleh Gubernur Sumatera Utara, <span class="highlight">Tengku Erry Nuradi</span>.
        <br><br>
        <strong>Gedung</strong><br>
        Musperin menempati dua gedung, yaitu <span class="highlight">Musperin 1</span> dan <span class="highlight">Musperin 2</span>. Musperin 1 berada di Kompleks Pusat Penelitian Kelapa Sawit (PPKS), Jalan Brigjen Katamso. Musperin 2 berada di Gedung Badan Kerja Sama Perusahaan Perkebunan Sumatera (BKSPPS), Jalan Pemuda.
        <br><br>
        <strong>Tujuan</strong><br>
        Museum Perkebunan Indonesia bertujuan sebagai sarana rekreasi dan pariwisata bagi masyarakat. Museum Perkebunan Indonesia juga bertujuan untuk menambah ilmu pengetahuan mengenai kebun yang ada di Indonesia. Museum Perkebunan Indonesia memiliki slogan <span class="highlight">"Menghubungkan Masa Lalu dan Masa Depan"</span>.
    </p>
</div>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-home.js')
@endpush
