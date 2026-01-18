<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="csrf-token-here">
    <title>Reset Password - SI GEMPA BUMI</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #d84315 0%, #bf360c 50%, #3e2723 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 1rem;
        }
        
        /* Animated earthquake background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: 
                linear-gradient(45deg, transparent 48%, rgba(139, 69, 19, 0.3) 49%, rgba(139, 69, 19, 0.3) 51%, transparent 52%),
                linear-gradient(-45deg, transparent 48%, rgba(101, 67, 33, 0.2) 49%, rgba(101, 67, 33, 0.2) 51%, transparent 52%),
                radial-gradient(circle at 30% 40%, rgba(255, 87, 34, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 60%, rgba(191, 54, 12, 0.15) 0%, transparent 50%);
            background-size: 200% 200%, 200% 200%, 100% 100%, 100% 100%;
            animation: earthquake 8s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        
        @keyframes earthquake {
            0%, 100% { 
                transform: translate(0, 0);
                opacity: 0.3;
            }
            25% { 
                transform: translate(-2px, 2px);
                opacity: 0.4;
            }
            50% { 
                transform: translate(2px, -2px);
                opacity: 0.5;
            }
            75% { 
                transform: translate(-1px, -1px);
                opacity: 0.4;
            }
        }
        
        .reset-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 950px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(62, 39, 35, 0.4);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 
                0 8px 32px 0 rgba(0, 0, 0, 0.5),
                inset 0 0 0 1px rgba(255, 87, 34, 0.2);
            border: 1px solid rgba(255, 87, 34, 0.3);
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Left Side - Illustration */
        .reset-left {
            background: linear-gradient(135deg, rgba(255, 87, 34, 0.3) 0%, rgba(216, 67, 21, 0.3) 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        
        .reset-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 111, 0, 0.15) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .illustration {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .logo-big {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #ff6f00 0%, #d84315 100%);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            margin: 0 auto 2rem;
            box-shadow: 0 10px 30px rgba(255, 87, 34, 0.4);
            animation: shake 3s ease-in-out infinite;
        }
        
        @keyframes shake {
            0%, 100% { transform: scale(1) translate(0, 0) rotate(0deg); }
            10%, 30%, 50%, 70%, 90% { transform: scale(1.02) translate(-1px, 0) rotate(-1deg); }
            20%, 40%, 60%, 80% { transform: scale(1.02) translate(1px, 0) rotate(1deg); }
        }
        
        .illustration h2 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .illustration p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            line-height: 1.6;
            max-width: 300px;
            margin: 0 auto;
        }
        
        .features-mini {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .feature-mini {
            text-align: center;
        }
        
        .feature-mini-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 87, 34, 0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 0.5rem;
            border: 1px solid rgba(255, 87, 34, 0.4);
        }
        
        .feature-mini p {
            color: white;
            font-size: 0.8rem;
            margin: 0;
        }
        
        /* Right Side - Form */
        .reset-right {
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .reset-header {
            margin-bottom: 2rem;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #d84315;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            transform: translateX(-5px);
            color: #ff6f00;
        }
        
        .reset-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .reset-header p {
            color: #718096;
            font-size: 0.95rem;
        }
        
        /* Info Alert */
        .info-alert {
            background: rgba(255, 111, 0, 0.1);
            border-left: 4px solid #ff6f00;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .info-alert p {
            color: #d84315;
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #ff6f00;
            box-shadow: 0 0 0 3px rgba(255, 111, 0, 0.1);
        }
        
        .form-input.is-invalid {
            border-color: #fc8181;
        }
        
        .invalid-feedback {
            color: #fc8181;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: block;
        }
        
        .btn-reset {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #ff6f00 0%, #d84315 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 87, 34, 0.4);
        }
        
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 87, 34, 0.6);
        }
        
        .btn-reset:active {
            transform: translateY(0);
        }
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 0.9rem;
        }
        
        .login-link a {
            color: #d84315;
            text-decoration: none;
            font-weight: 600;
            margin-left: 0.25rem;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .reset-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            
            .reset-left {
                display: none;
            }
            
            .reset-right {
                padding: 2rem;
            }
            
            .reset-header h1 {
                font-size: 1.75rem;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 0.5rem;
            }
            
            .reset-right {
                padding: 1.5rem;
            }
            
            .reset-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <!-- Left Side - Illustration -->
        <div class="reset-left">
            <div class="illustration">
                <div class="logo-big">🔑</div>
                <h2>Reset Password</h2>
                <p>Buat password baru yang kuat untuk mengamankan akun Anda</p>
                
                <div class="features-mini">
                    <div class="feature-mini">
                        <div class="feature-mini-icon">🔒</div>
                        <p>Aman</p>
                    </div>
                    <div class="feature-mini">
                        <div class="feature-mini-icon">⚡</div>
                        <p>Cepat</p>
                    </div>
                    <div class="feature-mini">
                        <div class="feature-mini-icon">✓</div>
                        <p>Mudah</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Reset Password Form -->
        <div class="reset-right">
            <div class="reset-header">
                <a href="#" class="back-link">
                    ← Kembali ke Login
                </a>
                <h1>Reset Password</h1>
                <p>Masukkan email dan password baru Anda</p>
            </div>
            
            <div class="info-alert">
                <p>💡 Password minimal 8 karakter, gunakan kombinasi huruf besar, huruf kecil, angka dan simbol untuk keamanan maksimal.</p>
            </div>
            
            <form method="POST" action="#">
                <input type="hidden" name="token" value="reset-token-here">
                
                <!-- Email Input -->
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input 
                        id="email" 
                        type="email" 
                        class="form-input" 
                        name="email" 
                        required 
                        autocomplete="email" 
                        autofocus
                        placeholder="nama@email.com"
                    >
                </div>
                
                <!-- Password Input -->
                <div class="form-group">
                    <label for="password" class="form-label">Password Baru</label>
                    <input 
                        id="password" 
                        type="password" 
                        class="form-input" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                    >
                </div>
                
                <!-- Confirm Password Input -->
                <div class="form-group">
                    <label for="password-confirm" class="form-label">Konfirmasi Password Baru</label>
                    <input 
                        id="password-confirm" 
                        type="password" 
                        class="form-input" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Ketik ulang password baru"
                    >
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn-reset">
                    Reset Password
                </button>
                
                <!-- Login Link -->
                <div class="login-link">
                    Sudah ingat password?
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk Sekarang</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>