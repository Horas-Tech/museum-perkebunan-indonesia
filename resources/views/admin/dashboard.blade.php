@extends('layouts.admin')
@section('title', 'Dashboard — Admin Musperin')
@section('breadcrumb', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $displayName = $user->full_name ?? $user->username ?? 'Admin';
        $role = $user->role ?? 'staff';
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $now = now();
        $todayLabel = $days[$now->dayOfWeek] . ', ' . $now->day . ' ' . $months[$now->month - 1] . ' ' . $now->year;

        $quickBtnBase = 'dash-quick-btn inline-flex items-center gap-[7px] py-[10px] px-[16px] rounded-[10px] text-[0.84rem] font-semibold no-underline border [backdrop-filter:blur(6px)] [transition:all_0.22s_cubic-bezier(0.22,1,0.36,1)] hover:[transform:translateY(-1px)] max-520:flex-1 max-520:justify-center';
        $quickBtnPrimary = $quickBtnBase . ' dash-quick-primary bg-white text-adm-primary-deep border-white [box-shadow:0_4px_12px_rgba(0,0,0,0.14)] hover:bg-[#F4F9F5] hover:text-adm-primary-dark';
        $quickBtnDefault = $quickBtnBase . ' bg-[rgba(255,255,255,0.12)] text-white border-[rgba(255,255,255,0.22)] hover:bg-[rgba(255,255,255,0.22)] hover:text-white';

        $statCardBase = 'dash-stat-card rounded-[var(--adm-radius-lg)] p-[20px] flex items-center gap-[15px] [box-shadow:var(--adm-shadow-sm)] no-underline text-inherit [transition:transform_0.22s_cubic-bezier(0.22,1,0.36,1),box-shadow_0.22s_cubic-bezier(0.22,1,0.36,1),border-color_0.22s_cubic-bezier(0.22,1,0.36,1)]';
        $statCardDefault = $statCardBase . ' bg-adm-surface border border-adm-border';
        $statCardLink = $statCardDefault . ' group dash-stat-link hover:[transform:translateY(-2px)] hover:[box-shadow:var(--adm-shadow-md)] hover:border-adm-primary-border';
        $statCardHighlight = $statCardBase . ' stat-highlight border border-adm-primary-border [background:linear-gradient(180deg,#FFFFFF_0%,#F4FAF5_100%)]';

        $statIconBase = 'dash-stat-icon w-[48px] h-[48px] rounded-[13px] inline-flex items-center justify-center text-[1.15rem] shrink-0';
        $statBodyCls = 'dash-stat-body flex-1 min-w-0 flex flex-col gap-[3px]';
        $statLabelCls = 'dash-stat-label text-[0.8rem] font-medium text-adm-text-muted whitespace-nowrap overflow-hidden text-ellipsis';
        $statValueCls = 'dash-stat-value adm-tabular text-[1.55rem]/[1.15] font-bold text-adm-text';
        $statArrowCls = 'fas fa-chevron-right dash-stat-arrow text-[0.78rem] text-adm-text-light [transition:transform_0.22s_cubic-bezier(0.22,1,0.36,1),color_0.22s_cubic-bezier(0.22,1,0.36,1)] group-hover:[transform:translateX(3px)] group-hover:text-adm-primary';
    @endphp

    {{-- Hero Welcome Banner --}}
    <section class="dash-hero relative overflow-hidden [background:linear-gradient(135deg,#143322_0%,#1F5432_58%,#2E7D32_100%)] text-white rounded-[var(--adm-radius-xl)] py-[28px] px-[32px] mb-[24px] flex items-end justify-between gap-[24px] flex-wrap [box-shadow:0_12px_28px_rgba(20,51,34,0.16)] after:content-[''] after:absolute after:right-[-60px] after:top-[-60px] after:w-[240px] after:h-[240px] after:rounded-[50%] after:[background:radial-gradient(circle,rgba(200,137,59,0.25)_0%,rgba(200,137,59,0)_70%)] after:pointer-events-none max-768:py-[22px] max-768:px-[20px] max-768:rounded-[var(--adm-radius-lg)]">
        <div class="dash-hero-content relative z-[1] max-w-[640px]">
            <div class="dash-hero-eyebrow inline-flex items-center gap-[8px] text-[0.78rem] font-semibold text-[#D7E7DD] bg-[rgba(255,255,255,0.1)] border border-[rgba(255,255,255,0.16)] py-[5px] px-[12px] rounded-[999px] mb-[12px]">
                <i class="fas fa-calendar-day text-[#F4C98B]" aria-hidden="true"></i>
                <span>{{ $todayLabel }}</span>
                <span class="dash-hero-dot w-[4px] h-[4px] rounded-[50%] bg-[#F4C98B]" aria-hidden="true"></span>
                <span>Role: {{ ucfirst($role) }}</span>
            </div>
            <h1 class="dash-hero-title mt-0 mx-0 mb-[8px] font-adm-serif text-[1.85rem]/[1.2] font-bold text-white max-768:text-[1.45rem]">Selamat Datang, {{ $displayName }}</h1>
            <p class="dash-hero-desc m-0 text-[0.92rem]/[1.6] text-[rgba(255,255,255,0.84)]">
                Pantau statistik kunjungan dan kelola koleksi, berita, kegiatan, serta profil Museum Perkebunan Indonesia dari satu tempat.
            </p>
        </div>

        <div class="dash-quick-actions relative z-[1] flex items-center gap-[10px] flex-wrap max-520:w-full">
            <a href="{{ route('admin.collections.create') }}" class="{{ $quickBtnPrimary }}">
                <i class="fas fa-plus"></i> Tambah Koleksi
            </a>
            <a href="{{ route('admin.news.create') }}" class="{{ $quickBtnDefault }}">
                <i class="fas fa-pen-nib"></i> Tulis Berita
            </a>
            <a href="{{ route('admin.activities.create') }}" class="{{ $quickBtnDefault }}">
                <i class="fas fa-calendar-plus"></i> Buat Kegiatan
            </a>
        </div>
    </section>

    {{-- KPI Stat Cards --}}
    <section class="dash-stats-grid grid grid-cols-[repeat(4,minmax(0,1fr))] gap-[16px] mb-[24px] max-1180:grid-cols-[repeat(2,minmax(0,1fr))] max-520:grid-cols-1" aria-label="Ringkasan Statistik">
        <div class="{{ $statCardHighlight }}">
            <div class="{{ $statIconBase }} icon-green bg-adm-primary-soft text-adm-primary">
                <i class="fas fa-users"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Pengunjung Bulan Ini</span>
                <strong class="{{ $statValueCls }}">{{ number_format($monthlyVisitors ?? 0, 0, ',', '.') }}</strong>
            </div>
        </div>

        <a href="{{ route('admin.collections.index') }}" class="{{ $statCardLink }}">
            <div class="{{ $statIconBase }} icon-green bg-adm-primary-soft text-adm-primary">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Total Koleksi</span>
                <strong class="{{ $statValueCls }}">{{ number_format($totalCollections ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="{{ $statArrowCls }}" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.activities.index') }}" class="{{ $statCardLink }}">
            <div class="{{ $statIconBase }} icon-gold bg-adm-accent-soft text-adm-accent-dark">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Total Kegiatan</span>
                <strong class="{{ $statValueCls }}">{{ number_format($totalActivities ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="{{ $statArrowCls }}" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.news.index') }}" class="{{ $statCardLink }}">
            <div class="{{ $statIconBase }} icon-info bg-adm-info-bg text-adm-info">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Total Berita</span>
                <strong class="{{ $statValueCls }}">{{ number_format($totalNews ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="{{ $statArrowCls }}" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.profile.index') }}" class="{{ $statCardLink }}">
            <div class="{{ $statIconBase }} icon-green bg-adm-primary-soft text-adm-primary">
                <i class="fas fa-user-friends"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Jumlah Pegawai</span>
                <strong class="{{ $statValueCls }}">{{ number_format($totalEmployees ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="{{ $statArrowCls }}" aria-hidden="true"></i>
        </a>

        <a href="{{ route('admin.carousels.index') }}" class="{{ $statCardLink }}">
            <div class="{{ $statIconBase }} icon-gold bg-adm-accent-soft text-adm-accent-dark">
                <i class="fas fa-images"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Banner Carousel</span>
                <strong class="{{ $statValueCls }}">{{ number_format($totalCarousels ?? 0, 0, ',', '.') }}</strong>
            </div>
            <i class="{{ $statArrowCls }}" aria-hidden="true"></i>
        </a>

        <div class="{{ $statCardDefault }}">
            <div class="{{ $statIconBase }} icon-info bg-adm-info-bg text-adm-info">
                <i class="fas fa-share-nodes"></i>
            </div>
            <div class="{{ $statBodyCls }}">
                <span class="{{ $statLabelCls }}">Total Share</span>
                <strong class="{{ $statValueCls }}">{{ number_format($totalShares ?? 0, 0, ',', '.') }}</strong>
            </div>
        </div>

        @if(in_array($role, ['owner', 'admin']))
            <a href="{{ route('admin.accounts.index') }}" class="{{ $statCardLink }}">
                <div class="{{ $statIconBase }} icon-neutral bg-adm-surface-muted text-adm-text-secondary">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="{{ $statBodyCls }}">
                    <span class="{{ $statLabelCls }}">Jumlah Akun</span>
                    <strong class="{{ $statValueCls }}">{{ number_format($totalAccounts ?? 0, 0, ',', '.') }}</strong>
                </div>
                <i class="{{ $statArrowCls }}" aria-hidden="true"></i>
            </a>
        @else
            <div class="{{ $statCardDefault }}">
                <div class="{{ $statIconBase }} icon-neutral bg-adm-surface-muted text-adm-text-secondary">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="{{ $statBodyCls }}">
                    <span class="{{ $statLabelCls }}">Jumlah Akun</span>
                    <strong class="{{ $statValueCls }}">{{ number_format($totalAccounts ?? 0, 0, ',', '.') }}</strong>
                </div>
            </div>
        @endif
    </section>

    {{-- Visitor Chart Card --}}
    <section class="adm-card dash-chart-card">
        <div class="dash-chart-header flex items-start justify-between gap-[16px] flex-wrap mb-[20px]">
            <div>
                <h2 class="adm-card-title">
                    <i class="fas fa-chart-area"></i>
                    <span>Grafik Pengunjung Hari Ini</span>
                </h2>
                <p class="dash-chart-subtitle mt-[4px] mx-0 mb-0 text-[0.84rem] text-adm-text-muted">Distribusi kunjungan website Musperin per interval waktu hari ini.</p>
            </div>
            <div class="dash-today-pill inline-flex items-center gap-[7px] py-[8px] px-[14px] rounded-[999px] bg-adm-primary-soft border border-adm-primary-border text-adm-primary-dark text-[0.84rem] font-medium">
                <span class="dash-live-dot w-[8px] h-[8px] rounded-[50%] bg-adm-primary [box-shadow:0_0_0_3px_rgba(46,125,50,0.22)]" aria-hidden="true"></span>
                <span>Hari ini:</span>
                <strong id="todayVisitorCount" class="adm-tabular text-[1rem] font-bold">0</strong>
                <span>kunjungan</span>
            </div>
        </div>

        <div class="dash-chart-canvas-wrap relative h-[320px] max-768:h-[250px] w-full">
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
