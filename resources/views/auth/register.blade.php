<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - SI GEMPA BUMI</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .auth-wrapper {
            width: 1100px;
            max-width: 95%;
            height: 720px; /* Ukuran lebih tinggi untuk menampung input vertikal */
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.5);
        }

        .auth-left {
            background: linear-gradient(135deg, rgba(255, 87, 34, 0.05) 0%, rgba(15, 23, 42, 0.9) 100%);
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .auth-left h2 {
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 1rem;
            line-height: 1.1;
        }

        .auth-right {
            padding: 4rem;
            background: rgba(15, 23, 42, 0.3);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-group { margin-bottom: 1.2rem; }

        .form-label {
            display: block;
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.6) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 14px 18px;
            color: #fff;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff5722 !important;
            box-shadow: 0 0 20px rgba(255, 87, 34, 0.15);
            background: rgba(15, 23, 42, 0.8) !important;
        }

        .btn-register {
            width: 100%;
            background: linear-gradient(90deg, #ff5722, #ff7043);
            color: #fff;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 20px rgba(255, 87, 34, 0.2);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 87, 34, 0.4);
        }

        .feature-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #fff;
            font-size: 0.9rem;
        }

        .auth-footer a {
            color: #ff5722;
            text-decoration: none;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .auth-left { display: none; }
            .auth-wrapper { grid-template-columns: 1fr; width: 480px; height: auto; padding-bottom: 2rem; }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-left">
            <div class="sidebar-heading" style="border:none; padding:0; margin-bottom: 2rem; font-size: 1.4rem; color: #fff;">
                <span>SI GEMPA BUMI</span>
            </div>
            <h2>Bergabunglah Bersama Kami</h2>
            <p style="color: #94a3b8; margin-bottom: 2.5rem;">Daftarkan akun Anda untuk akses penuh ke sistem monitoring dan pengelolaan data bencana di Sumatera Utara.</p>
            
            <div class="feature-box"><span>✨</span> Registrasi Gratis & Cepat</div>
            <div class="feature-box"><span>🚨</span> Tanggap Data Real-Time</div>
            <div class="feature-box"><span>🔒</span> Keamanan Data Terjamin</div>
        </div>

        <div class="auth-right">
            <div style="margin-bottom: 2rem;">
                <h1 style="color: #fff; margin: 0; font-size: 2.2rem;">Buat Akun</h1>
                <p style="color: #94a3b8; font-size: 0.95rem; margin-top: 5px;">Lengkapi formulir untuk mendaftar.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" placeholder="Masukkan nama lengkap" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-input" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn-register">Daftar Sekarang</button>
            </form>

            <div style="text-align: center; margin-top: 2rem; color: #94a3b8; font-size: 0.9rem;">
                Sudah memiliki akun? <a href="{{ route('login') }}" style="color: #ff5722; font-weight: 700; text-decoration: none;">Masuk Sekarang</a>
            </div>
        </div>
    </div>

</body>
</html>