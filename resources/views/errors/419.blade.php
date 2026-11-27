<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 Sesi Kedaluwarsa - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/tailwind.css')
</head>
<body class="musperin-error [--primary:#2e7d32] [--secondary:#81c784] [--accent:#ffd54f] min-h-screen bg-[#f8fff8] flex justify-center items-center relative overflow-hidden">
    <div class="background-animation"></div>

    <div class="err-container text-center p-[2rem] max-768:p-[1rem] max-w-[800px] relative z-[1]">
        <div class="error-card bg-[rgba(255,255,255,0.95)] rounded-[24px] max-768:rounded-[16px] py-[4rem] px-[3rem] max-768:py-[2rem] max-768:px-[1.5rem] [box-shadow:0_20px_50px_rgba(46,125,77,0.15)] [backdrop-filter:blur(10px)] border border-[rgba(129,199,132,0.3)] relative overflow-hidden [transform-style:preserve-3d] [transition:transform_0.3s_ease] hover:[transform:translateY(-5px)_rotateX(1deg)_rotateY(-1deg)]">
            <div class="logo-container mb-[2.5rem] relative">
                <picture>
                    <source srcset="{{ asset('images/errors/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/errors/logo.png') }}" alt="Museum Logo" class="museum-logo h-[100px] max-768:h-[80px] [filter:drop-shadow(0_4px_6px_rgba(0,0,0,0.1))] [transition:transform_0.3s_ease] hover:[transform:scale(1.05)_rotate(-2deg)]" width="150" height="150">
                </picture>
            </div>

            <div class="error-code text-[8rem] max-768:text-[5rem] font-bold [background-image:linear-gradient(45deg,var(--primary),var(--secondary))] [-webkit-background-clip:text] bg-clip-text text-transparent leading-[1] mb-[1.5rem] [text-shadow:4px_4px_0_rgba(129,199,132,0.15)] relative [animation:errFloat_3s_ease-in-out_infinite]">419</div>
            <h1 class="error-message text-[var(--primary)] text-[1.75rem] max-768:text-[1.4rem] mb-[2rem] relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-[50%] after:[transform:translateX(-50%)] after:w-[60px] after:h-[3px] after:bg-[var(--accent)] after:rounded-[2px]">Sesi Halaman Kedaluwarsa</h1>
            <p class="description text-[#455a64] text-[1.1rem]/[1.7] mb-[3rem] max-w-[600px] mx-auto relative p-[25px] bg-[#f8fff9] rounded-[12px] border border-[#e3f2e5] [box-shadow:0_8px_20px_rgba(46,125,77,0.05)]">
                <span class="description-header block text-[1.2rem] [background-image:linear-gradient(45deg,#2e7d32,#4caf50)] [-webkit-background-clip:text] bg-clip-text text-transparent font-semibold mb-[15px]">🌿 Oops! Sesi keamanan halaman ini telah habis karena terlalu lama tidak aktif.</span>

                <span class="explore-text block mt-[20px] italic text-[#668c6a] font-medium leading-[1.4]">
                    Silakan kembali ke halaman sebelumnya dan muat ulang halaman sebelum mengirim ulang formulir.
                </span>
            </p>

            @php
                $previousUrl = url()->previous();
                $previousHost = $previousUrl ? parse_url($previousUrl, PHP_URL_HOST) : null;
                $safeBackUrl = ($previousUrl && $previousHost === request()->getHost() && $previousUrl !== url()->current())
                    ? $previousUrl
                    : route('home');
            @endphp
            <a href="{{ $safeBackUrl }}" class="home-btn [background:linear-gradient(135deg,var(--primary)_0%,var(--secondary)_100%)] text-white py-[1rem] px-[2.5rem] rounded-[50px] font-semibold no-underline inline-flex items-center gap-[12px] [transition:all_0.3s_cubic-bezier(0.4,0,0.2,1)] [box-shadow:0_10px_20px_rgba(46,125,77,0.2)] relative overflow-hidden [border:none] cursor-pointer mt-[1.5rem] before:content-[''] before:absolute before:top-0 before:left-[-100%] before:w-full before:h-full before:[background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent)] before:[transition:0.5s] hover:before:left-[100%] hover:[box-shadow:0_15px_30px_rgba(46,125,77,0.3)] hover:[transform:translateY(-3px)] active:[transform:scale(0.98)]">
                Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</body>
</html>
