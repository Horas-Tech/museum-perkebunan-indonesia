@extends('layouts.user')
@section('title', 'Profil - Museum Perkebunan Indonesia')
@push('styles')
@vite('resources/css/musperin-user-profile.css')
@endpush

@section('content')
<!-- Carousel -->
@include('partials.user.carousel')

<!-- Profile Main Content -->
<main class="profile-container">
    <!-- Quick Navigation -->
    <nav class="profile-nav">
        <ul>
            <li><a href="#sejarah" class="nav-link active"><i class="fas fa-history"></i> Sejarah</a></li>
            <li><a href="#visi-misi" class="nav-link"><i class="fas fa-bullseye"></i> Visi Misi</a></li>
            <li><a href="#struktur" class="nav-link"><i class="fas fa-sitemap"></i> Struktur</a></li>
            <li><a href="#lokasi" class="nav-link"><i class="fas fa-map-marked-alt"></i> Lokasi</a></li>
            <li><a href="#prestasi" class="nav-link"><i class="fas fa-trophy"></i> Prestasi</a></li>
            <li><a href="#mitra" class="nav-link"><i class="fas fa-handshake"></i> Mitra</a></li>
        </ul>
    </nav>

    <!-- Sejarah Section -->
    <section id="sejarah" class="profile-section sejarah">
        <div class="section-header">
            <div class="timeline-icon">
                <i class="fas fa-history"></i>
            </div>
            <h2>Sejarah Museum</h2>
        </div>
        <div class="content-wrapper">
            <div class="history-timeline">
                @foreach($histories as $history)
                <div class="timeline-item">
                    <div class="timeline-year">{{ $history->year }}</div>
                    <div class="timeline-content">
                        <h3>{{ $history->title }}</h3>
                        <p>{{ $history->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @if($historyImages->count() > 0)
            <div class="history-gallery">
                @foreach($historyImages as $img)
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? 'Foto Sejarah' }}" loading="lazy" decoding="async">
                    @if($img->caption)<p>{{ $img->caption }}</p>@endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Visi Misi Section -->
    @if($visionMission)
    <section id="visi-misi" class="profile-section visi-misi">
        <div class="section-header">
            <div class="target-icon">
                <i class="fas fa-bullseye"></i>
            </div>
            <h2>Visi & Misi</h2>
        </div>
        <div class="vm-grid">
            <div class="vm-card visi">
                <div class="vm-icon"><i class="fas fa-eye"></i></div>
                <h3>Visi</h3>
                <p>{{ $visionMission->vision }}</p>
            </div>
            <div class="vm-card misi">
                <div class="vm-icon"><i class="fas fa-list-check"></i></div>
                <h3>Misi</h3>
                <ul>
                    @foreach($visionMission->missions as $mission)
                    <li><i class="fas fa-check"></i> {{ $mission }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
    @endif

    <!-- Struktur Organisasi -->
    <section id="struktur" class="profile-section struktur">
        <div class="section-header">
            <div class="org-icon">
                <i class="fas fa-sitemap"></i>
            </div>
            <h2>Struktur Organisasi</h2>
        </div>
        <div class="org-chart">
            @php
                $members = $orgMembers->where('is_staff', false)->groupBy('position_number');
                $staffGroups = $orgMembers->where('is_staff', true);
            @endphp

            @foreach($members as $posNum => $group)
            @php 
                $levelClass = '';
                if($posNum == 1) $levelClass = 'ketua';
                elseif($posNum == 2) $levelClass = 'wakil';
                else $levelClass = 'divisi';
            @endphp
            <div class="org-level {{ $levelClass }}">
                @foreach($group as $member)
                <div class="org-card">
                    <div class="org-avatar">
                        @if($member->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" loading="lazy" decoding="async">
                        @else
                        <i class="fas fa-user" aria-hidden="true"></i>
                        @endif
                    </div>
                    <h3>{{ $member->name }}</h3>
                    <p>{{ $member->position_title }}</p>
                    @if(!empty($member->details))
                    <div class="org-detail">
                        <p><i class="fas fa-info-circle"></i> {{ $member->details }}</p>
                    </div>
                    @elseif($posNum == 1)
                    <div class="org-detail">
                        <p><i class="fas fa-info-circle"></i> Memimpin Musperin</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endforeach
            
            @if($staffGroups->count() > 0)
            <div class="org-level staf">
                @foreach($staffGroups as $staff)
                <div class="org-card">
                    <div class="org-avatar">
                        @if($staff->photo)
                        <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->position_title }}" loading="lazy" decoding="async">
                        @else
                        <i class="fas fa-user-friends" aria-hidden="true"></i>
                        @endif
                    </div>
                    <h3>{{ $staff->position_title }}</h3>
                    @if($staff->staff_division)
                    <p>{{ $staff->staff_division }}</p>
                    @endif
                    @if($staff->staff_count)
                    <p>{{ $staff->staff_count }} Staff</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Lokasi Section -->
    <section id="lokasi" class="profile-section lokasi">
        <div class="section-header">
            <div class="map-icon"><i class="fas fa-map-marked-alt"></i></div>
            <h2>Lokasi Museum</h2>
        </div>
        <div class="lokasi-container">
            <div class="lokasi-tabs">
                @foreach($locations as $index => $location)
                <button class="tab-btn {{ $index == 0 ? 'active' : '' }}" data-tab="musperin{{ $index + 1 }}">{{ $location->name }}</button>
                @endforeach
            </div>
            
            @foreach($locations as $index => $location)
            <div class="lokasi-content {{ $index == 0 ? 'active' : '' }}" id="musperin{{ $index + 1 }}">
                <div class="lokasi-detail">
                    <h3><i class="fas {{ $index == 0 ? 'fa-university' : 'fa-building' }}"></i> {{ $location->name }}</h3>
                    <p><i class="fas fa-map-marker-alt"></i> {{ $location->address }}</p>
                    <p><i class="fas fa-clock"></i> Jam Operasional: {{ $location->operating_hours }}</p>
                    <p><i class="fas fa-phone"></i> {{ $location->phone }}</p>
                    @if($location->facilities)
                    <p><i class="fas fa-info-circle"></i> Fasilitas: {{ implode(', ', $location->facilities) }}</p>
                    @endif
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($location->address) }}" class="direction-btn" target="_blank" rel="noopener"><i class="fas fa-directions"></i> Dapatkan Petunjuk Arah</a>
                </div>
                <div class="lokasi-map">
                    @php($mapEmbedUrl = \App\Models\ProfileLocation::extractMapEmbedUrl($location->map_embed ?? null))
                    @if($mapEmbedUrl)
                    <iframe src="{{ $mapEmbedUrl }}" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @else
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d248.8834125907005!2d98.68917518874265!3d3.556448522145945!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30313049053a852d%3A0xabbdd59e512b1d5a!2sMuseum%20Perkebunan%20Indonesia%20(MUSPERIN-1)!5e0!3m2!1sid!2sid!4v1753561355621!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Prestasi Section -->
    @if($achievements->count() > 0)
    <section id="prestasi" class="profile-section">
        <div class="section-header">
            <div class="trophy-icon"><i class="fas fa-trophy"></i></div>
            <h2>Prestasi & Penghargaan</h2>
        </div>
        
        <div class="prestasi-container">
            <div class="prestasi-timeline">
                <div class="timeline-line"></div>
                <div class="prestasi-items">
                    @foreach($achievements as $achievement)
                    <div class="prestasi-item">
                        <div class="prestasi-year">{{ $achievement->year }}</div>
                        <div class="prestasi-image">
                            <img src="{{ Str::startsWith((string) $achievement->image, ['http://', 'https://']) ? $achievement->image : ($achievement->image ? asset('storage/' . $achievement->image) : 'https://images.unsplash.com/photo-1561070791-2526d30994b5?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&h=200&w=200') }}" alt="{{ $achievement->title }}" loading="lazy" decoding="async">
                        </div>
                        <div class="prestasi-content">
                            <h3>{{ $achievement->title }}</h3>
                            <p>{{ $achievement->description }}</p>
                            @if($achievement->category)
                            <span class="prestasi-badge">
                                {{ $achievement->category }}
                            </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Mitra Section -->
    @if($partners->count() > 0)
    <section id="mitra" class="profile-section mitra">
        <div class="section-header">
            <div class="partner-icon"><i class="fas fa-handshake"></i></div>
            <h2>Mitra Kami</h2>
        </div>
        <div class="mitra-carousel">
            @foreach($partners as $partner)
            <div class="mitra-item">
                @php($partnerWebp = \App\Services\ImageOptimizer::webpPath($partner->logo))
                <picture>
                    @if(\App\Services\ImageOptimizer::hasWebpVariant($partner->logo))
                    <source srcset="{{ asset('storage/' . $partnerWebp) }}" type="image/webp">
                    @endif
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" loading="lazy" decoding="async">
                </picture>
                <p>{{ $partner->name }}</p>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</main>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-profile.js')
@endpush
