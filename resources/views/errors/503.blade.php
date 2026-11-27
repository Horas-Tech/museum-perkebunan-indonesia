<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 Pemeliharaan Sistem - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/tailwind.css')
</head>
<body class="musperin-error [--primary:#2e7d32] [--secondary:#81c784] [--accent:#ffd54f] [--error:#d32f2f] min-h-screen bg-[#f8fff8] flex justify-center items-center relative overflow-hidden">
    <div class="background-animation"></div>

    <div class="err-container text-center p-[2rem] max-768:p-[1rem] max-w-[800px] relative z-[1]">
        <div class="error-card bg-[rgba(255,255,255,0.95)] rounded-[24px] max-768:rounded-[16px] px-[3rem] py-[4rem] max-768:px-[1.5rem] max-768:py-[2rem] [box-shadow:0_20px_50px_rgba(211,47,47,0.15)] [backdrop-filter:blur(10px)] border border-[rgba(239,154,154,0.3)] relative overflow-hidden [transform-style:preserve-3d] [transition:transform_0.3s_ease] hover:[transform:translateY(-5px)_rotateX(1deg)_rotateY(-1deg)]">
            <div class="error-code text-[8rem] max-768:text-[5rem] font-bold [background-image:linear-gradient(45deg,var(--error),#f44336)] [-webkit-background-clip:text] bg-clip-text text-transparent leading-[1] mb-[1.5rem] [text-shadow:4px_4px_0_rgba(239,154,154,0.15)] relative [animation:errFloat_3s_ease-in-out_infinite]">503</div>
            <h1 class="error-message text-[var(--error)] text-[1.75rem] max-768:text-[1.4rem] mb-[2rem] relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-[50%] after:[transform:translateX(-50%)] after:w-[60px] after:h-[3px] after:bg-[var(--accent)] after:rounded-[2px]">Sedang Dalam Pemeliharaan</h1>
            <p class="description text-[#455a64] text-[1.1rem] leading-[1.7] mb-[3rem] max-w-[600px] mx-auto relative p-[25px] bg-[#fff8f8] rounded-[12px] border border-[#ffebee] [box-shadow:0_8px_20px_rgba(211,47,47,0.05)]">
                <span class="description-header block text-[1.2rem] [background-image:linear-gradient(45deg,#d32f2f,#f44336)] [-webkit-background-clip:text] bg-clip-text text-transparent font-semibold mb-[15px]">🌿 Website Museum Perkebunan Indonesia sedang dalam pemeliharaan terjadwal.</span>

                <span class="explore-text block mt-[20px] italic text-[#8c6666] font-medium leading-[1.4]">
                    Kami akan segera kembali melayani Anda. Terima kasih atas kesabaran Anda! 🍃
                </span>
            </p>

            <a href="{{ route('home') }}" class="home-btn [background:linear-gradient(135deg,var(--error)_0%,#f44336_100%)] text-white px-[2.5rem] py-[1rem] rounded-[50px] font-semibold no-underline inline-flex items-center gap-[12px] [transition:all_0.3s_cubic-bezier(0.4,0,0.2,1)] [box-shadow:0_10px_20px_rgba(211,47,47,0.2)] relative overflow-hidden [border:none] cursor-pointer mt-[1.5rem] before:content-[''] before:absolute before:top-0 before:left-[-100%] before:w-full before:h-full before:[background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent)] before:[transition:0.5s] hover:before:left-[100%] hover:[box-shadow:0_15px_30px_rgba(211,47,47,0.3)] hover:[transform:translateY(-3px)] active:[transform:scale(0.98)]">
                Coba Muat Ulang
            </a>
        </div>
    </div>
</body>
</html>
