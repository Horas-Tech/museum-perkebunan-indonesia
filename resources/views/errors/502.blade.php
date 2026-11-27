<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>502 Bad Gateway - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/tailwind.css')
</head>
<body class="musperin-error [--primary:#FF9800] [--secondary:#FFB74D] [--accent:#FFD54F] [--dark:#F57C00] min-h-screen [background:linear-gradient(135deg,#fff8f1_0%,#fffdf8_100%)] flex justify-center items-center relative overflow-hidden">
    @php
        $cloudBase = 'cloud absolute bg-[rgba(255,255,255,0.9)] rounded-[50%] [box-shadow:0_5px_15px_rgba(0,0,0,0.05)] [filter:blur(1px)] opacity-80';
        $reason502Cls = "reason-bullet inline-flex items-center gap-[8px] bg-[#fff3e0] px-[15px] py-[8px] rounded-[20px] [font-size:0.95em] [transition:all_0.3s_ease] hover:[transform:translateY(-2px)] hover:[box-shadow:0_4px_10px_rgba(255,152,0,0.1)] before:content-['•'] before:text-[#F57C00] before:[font-size:1.4em] before:leading-[1]";
        $btn502Base = "home-btn text-white px-[2.5rem] py-[1rem] rounded-[50px] font-semibold no-underline inline-flex items-center gap-[12px] [transition:all_0.3s_cubic-bezier(0.4,0,0.2,1)] [box-shadow:0_10px_20px_rgba(255,152,0,0.25)] relative overflow-hidden [border:none] cursor-pointer mt-[1.5rem] before:content-[''] before:absolute before:top-0 before:left-[-100%] before:w-full before:h-full before:[background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent)] before:[transition:0.5s] hover:before:left-[100%] hover:[box-shadow:0_15px_30px_rgba(255,152,0,0.35)] hover:[transform:translateY(-3px)] active:[transform:scale(0.98)]";
    @endphp
    <div class="background-animation">
        <div class="{{ $cloudBase }} cloud-1 w-[100px] h-[40px] top-[10%] left-[5%] [animation:errDrift_25s_linear_-5s_infinite]"></div>
        <div class="{{ $cloudBase }} cloud-2 w-[150px] h-[50px] top-[25%] right-[10%] [animation:errDrift_30s_linear_-10s_infinite]"></div>
        <div class="{{ $cloudBase }} cloud-3 w-[80px] h-[30px] bottom-[20%] left-[15%] [animation:errDrift_20s_linear_-7s_infinite]"></div>
    </div>

    <div class="err-container text-center p-[2rem] max-768:p-[1rem] max-w-[800px] relative z-[1]">
        <div class="error-card bg-[rgba(255,255,255,0.97)] rounded-[24px] max-768:rounded-[16px] px-[3rem] py-[4rem] max-768:px-[1.5rem] max-768:py-[2rem] [box-shadow:0_20px_50px_rgba(255,152,0,0.2)] [backdrop-filter:blur(10px)] border border-[rgba(255,183,77,0.4)] relative overflow-hidden [transform-style:preserve-3d] [transition:transform_0.3s_ease] hover:[transform:translateY(-5px)_rotateX(1deg)_rotateY(-1deg)]">
            <div class="leaf-container absolute w-full h-full top-0 left-0 pointer-events-none z-[-1]">
                <svg class="leaf leaf-1 absolute opacity-[0.15] [animation:errFloat_4s_ease-in-out_infinite] [animation-delay:0.5s] w-[120px] top-[-30px] right-[-30px] [transform:rotate(45deg)]" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path fill="var(--primary)" d="M50,0 Q60,30 50,60 Q40,90 50,100 Q60,90 70,60 Q80,30 90,0 Q70,20 50,0 Z"/>
                </svg>
                <svg class="leaf leaf-2 absolute opacity-[0.15] [animation:errFloat_4s_ease-in-out_infinite] [animation-delay:1s] w-[160px] bottom-[-60px] left-[-60px] [transform:rotate(-20deg)]" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path fill="var(--secondary)" d="M50,0 Q60,30 50,60 Q40,90 50,100 Q60,90 70,60 Q80,30 90,0 Q70,20 50,0 Z"/>
                </svg>
            </div>

            <div class="logo-container mb-[2.5rem] relative">
                <div class="gateway-icon relative w-[180px] h-[120px] mt-0 mx-auto mb-[30px] max-768:[transform:scale(0.8)]">
                    <div class="server server-left absolute w-[60px] h-[80px] bg-[#FFB74D] rounded-[8px] [box-shadow:0_5px_15px_rgba(0,0,0,0.1)] left-[20px] top-[20px]">
                        <div class="server-detail server-line absolute bg-[rgba(255,255,255,0.3)] w-[80%] h-[6px] top-[20px] left-[10%] rounded-[3px]"></div>
                        <div class="server-detail server-light absolute w-[10px] h-[10px] rounded-[50%] bg-[#4CAF50] top-[40px] left-[45%]"></div>
                        <div class="server-detail server-light red absolute w-[10px] h-[10px] rounded-[50%] bg-[#F44336] top-[60px] left-[45%]"></div>
                    </div>
                    <div class="server server-right absolute w-[60px] h-[80px] bg-[#FFB74D] rounded-[8px] [box-shadow:0_5px_15px_rgba(0,0,0,0.1)] right-[20px] top-[20px]">
                        <div class="server-detail server-line absolute bg-[rgba(255,255,255,0.3)] w-[80%] h-[6px] top-[20px] left-[10%] rounded-[3px]"></div>
                        <div class="server-detail server-light absolute w-[10px] h-[10px] rounded-[50%] bg-[#4CAF50] top-[40px] left-[45%]"></div>
                        <div class="server-detail server-light absolute w-[10px] h-[10px] rounded-[50%] bg-[#4CAF50] top-[40px] left-[45%]"></div>
                    </div>
                    <div class="connection connection-1 absolute h-[8px] bg-[#FF9800] top-[50%] [transform:translateY(-50%)] [animation:errPulse_1.5s_infinite] [animation-delay:0s] rounded-[4px] w-[30px] left-[80px]"></div>
                    <div class="connection connection-2 absolute h-[8px] bg-[#FF9800] top-[50%] [transform:translateY(-50%)] [animation:errPulse_1.5s_infinite] [animation-delay:0.2s] rounded-[4px] w-[40px] left-[115px]"></div>
                    <div class="connection connection-3 absolute h-[8px] bg-[#FF9800] top-[50%] [transform:translateY(-50%)] [animation:errPulse_1.5s_infinite] [animation-delay:0.4s] rounded-[4px] w-[30px] left-[160px]"></div>
                    <div class="gate absolute w-[30px] h-[50px] bg-[#FF9800] top-[35px] left-[50%] [transform:translateX(-50%)] rounded-[4px] [box-shadow:0_5px_15px_rgba(0,0,0,0.1)] before:content-[''] before:absolute before:w-[40px] before:h-[20px] before:bg-[#FFD54F] before:top-[-10px] before:left-[-5px] before:[border-radius:50%_50%_0_0] before:[clip-path:polygon(0%_100%,100%_100%,100%_0%,0%_0%)]"></div>
                </div>
            </div>

            <div class="error-code text-[8rem] max-768:text-[5rem] font-bold [background-image:linear-gradient(45deg,var(--primary),var(--dark))] [-webkit-background-clip:text] bg-clip-text text-transparent leading-[1] mb-[1.5rem] [text-shadow:4px_4px_0_rgba(255,183,77,0.2)] relative [animation:errFloat_3s_ease-in-out_infinite]">502</div>
            <h1 class="error-message text-[var(--dark)] text-[1.75rem] max-768:text-[1.4rem] mb-[2rem] relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-[50%] after:[transform:translateX(-50%)] after:w-[60px] after:h-[3px] after:bg-[var(--accent)] after:rounded-[2px]">Bad Gateway</h1>
            <p class="description text-[#5d4037] text-[1.1rem] leading-[1.7] mb-[3rem] max-w-[600px] mx-auto relative p-[25px] bg-[#fffaf2] rounded-[12px] border border-[#ffe0b2] [box-shadow:0_8px_20px_rgba(255,152,0,0.08)]">
                <span class="description-header block text-[1.2rem] [background-image:linear-gradient(45deg,#FF9800,#F57C00)] [-webkit-background-clip:text] bg-clip-text text-transparent font-semibold mb-[15px]">🌿 Oops! Terjadi masalah pada gateway server</span>

                <div class="reasons flex max-768:flex-col gap-[15px] max-768:gap-[10px] justify-center items-center my-[20px] mx-0 flex-wrap">
                    <span class="{{ $reason502Cls }}">Server tidak merespon</span>
                    <span class="{{ $reason502Cls }}">Masalah jaringan</span>
                    <span class="{{ $reason502Cls }}">Proxy server error</span>
                </div>

                <span class="explore-text block mt-[20px] italic text-[#8d6e63] font-medium leading-[1.4]">
                    Tim kami sedang memperbaiki koneksi. Silakan refresh halaman ini 
                    atau kembali ke halaman utama untuk melanjutkan penjelajahan! 🍃
                </span>
            </p>

            <a href="{{ route('home') }}" class="{{ $btn502Base }} [background:linear-gradient(135deg,var(--primary)_0%,var(--dark)_100%)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Kembali ke Beranda
            </a>

            <button class="{{ $btn502Base }} [background:linear-gradient(135deg,#5d4037_0%,#8d6e63_100%)] ml-[15px]" onclick="location.reload()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38"/>
                </svg>
                Coba Lagi
            </button>
        </div>
    </div>
</body>
</html>
