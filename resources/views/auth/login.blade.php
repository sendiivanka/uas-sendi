<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'SI GEMPA BUMI') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #0f172a; /* Fallback warna gelap */
        }

        .login-wrapper {
            width: 1000px;
            max-width: 95%;
            height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            z-index: 10;
        }

        /* Sisi Kiri - Branding */
        .login-left {
            background: linear-gradient(135deg, rgba(255, 87, 34, 0.1) 0%, rgba(15, 23, 42, 0.8) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            position: relative;
            border-right: 1px solid var(--glass-border);
        }

        .login-left h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .login-left p {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Sisi Kanan - Form */
        .login-right {
            background: rgba(15, 23, 42, 0.4);
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header h1 {
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        /* Input Styling */
        .form-group { margin-bottom: 1.5rem; }

        .form-label {
            display: block;
            color: #e2e8f0;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 12px 16px;
            color: #fff;
            transition: 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(255, 87, 34, 0.1);
        }

        .btn-login {
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 1rem;
            box-shadow: 0 4px 15px rgba(255, 87, 34, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 87, 34, 0.5);
        }

        .auth-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .back-to-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        @media (max-width: 850px) {
            .login-left { display: none; }
            .login-wrapper { grid-template-columns: 1fr; width: 450px; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-left">
            <a href="{{ url('/') }}" class="back-to-home">← Kembali ke Beranda</a>
            <div class="sidebar-heading" style="border:none; padding:0; margin-bottom: 2rem;">
                <span>SI GEMPA</span>
            </div>
            <h2>Selamat Datang Kembali</h2>
            <p>Akses dashboard monitoring untuk mengelola data bencana secara real-time.</p>
            
            <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); padding: 20px; border-radius: 15px;">
                <div style="color: var(--primary); font-weight: 800; font-size: 0.8rem; letter-spacing: 1px;">SISTEM STATUS</div>
                <div style="color: #fff; font-size: 0.9rem; margin-top: 5px;">Seluruh modul data terenkripsi dan aman.</div>
            </div>
        </div>

        <div class="login-right">
            <div class="login-header">
                <h1>Masuk</h1>
                <p>Masukkan email dan password akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span style="color: var(--danger); font-size: 0.75rem; margin-top: 5px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <label class="form-label">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="font-size: 0.75rem; color: var(--text-muted); text-decoration: none;">Lupa Password?</a>
                        @endif
                    </div>
                    <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" placeholder="••••••••" required>
                </div>

                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="remember" id="remember" style="accent-color: var(--primary);">
                    <label for="remember" style="color: var(--text-muted); font-size: 0.85rem;">Ingat perangkat ini</label>
                </div>

                <button type="submit" class="btn-login">Masuk ke Dashboard</button>
            </form>

            <div class="auth-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        </div>
    </div>

</body>
</html>