<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musperin Admin Login</title>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="icon" type="image/webp" href="{{ asset('images/logos/logo.webp') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/admin/login.css') }}">
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="branding">
                <picture>
                    <source srcset="{{ asset('images/logos/logo.webp') }}" type="image/webp">
                    <img src="{{ asset('images/logos/logo.png') }}" alt="Logo" class="logo" width="120" height="120" fetchpriority="high">
                </picture>
                <h1>Admin Panel</h1>
                <p class="tagline">Selamat datang di sistem administrasi Musperin</p>
            </div>

            @if(session('error'))
            <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:16px;text-align:center;">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="username" class="input-field" placeholder="Username" value="{{ old('username') }}" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="input-field" placeholder="Password" required>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                </button>
            </form>
        </div>
    </div>
</body>
</html>
