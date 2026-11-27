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
    <link rel="stylesheet" href="{{ asset('css/admin/login.css') }}">
    @vite('resources/css/tailwind.css')
</head>
<body>
    <div class="login-layout">
        {{-- Left Heritage Visual Panel --}}
        <section class="login-showcase" aria-hidden="true">
            <img src="{{ asset('images/profile/bangunan.jpg') }}" alt="" class="showcase-bg" fetchpriority="high">
            <div class="showcase-overlay"></div>
            <div class="showcase-content">
                <div class="showcase-badge">
                    <i class="fas fa-landmark"></i>
                    <span>Sistem Administrasi Resmi</span>
                </div>
                <div class="showcase-bottom">
                    <h2 class="showcase-title">Museum Perkebunan Indonesia</h2>
                    <p class="showcase-desc">
                        Kelola arsip koleksi bersejarah, berita, program edukasi, dan profil museum dalam satu panel yang terpadu.
                    </p>
                    <div class="showcase-meta">
                        <span><i class="fas fa-location-dot"></i> Medan, Sumatera Utara</span>
                        <span><i class="fas fa-shield-halved"></i> Akses Terbatas Staf</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Right Login Form Panel --}}
        <main class="login-main">
            <div class="login-card">
                <div class="branding">
                    <div class="logo-wrap">
                        <picture>
                            <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                            <img src="{{ asset('images/logos/logo.png') }}" alt="Logo Museum Perkebunan Indonesia" class="logo" width="64" height="64" fetchpriority="high">
                        </picture>
                    </div>
                    <h1>Admin Panel</h1>
                    <p class="tagline">Masuk untuk mengelola konten website Musperin</p>
                </div>

                @if(session('error'))
                    <div class="login-alert" role="alert">
                        <i class="fas fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="login-alert" role="alert">
                        <i class="fas fa-circle-exclamation"></i>
                        <div>
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="login-form">
                    @csrf

                    <div class="field-group">
                        <label for="username" class="field-label">Username</label>
                        <div class="input-group">
                            <i class="fas fa-user input-icon" aria-hidden="true"></i>
                            <input type="text" id="username" name="username" class="input-field"
                                placeholder="Masukkan username Anda" value="{{ old('username') }}"
                                autocomplete="username" autofocus required>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                            <input type="password" id="password" name="password" class="input-field input-password"
                                placeholder="Masukkan password Anda" autocomplete="current-password" required>
                            <button type="button" class="toggle-pw-btn" id="toggleLoginPw" aria-label="Tampilkan password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">
                        <span>Masuk Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="login-footer">
                    <a href="{{ route('home') }}" class="back-link">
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
