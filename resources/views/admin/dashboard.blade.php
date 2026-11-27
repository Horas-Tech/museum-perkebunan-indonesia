@extends('layouts.admin')
@section('title', 'Dashboard — Admin Musperin')
@section('breadcrumb', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/admin_home.css') }}">
@endpush

@section('content')
    @php
        $user = auth()->user();
        $displayName = $user->full_name ?? $user->username ?? 'Admin';
        $role = $user->role ?? 'staff';
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $now = now();
        $todayLabel = $days[$now->dayOfWeek] . ', ' . $now->day . ' ' . $months[$now->month - 1] . ' ' . $now->year;
    @endphp

    {{-- Hero Welcome Banner --}}
    <section class="dash-hero">
        <div class="dash-hero-content">
            <div class="dash-hero-eyebrow">
                <i class="fas fa-calendar-day" aria-hidden="true"></i>
                <span>{{ $todayLabel }}</span>
                <span class="dash-hero-dot" aria-hidden="true"></span>
                <span>Role: {{ ucfirst($role) }}</span>
            </div>
            <h1 class="dash-hero-title">Selamat Datang, {{ $displayName }}</h1>
            <p class="dash-hero-desc">
                Pantau statistik kunjungan dan kelola koleksi, berita, kegiatan, serta profil Museum Perkebunan Indonesia dari satu tempat.
            </p>
        </div>

        <div class="dash-quick-actions">
            <a href="{{ route('admin.collections.create') }}" class="dash-quick-btn dash-quick-primary">
                <i class="fas fa-plus"></i> Tambah Koleksi
            </a>
            <a href="{{ route('admin.news.create') }}" class="dash-quick-btn">
                <i class="fas fa-pen-nib"></i> Tulis Berita
            </a>
            <a href="{{ route('admin.activities.create') }}" class="dash-quick-btn">
                <i class="fas fa-calendar-plus"></i> Buat Kegiatan
            </a>
        </div>
    </section>

    {{-- KPI Stat Cards --}}
    <section class="dash-stats-grid" aria-label="Ringkasan Statistik">
        <div class="dash-stat-card stat-highlight">
            <div class="dash-stat-icon icon-green">
                <i class="fas fa-users"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Pengunjung Bulan Ini</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($monthlyVisitors ?? 0, 0, ',', '.') }}</strong>
            </div>
        </div>

        <a href="{{ route('admin.collections.index') }}" class="dash-stat-card dash-stat-link">
            <div class="dash-stat-icon icon-green">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Total Koleksi</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($totalCollections ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="fas fa-chevron-right dash-stat-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.activities.index') }}" class="dash-stat-card dash-stat-link">
            <div class="dash-stat-icon icon-gold">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Total Kegiatan</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($totalActivities ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="fas fa-chevron-right dash-stat-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.news.index') }}" class="dash-stat-card dash-stat-link">
            <div class="dash-stat-icon icon-info">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Total Berita</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($totalNews ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="fas fa-chevron-right dash-stat-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.profile.index') }}" class="dash-stat-card dash-stat-link">
            <div class="dash-stat-icon icon-green">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Jumlah Pegawai</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($totalEmployees ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="fas fa-chevron-right dash-stat-arrow" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.carousels.index') }}" class="dash-stat-card dash-stat-link">
            <div class="dash-stat-icon icon-gold">
                <i class="fas fa-images"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Banner Carousel</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($totalCarousels ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="fas fa-chevron-right dash-stat-arrow" aria-hidden="true"></i>
        </a>

        <div class="dash-stat-card">
            <div class="dash-stat-icon icon-info">
                <i class="fas fa-share-nodes"></i>
            </div>
            <div class="dash-stat-body">
                <span class="dash-stat-label">Total Share</span>
                <strong class="dash-stat-value adm-tabular">{{ number_format($totalShares ?? 0, 0, ',', '.') }}</strong>
            </div>
        </div>

        @if(in_array($role, ['owner', 'admin']))
            <a href="{{ route('admin.accounts.index') }}" class="dash-stat-card dash-stat-link">
                <div class="dash-stat-icon icon-neutral">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="dash-stat-body">
                    <span class="dash-stat-label">Jumlah Akun</span>
                    <strong class="dash-stat-value adm-tabular">{{ number_format($totalAccounts ?? 0, 0, ',', '.') }}</strong>
                </div>
                <i class="fas fa-chevron-right dash-stat-arrow" aria-hidden="true"></i>
            </a>
        @else
            <div class="dash-stat-card">
                <div class="dash-stat-icon icon-neutral">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="dash-stat-body">
                    <span class="dash-stat-label">Jumlah Akun</span>
                    <strong class="dash-stat-value adm-tabular">{{ number_format($totalAccounts ?? 0, 0, ',', '.') }}</strong>
                </div>
            </div>
        @endif
    </section>

    {{-- Visitor Chart Card --}}
    <section class="adm-card dash-chart-card">
        <div class="dash-chart-header">
            <div>
                <h2 class="adm-card-title">
                    <i class="fas fa-chart-area"></i>
                    <span>Grafik Pengunjung Hari Ini</span>
                </h2>
                <p class="dash-chart-subtitle">Distribusi kunjungan website Musperin per interval waktu hari ini.</p>
            </div>
            <div class="dash-today-pill">
                <span class="dash-live-dot" aria-hidden="true"></span>
                <span>Hari ini:</span>
                <strong id="todayVisitorCount" class="adm-tabular">0</strong>
                <span>kunjungan</span>
            </div>
        </div>

        <div class="dash-chart-canvas-wrap">
            <canvas id="visitorChart"></canvas>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('visitorChart');
            if (!canvas || typeof Chart === 'undefined') return;

            function renderVisitorChart(labels, values) {
                const ctx = canvas.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 320);
                gradient.addColorStop(0, 'rgba(46, 125, 50, 0.24)');
                gradient.addColorStop(1, 'rgba(46, 125, 50, 0.01)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Pengunjung',
                            data: values,
                            backgroundColor: gradient,
                            borderColor: '#2E7D32',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#FFFFFF',
                            pointBorderColor: '#2E7D32',
                            pointBorderWidth: 2.5,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#2E7D32',
                            pointHoverBorderColor: '#FFFFFF',
                            tension: 0.38,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#143322',
                                titleColor: '#F4C98B',
                                bodyColor: '#FFFFFF',
                                padding: 12,
                                cornerRadius: 10,
                                displayColors: false,
                                callbacks: {
                                    label: function (ctx) {
                                        return ctx.parsed.y.toLocaleString('id-ID') + ' pengunjung';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: '#ECEFE9' },
                                ticks: {
                                    precision: 0,
                                    color: '#66756C',
                                    font: { size: 12 }
                                }
                            },
                            x: {
                                border: { display: false },
                                grid: { display: false },
                                ticks: {
                                    color: '#66756C',
                                    font: { size: 12 }
                                }
                            }
                        }
                    }
                });
            }

            fetch('{{ route("admin.visitors.today") }}')
                .then(res => res.json())
                .then(data => {
                    const labels = data.labels || ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'];
                    const values = data.values || [0, 0, 0, 0, 0, 0];
                    const total = values.reduce((a, b) => a + b, 0);
                    const countEl = document.getElementById('todayVisitorCount');
                    if (countEl) countEl.textContent = total.toLocaleString('id-ID');
                    renderVisitorChart(labels, values);
                })
                .catch(err => {
                    console.error('Gagal memuat data pengunjung:', err);
                    renderVisitorChart(['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'], [0, 0, 0, 0, 0, 0]);
                });
        });
    </script>
@endpush
