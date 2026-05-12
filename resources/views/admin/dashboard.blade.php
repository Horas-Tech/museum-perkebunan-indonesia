@extends('layouts.admin')
@section('title', 'Dashboard - Admin Musperin')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/admin_home.css') }}">
@endpush

@section('full_content')
    <div class="content" id="content">
        <div class="main-content">

            {{-- Flash Messages (inline karena pakai full_content) --}}
            @if(session('success'))
                <div class="alert alert-success"
                    style="background:#d4edda;color:#155724;padding:12px 20px;border-radius:8px;margin-bottom:16px;border-left:4px solid #28a745;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error"
                    style="background:#f8d7da;color:#721c24;padding:12px 20px;border-radius:8px;margin-bottom:16px;border-left:4px solid #dc3545;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Header --}}
            <div class="header">
                <h1>Selamat Datang Admin</h1>
            </div>

            {{-- Welcome message --}}
            <div class="welcome-message">
                Selamat datang di Admin Panel Museum Perkebunan Indonesia. Kelola koleksi, kegiatan, berita, dan data
                pegawai
                dengan mudah melalui panel ini untuk memberikan pengalaman terbaik bagi pengunjung website Musperin.
            </div>

            {{-- Dashboard grid --}}
            <div class="dashboard-grid">
                <div class="card">
                    <i class="fas fa-users icon"></i>
                    <h3>Pengunjung Bulan ini</h3>
                    <p>{{ number_format($monthlyVisitors ?? 0) }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-user-tie icon"></i>
                    <h3>Jumlah Akun</h3>
                    <p>{{ $totalAccounts ?? 0 }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-calendar-check icon"></i>
                    <h3>Banyak Kegiatan</h3>
                    <p>{{ $totalActivities ?? 0 }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-book-open icon"></i>
                    <h3>Banyak Koleksi</h3>
                    <p>{{ $totalCollections ?? 0 }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-newspaper icon"></i>
                    <h3>Banyak Berita</h3>
                    <p>{{ $totalNews ?? 0 }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-user-friends icon"></i>
                    <h3>Jumlah Pegawai</h3>
                    <p>{{ $totalEmployees ?? 0 }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-share icon"></i>
                    <h3>Total Share</h3>
                    <p>{{ number_format($totalShares ?? 0) }}</p>
                </div>
                <div class="card">
                    <i class="fas fa-images icon"></i>
                    <h3>Jumlah Carousel</h3>
                    <p>{{ $totalCarousels ?? 0 }}</p>
                </div>
            </div>

            {{-- Chart container --}}
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Grafik Pengunjung Hari Ini</h3>
                    <div class="visitor-count">
                        Jumlah Pengunjung Hari ini: <span id="todayVisitorCount">0</span>
                    </div>
                </div>
                <canvas id="visitorChart"></canvas>
            </div>

            <div class="copyright-footer">
                © {{ date('Y') }} Musperin Admin Panel. All rights reserved.
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Fetch data dari endpoint visitor
            fetch('{{ route("admin.visitors.today") }}')
                .then(res => res.json())
                .then(data => {
                    // Update angka total pengunjung hari ini
                    const total = (data.values || []).reduce((a, b) => a + b, 0);
                    const countEl = document.getElementById('todayVisitorCount');
                    if (countEl) countEl.textContent = total.toLocaleString('id-ID');

                    // Render chart dengan style PERSIS seperti versi statis
                    const ctx = document.getElementById('visitorChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: data.labels || ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
                            datasets: [{
                                label: 'Pengunjung',
                                data: data.values || [0, 0, 0, 0, 0, 0],
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'top' }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(0,0,0,0.05)' },
                                    ticks: { stepSize: 1 }
                                },
                                x: {
                                    grid: { display: false }
                                }
                            }
                        }
                    });
                })
                .catch(err => {
                    console.error('Gagal memuat data pengunjung:', err);
                    // Fallback: tetap render chart kosong supaya tidak blank
                    const ctx = document.getElementById('visitorChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
                            datasets: [{
                                label: 'Pengunjung',
                                data: [0, 0, 0, 0, 0, 0],
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'top' } },
                            scales: {
                                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                                x: { grid: { display: false } }
                            }
                        }
                    });
                });
        });
    </script>
@endpush