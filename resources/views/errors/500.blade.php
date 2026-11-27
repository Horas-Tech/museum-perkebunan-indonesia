<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Kesalahan Server - Museum Perkebunan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/tailwind.css')
</head>
<body class="musperin-error [--primary:#2e7d32] [--secondary:#81c784] [--accent:#ffd54f] [--error:#d32f2f] min-h-screen bg-[#f8fff8] flex justify-center items-center relative overflow-hidden">
    <div class="background-animation"></div>

    <div class="err-container text-center p-[2rem] max-768:p-[1rem] max-w-[800px] relative z-[1]">
        <div class="error-card bg-[rgba(255,255,255,0.95)] rounded-[24px] max-768:rounded-[16px] py-[4rem] px-[3rem] max-768:py-[2rem] max-768:px-[1.5rem] [box-shadow:0_20px_50px_rgba(211,47,47,0.15)] [backdrop-filter:blur(10px)] border border-[rgba(239,154,154,0.3)] relative overflow-hidden [transform-style:preserve-3d] [transition:transform_0.3s_ease] hover:[transform:translateY(-5px)_rotateX(1deg)_rotateY(-1deg)]">
            <div class="leaf-container absolute w-full h-full top-0 left-0 pointer-events-none">
                <svg class="leaf leaf-1 absolute opacity-[0.15] [animation:errFloat_4s_ease-in-out_infinite] w-[120px] top-[-30px] right-[-30px] [transform:rotate(45deg)] [animation-delay:0.5s]" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path fill="var(--error)" d="M50,0 Q60,30 50,60 Q40,90 50,100 Q60,90 70,60 Q80,30 90,0 Q70,20 50,0 Z"/>
                </svg>
                <svg class="leaf leaf-2 absolute opacity-[0.15] [animation:errFloat_4s_ease-in-out_infinite] w-[160px] bottom-[-60px] left-[-60px] [transform:rotate(-20deg)] [animation-delay:1s]" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#f44336" d="M50,0 Q60,30 50,60 Q40,90 50,100 Q60,90 70,60 Q80,30 90,0 Q70,20 50,0 Z"/>
                </svg>
            </div>

            <div class="logo-container mb-[2.5rem] relative">
                <div class="server-icon w-[80px] h-[80px] mt-0 mx-auto mb-[20px] relative before:content-[''] before:absolute before:bg-[var(--error)] before:rounded-[4px] before:left-[50%] before:[transform:translateX(-50%)] before:w-[60px] before:h-[40px] before:top-0 before:[box-shadow:0_4px_10px_rgba(211,47,47,0.3)] after:content-[''] after:absolute after:bg-[#b71c1c] after:rounded-[4px] after:left-[50%] after:[transform:translateX(-50%)] after:w-[80px] after:h-[10px] after:bottom-0">
                    <div class="server-lights absolute top-[15px] left-[50%] [transform:translateX(-50%)] w-[50px] flex justify-between">
                        <div class="server-light w-[8px] h-[8px] rounded-[50%] bg-[#ff8a65] [animation:errBlink_1.5s_infinite]"></div>
                        <div class="server-light w-[8px] h-[8px] rounded-[50%] bg-[#ffd54f] [animation:errBlink_1.5s_infinite] [animation-delay:0.5s]"></div>
                        <div class="server-light w-[8px] h-[8px] rounded-[50%] bg-[#81c784] [animation:errBlink_1.5s_infinite] [animation-delay:1s]"></div>
                    </div>
                    <div class="gear absolute w-[30px] h-[30px] bg-transparent rounded-[50%] top-[50%] left-[50%] [transform:translate(-50%,-50%)] [animation:errRotate_10s_linear_infinite] before:content-[''] before:box-content before:absolute before:w-full before:h-full before:bg-transparent before:border-[5px] before:border-[var(--error)] before:rounded-[50%] before:[box-shadow:0_0_0_3px_rgba(255,255,255,0.8)]">
                        <div class="gear-tooth absolute w-[6px] h-[20px] bg-[var(--error)] top-[-5px] left-[50%] ml-[-3px] rounded-[3px]"></div>
                        <div class="gear-tooth absolute w-[6px] h-[20px] bg-[var(--error)] top-[-5px] left-[50%] ml-[-3px] rounded-[3px] [transform:rotate(45deg)]"></div>
                        <div class="gear-tooth absolute w-[6px] h-[20px] bg-[var(--error)] top-[-5px] left-[50%] ml-[-3px] rounded-[3px] [transform:rotate(90deg)]"></div>
                        <div class="gear-tooth absolute w-[6px] h-[20px] bg-[var(--error)] top-[-5px] left-[50%] ml-[-3px] rounded-[3px] [transform:rotate(135deg)]"></div>
                    </div>
                </div>
            </div>

            <div class="error-code text-[8rem] max-768:text-[5rem] font-bold [background-image:linear-gradient(45deg,var(--error),#f44336)] [-webkit-background-clip:text] bg-clip-text text-transparent leading-[1] mb-[1.5rem] [text-shadow:4px_4px_0_rgba(239,154,154,0.15)] relative [animation:errFloat_3s_ease-in-out_infinite]">500</div>
            <h1 class="error-message text-[var(--error)] text-[1.75rem] max-768:text-[1.4rem] mb-[2rem] relative inline-block after:content-[''] after:absolute after:bottom-[-10px] after:left-[50%] after:[transform:translateX(-50%)] after:w-[60px] after:h-[3px] after:bg-[var(--accent)] after:rounded-[2px]">Kesalahan Server</h1>
            <p class="description text-[#455a64] text-[1.1rem]/[1.7] mb-[3rem] max-w-[600px] mx-auto relative p-[25px] bg-[#fff8f8] rounded-[12px] border border-[#ffebee] [box-shadow:0_8px_20px_rgba(211,47,47,0.05)]">
                <span class="description-header block text-[1.2rem] [background-image:linear-gradient(45deg,#d32f2f,#f44336)] [-webkit-background-clip:text] bg-clip-text text-transparent font-semibold mb-[15px]">🌿 Oops! Ada masalah teknis di server kami.</span>

                <div class="reasons flex max-768:flex-col gap-[15px] max-768:gap-[10px] justify-center items-center my-[20px] mx-0 flex-wrap">
                    <span class="reason-bullet inline-flex items-center gap-[8px] bg-[#ffebee] py-[8px] px-[15px] rounded-[20px] [font-size:0.95em] [transition:all_0.3s_ease] hover:[transform:translateY(-2px)] hover:[box-shadow:0_4px_10px_rgba(211,47,47,0.1)] before:content-['•'] before:text-[#d32f2f] before:[font-size:1.4em] before:leading-[1]">Server sedang sibuk</span>
                    <span class="reason-bullet inline-flex items-center gap-[8px] bg-[#ffebee] py-[8px] px-[15px] rounded-[20px] [font-size:0.95em] [transition:all_0.3s_ease] hover:[transform:translateY(-2px)] hover:[box-shadow:0_4px_10px_rgba(211,47,47,0.1)] before:content-['•'] before:text-[#d32f2f] before:[font-size:1.4em] before:leading-[1]">Kesalahan konfigurasi</span>
                    <span class="reason-bullet inline-flex items-center gap-[8px] bg-[#ffebee] py-[8px] px-[15px] rounded-[20px] [font-size:0.95em] [transition:all_0.3s_ease] hover:[transform:translateY(-2px)] hover:[box-shadow:0_4px_10px_rgba(211,47,47,0.1)] before:content-['•'] before:text-[#d32f2f] before:[font-size:1.4em] before:leading-[1]">Pemeliharaan sistem</span>
                </div>

                <span class="explore-text block mt-[20px] italic text-[#8c6666] font-medium leading-[1.4]">
                    Tim kami sedang berusaha memperbaikinya. Silakan coba lagi nanti atau
                    kembali ke halaman utama untuk menjelajahi koleksi kami! 🍃
                </span>
            </p>

            <a href="{{ route('home') }}" class="home-btn [background:linear-gradient(135deg,var(--error)_0%,#f44336_100%)] text-white py-[1rem] px-[2.5rem] rounded-[50px] font-semibold no-underline inline-flex items-center gap-[12px] [transition:all_0.3s_cubic-bezier(0.4,0,0.2,1)] [box-shadow:0_10px_20px_rgba(211,47,47,0.2)] relative overflow-hidden [border:none] cursor-pointer mt-[1.5rem] before:content-[''] before:absolute before:top-0 before:left-[-100%] before:w-full before:h-full before:[background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent)] before:[transition:0.5s] hover:before:left-[100%] hover:[box-shadow:0_15px_30px_rgba(211,47,47,0.3)] hover:[transform:translateY(-3px)] active:[transform:scale(0.98)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
