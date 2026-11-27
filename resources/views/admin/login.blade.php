<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin Panel — Museum Perkebunan Indonesia</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/webp" href="{{ asset('images/logos/logo.webp') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/tailwind.css')
</head>
<body class="m-0 min-h-screen [font-family:'Plus_Jakarta_Sans',-apple-system,BlinkMacSystemFont,'Segoe_UI',sans-serif] bg-login-bg text-login-text [-webkit-font-smoothing:antialiased]">
    <div class="login-layout min-h-screen grid grid-cols-[1.05fr_1fr] max-960:grid-cols-1">
        {{-- Left Heritage Visual Panel --}}
        <section class="login-showcase relative overflow-hidden bg-login-deep flex max-960:hidden" aria-hidden="true">
            <img src="{{ asset('images/profile/bangunan.jpg') }}" alt="" class="showcase-bg absolute inset-0 w-full h-full object-cover [transform:scale(1.02)]" fetchpriority="high">
            <div class="showcase-overlay absolute inset-0 [background:linear-gradient(165deg,rgba(20,51,34,0.72)_0%,rgba(20,51,34,0.56)_45%,rgba(14,38,25,0.92)_100%)]"></div>
            <div class="showcase-content relative z-[2] flex flex-col justify-between w-full py-[44px] px-[48px] text-white">
                <div class="showcase-badge inline-flex items-center gap-[8px] self-start py-[8px] px-[14px] rounded-[999px] bg-[rgba(255,255,255,0.14)] border border-[rgba(255,255,255,0.22)] [backdrop-filter:blur(8px)] text-[0.8rem] font-semibold tracking-[0.03em]">
                    <i class="fas fa-landmark text-[#F4C98B]"></i>
                    <span>Sistem Administrasi Resmi</span>
                </div>
                <div class="showcase-bottom max-w-[480px]">
                    <h2 class="showcase-title mt-0 mx-0 mb-[14px] [font-family:'Playfair_Display',Georgia,serif] text-[2.35rem]/[1.18] font-bold text-white">Museum Perkebunan Indonesia</h2>
                    <p class="showcase-desc mt-0 mx-0 mb-[24px] text-[0.98rem]/[1.65] text-[rgba(255,255,255,0.86)]">
                        Kelola arsip koleksi bersejarah, berita, program edukasi, dan profil museum dalam satu panel yang terpadu.
                    </p>
                    <div class="showcase-meta flex flex-wrap gap-[18px] pt-[18px] border-t border-t-[rgba(255,255,255,0.2)] text-[0.82rem] text-[rgba(255,255,255,0.82)]">
                        <span class="inline-flex items-center gap-[7px]"><i class="fas fa-location-dot text-[#F4C98B]"></i> Medan, Sumatera Utara</span>
                        <span class="inline-flex items-center gap-[7px]"><i class="fas fa-shield-halved text-[#F4C98B]"></i> Akses Terbatas Staf</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Right Login Form Panel --}}
        <main class="login-main flex items-center justify-center py-[32px] px-[24px] bg-login-bg max-960:min-h-screen max-960:[background:linear-gradient(155deg,#EEF5EE_0%,#F6F5F0_55%,#FBF3E7_100%)]">
            <div class="login-card w-full max-w-[430px] bg-login-surface border border-login-border rounded-[20px] pt-[40px] px-[36px] pb-[34px] [box-shadow:0_12px_36px_rgba(17,24,39,0.06)] max-480:pt-[30px] max-480:px-[22px] max-480:pb-[26px] max-480:rounded-[16px]">
                <div class="branding text-center mb-[28px]">
                    <div class="logo-wrap w-[78px] h-[78px] mt-0 mx-auto mb-[16px] rounded-[18px] bg-[#F2F9F3] border border-[#C8E6C9] flex items-center justify-center p-[10px]">
                        <picture>
                            <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                            <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" class="logo w-full h-full object-contain" width="64" height="64" fetchpriority="high">
                        </picture>
                    </div>
                    <h1 class="mt-0 mx-0 mb-[6px] [font-family:'Playfair_Display',Georgia,serif] text-[1.75rem] font-bold text-login-text max-480:text-[1.5rem]">Admin Panel</h1>
                    <p class="tagline m-0 text-[0.9rem] text-login-muted">Masuk untuk mengelola konten website Musperin</p>
                </div>

                @if(session('error'))
                    <div class="login-alert flex items-start gap-[10px] py-[12px] px-[14px] rounded-[10px] bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] text-[0.86rem]/[1.45] mb-[20px]" role="alert">
                        <i class="fas fa-circle-exclamation mt-[2px] shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="login-alert flex items-start gap-[10px] py-[12px] px-[14px] rounded-[10px] bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] text-[0.86rem]/[1.45] mb-[20px]" role="alert">
                        <i class="fas fa-circle-exclamation mt-[2px] shrink-0"></i>
                        <div>
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="login-form flex flex-col gap-[18px]">
                    @csrf

                    <div class="field-group flex flex-col gap-[7px]">
                        <label for="username" class="field-label text-[0.84rem] font-semibold text-[#37463D]">Username</label>
                        <div class="input-group relative flex items-center">
                            <i class="fas fa-user input-icon absolute left-[15px] text-[#7D8E84] text-[0.92rem] pointer-events-none" aria-hidden="true"></i>
                            <input type="text" id="username" name="username" class="input-field w-full h-[46px] pt-0 pr-[16px] pb-0 pl-[42px] border border-login-border rounded-[11px] bg-[#FAFBF9] text-login-text font-[inherit] text-[0.94rem] [transition:border-color_0.2s_ease,box-shadow_0.2s_ease,background_0.2s_ease] focus:outline-none focus:bg-white focus:border-login-primary focus:[box-shadow:0_0_0_3px_rgba(46,125,50,0.16)]"
                                placeholder="Masukkan username Anda" value="{{ old('username') }}"
                                autocomplete="username" autofocus required>
                        </div>
                    </div>

                    <div class="field-group flex flex-col gap-[7px]">
                        <label for="password" class="field-label text-[0.84rem] font-semibold text-[#37463D]">Password</label>
                        <div class="input-group relative flex items-center">
                            <i class="fas fa-lock input-icon absolute left-[15px] text-[#7D8E84] text-[0.92rem] pointer-events-none" aria-hidden="true"></i>
                            <input type="password" id="password" name="password" class="input-field input-password w-full h-[46px] pt-0 pr-[46px] pb-0 pl-[42px] border border-login-border rounded-[11px] bg-[#FAFBF9] text-login-text font-[inherit] text-[0.94rem] [transition:border-color_0.2s_ease,box-shadow_0.2s_ease,background_0.2s_ease] focus:outline-none focus:bg-white focus:border-login-primary focus:[box-shadow:0_0_0_3px_rgba(46,125,50,0.16)]"
                                placeholder="Masukkan password Anda" autocomplete="current-password" required>
                            <button type="button" class="toggle-pw-btn absolute right-[8px] w-[34px] h-[34px] rounded-[8px] [border:none] bg-transparent text-[#66756C] cursor-pointer inline-flex items-center justify-center [transition:background_0.18s_ease,color_0.18s_ease] hover:bg-[#EFF3EF] hover:text-login-primary-dark" id="toggleLoginPw" aria-label="Tampilkan password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn mt-[6px] w-full h-[48px] [border:none] rounded-[11px] [background:linear-gradient(135deg,#2E7D32,#1B5E20)] text-white font-[inherit] text-[0.95rem] font-semibold cursor-pointer inline-flex items-center justify-center gap-[10px] [box-shadow:0_4px_14px_rgba(46,125,50,0.26)] [transition:transform_0.2s_ease,box-shadow_0.2s_ease,filter_0.2s_ease] hover:[transform:translateY(-1px)] hover:[box-shadow:0_6px_18px_rgba(27,94,32,0.32)] hover:brightness-[1.04] active:[transform:translateY(0)]">
                        <span>Masuk Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="login-footer mt-[24px] pt-[20px] border-t border-t-[#ECEFE9] text-center">
                    <a href="{{ route('home') }}" class="back-link inline-flex items-center gap-[8px] text-login-muted text-[0.85rem] font-semibold no-underline [transition:color_0.2s_ease] hover:text-login-primary">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Website Musperin</span>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('toggleLoginPw');
            const input = document.getElementById('password');
            if (btn && input) {
                btn.addEventListener('click', function () {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye', !show);
                        icon.classList.toggle('fa-eye-slash', show);
                    }
                    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }
        });
    </script>
</body>
</html>
