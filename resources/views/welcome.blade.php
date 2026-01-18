<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SI GEMPA BUMI SUMUT</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* Reset dan Penyesuaian Layout */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }

        /* Navbar Landing Page */
        .landing-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            z-index: 1000;
        }

        .landing-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 5% 40px; /* Padding atas untuk navbar fixed */
            max-width: 1300px;
            margin: 0 auto;
        }

        .hero-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        /* Teks Hero */
        .hero-text h1 {
            font-size: 3.8rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #ffffff 30%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            font-size: 1.15rem;
            color: var(--text-muted);
            margin-bottom: 35px;
            line-height: 1.6;
        }

        /* Bagian Kanan (Visual) */
        .hero-visual {
            position: relative;
            padding: 40px;
        }

        /* Kartu Utama yang Rapi */
        .visual-card-main {
            background: var(--bg-panel);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 25px;
            box-shadow: var(--shadow-card);
            position: relative;
            z-index: 5;
        }

        /* Badge Melayang (Floating) */
        .floating-badge {
            position: absolute;
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid var(--primary);
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 10;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            animation: floatAnim 4s ease-in-out infinite;
        }

        @keyframes floatAnim {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* Stats bawah */
        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 40px;
            border-top: 1px solid var(--glass-border);
            padding-top: 25px;
        }

        .stat-item h4 {
            font-size: 1.5rem;
            color: #fff;
            margin: 0;
        }

        .stat-item span {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hero-section { grid-template-columns: 1fr; text-align: center; }
            .hero-visual { order: -1; padding: 20px; }
            .hero-stats { justify-content: center; }
            .hero-text h1 { font-size: 2.8rem; }
        }
    </style>
</head>
<body>

    <nav class="landing-nav">
        <div class="sidebar-heading" style="border:none; padding:0; font-size: 1.3rem;">
            <span>SI GEMPA BUMI</span>
        </div>
        
        <div class="auth-buttons">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn" style="color: #fff; text-decoration:none; margin-right: 20px;">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <div class="landing-container">
        <div class="hero-section">
            
            <div class="hero-text">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <span class="live-indicator"></span>
                    <span style="color: var(--primary); font-weight: 700; letter-spacing: 1.5px; font-size: 0.8rem;">SUMATERA UTARA MONITORING</span>
                </div>
                
                <h1>Sistem Monitoring Korban Gempa Bumi</h1>
                <p>Kelola data korban bencana dan koordinasi bantuan logistik dengan sistem informasi berbasis real-time yang transparan dan akurat.</p>
                
                <div class="cta-actions">
                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 15px 40px; font-size: 1rem;">Mulai Sekarang →</a>
                </div>

                <div class="hero-stats">
                    <div class="stat-item">
                        <h4>100%</h4>
                        <span>Transparansi</span>
                    </div>
                    <div class="stat-item">
                        <h4>Real-Time</h4>
                        <span>Update Data</span>
                    </div>
                    <div class="stat-item">
                        <h4>Terpadu</h4>
                        <span>Satu Pintu</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual">

                <div class="visual-card-main">
                    <div style="border-bottom: 1px solid var(--glass-border); padding-bottom: 12px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items:center;">
                        <span style="font-weight: 700; font-size: 0.75rem; letter-spacing: 1px;">LIVE MONITORING</span>
                        <div style="display: flex; gap: 6px;">
                            <div style="width: 10px; height: 10px; border-radius: 50%; background: #ff5f56;"></div>
                            <div style="width: 10px; height: 10px; border-radius: 50%; background: #ffbd2e;"></div>
                            <div style="width: 10px; height: 10px; border-radius: 50%; background: #27c93f;"></div>
                        </div>
                    </div>

                    <div class="stat-card" style="margin-bottom: 15px; background: rgba(255,255,255,0.03);">
                        <div class="stat-icon" style="color: var(--primary); font-weight: 900; background: rgba(255,87,34,0.1);">6.2</div>
                        <div class="stat-info">
                            <h3 style="font-size: 1.2rem;">Magnitudo</h3>
                            <p>Gempa Terkini - Medan</p>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div style="background: rgba(255,255,255,0.02); padding: 15px; border-radius: 12px; border: 1px solid var(--glass-border);">
                            <div style="font-size: 0.65rem; color: var(--text-muted); text-transform:uppercase;">Kedalaman</div>
                            <div style="font-weight: 700; color:#fff;">10 KM</div>
                        </div>
                        <div style="background: rgba(255,255,255,0.02); padding: 15px; border-radius: 12px; border: 1px solid var(--glass-border);">
                            <div style="font-size: 0.65rem; color: var(--text-muted); text-transform:uppercase;">Waktu</div>
                            <div style="font-weight: 700; color:#fff;">08:15 WIB</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>