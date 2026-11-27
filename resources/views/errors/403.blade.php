<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/tailwind.css')
</head>
<body class="musperin-error [--primary:#c62828] [--secondary:#ef5350] [--accent:#ffab91] min-h-screen bg-[#f8fff8] flex justify-center items-center relative overflow-hidden">
    <div class="background-pattern"></div>

    <div class="err-container text-center p-[1rem] max-w-[500px] relative z-[1]">
        <div class="error-card bg-[rgba(255,255,255,0.95)] [backdrop-filter:blur(12px)] rounded-[20px] py-[3rem] px-[2rem] max-768:py-[2rem] max-768:px-[1rem] [box-shadow:0_20px_40px_rgba(198,40,40,0.15)] border-[2px] border-[rgba(255,255,255,0.3)] relative overflow-hidden [transform-style:preserve-3d] [transition:transform_0.4s_cubic-bezier(0.4,0,0.2,1)] hover:[transform:translateY(-5px)_rotateX(1.5deg)_rotateY(-1.5deg)]">
            <svg class="shield-decoration shield-left absolute opacity-[0.1] pointer-events-none w-[180px] left-[-60px] top-[50%] [transform:translateY(-50%)] max-768:hidden" viewBox="0 0 100 100" fill="var(--primary)">
                <path d="M50 2.5L5 25v50l45 22.5L95 75V25L50 2.5zm0 7.5l40 20v40l-40 20-40-20V30l40-20zM25 40v20l25 12.5L75 60V40L50 27.5 25 40z"/>
            </svg>

            <svg class="security-icon w-[100px] h-[100px] max-768:w-[70px] max-768:h-[70px] mb-[1.5rem] [filter:drop-shadow(0_4px_6px_rgba(0,0,0,0.1))] text-[var(--primary)] [animation:errIconFloat_4s_ease-in-out_infinite]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
            </svg>

            <div class="error-code text-[6rem] max-768:text-[5rem] font-extrabold [background-image:linear-gradient(45deg,var(--primary),var(--secondary))] [-webkit-background-clip:text] bg-clip-text text-transparent leading-[1] mb-[0.5rem] [text-shadow:4px_4px_0_rgba(239,83,80,0.1)]">403</div>
            <h1 class="error-message text-[var(--primary)] text-[1.5rem] mb-[1.5rem] relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-[50%] after:[transform:translateX(-50%)] after:w-[60px] after:h-[3px] after:bg-[var(--accent)] after:rounded-[2px]">Akses Dilarang</h1>

            @php
                $warnItemCls = 'warning-item p-[1rem] bg-[rgba(255,235,238,0.4)] rounded-[12px] [backdrop-filter:blur(5px)] border border-[rgba(255,255,255,0.3)] [transition:all_0.3s_ease] hover:[transform:translateY(-4px)] hover:bg-[rgba(255,235,238,0.6)]';
                $warnIconCls = 'warning-icon w-[30px] h-[30px] mb-[0.5rem] text-[var(--primary)]';
                $warnTextCls = 'warning-text text-[#5c5c5c] text-[0.85rem]/[1.5]';
            @endphp
            <div class="warning-grid grid gap-[1rem] my-[2rem] mx-0 grid-cols-[repeat(auto-fit,minmax(180px,1fr))]">
                <div class="{{ $warnItemCls }}">
                    <svg class="{{ $warnIconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <p class="{{ $warnTextCls }}">Hak akses eksklusif untuk pengguna terdaftar</p>
                </div>

                <div class="{{ $warnItemCls }}">
                    <svg class="{{ $warnIconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286z" />
                    </svg>
                    <p class="{{ $warnTextCls }}">Pembatasan keamanan tingkat tinggi</p>
                </div>

                <div class="{{ $warnItemCls }}">
                    <svg class="{{ $warnIconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9.563C9 9.252 9.252 9 9.563 9h4.874c.311 0 .563.252.563.563v4.874c0 .311-.252.563-.563.563H9.563A.563.563 0 019 14.437V9.563z" />
                    </svg>
                    <p class="{{ $warnTextCls }}">Diperlukan verifikasi khusus</p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="home-btn [background:linear-gradient(135deg,var(--primary)_0%,var(--secondary)_100%)] text-white py-[0.8rem] px-[2rem] rounded-[40px] font-semibold no-underline inline-flex items-center gap-[10px] [transition:all_0.3s_cubic-bezier(0.4,0,0.2,1)] [box-shadow:0_8px_16px_rgba(198,40,40,0.2)] relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-[-100%] before:w-full before:h-full before:[background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent)] before:[transition:0.5s] hover:before:left-[100%] hover:[box-shadow:0_12px_24px_rgba(198,40,40,0.3)] hover:[transform:translateY(-2px)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Kembali ke Halaman Utama
            </a>

            <svg class="shield-decoration shield-right absolute opacity-[0.1] pointer-events-none w-[160px] right-[-60px] bottom-[25%] max-768:hidden" viewBox="0 0 100 100" fill="var(--secondary)">
                <path d="M50 2.5L5 25v50l45 22.5L95 75V25L50 2.5zm0 7.5l40 20v40l-40 20-40-20V30l40-20zM25 40v20l25 12.5L75 60V40L50 27.5 25 40z"/>
            </svg>
        </div>
    </div>
</body>
</html>
