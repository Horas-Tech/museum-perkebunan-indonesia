<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/errors/403.css') }}">
</head>
<body>
    <div class="background-pattern"></div>

    <div class="container">
        <div class="error-card">
            <svg class="shield-decoration shield-left" viewBox="0 0 100 100" fill="var(--primary)">
                <path d="M50 2.5L5 25v50l45 22.5L95 75V25L50 2.5zm0 7.5l40 20v40l-40 20-40-20V30l40-20zM25 40v20l25 12.5L75 60V40L50 27.5 25 40z"/>
            </svg>

            <svg class="security-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
            </svg>

            <div class="error-code">403</div>
            <h1 class="error-message">Akses Dilarang</h1>

            <div class="warning-grid">
                <div class="warning-item">
                    <svg class="warning-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <p class="warning-text">Hak akses eksklusif untuk pengguna terdaftar</p>
                </div>

                <div class="warning-item">
                    <svg class="warning-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286z" />
                    </svg>
                    <p class="warning-text">Pembatasan keamanan tingkat tinggi</p>
                </div>

                <div class="warning-item">
                    <svg class="warning-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9.563C9 9.252 9.252 9 9.563 9h4.874c.311 0 .563.252.563.563v4.874c0 .311-.252.563-.563.563H9.563A.563.563 0 019 14.437V9.563z" />
                    </svg>
                    <p class="warning-text">Diperlukan verifikasi khusus</p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="home-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Kembali ke Halaman Utama
            </a>

            <svg class="shield-decoration shield-right" viewBox="0 0 100 100" fill="var(--secondary)">
                <path d="M50 2.5L5 25v50l45 22.5L95 75V25L50 2.5zm0 7.5l40 20v40l-40 20-40-20V30l40-20zM25 40v20l25 12.5L75 60V40L50 27.5 25 40z"/>
            </svg>
        </div>
    </div>
</body>
</html>
