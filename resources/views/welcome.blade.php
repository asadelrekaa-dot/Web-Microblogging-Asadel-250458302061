<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taleo - Connect and Share</title>

    <style>
        /* CSS Kustom untuk Landing Page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f7fcf7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            padding: 20px;
            position: relative;
        }

        /* Navbar Sederhana */
        .navbar {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 15px;
        }

        .nav-link {
            text-decoration: none;
            padding: 10px 15px;
            color: #444;
            font-weight: bold;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #4CAF50;
        }

        .btn-register {
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s, transform 0.3s;
        }

        .btn-register:hover {
            background-color: #45a049;
            transform: translateY(-1px);
        }

        /* Main Content */
        .main-content {
            text-align: center;
            margin-top: 100px; 
        }

        .brand-logo {
            font-family: 'Arial', sans-serif;
            font-size: 70px; /* Ukuran font lebih besar */
            font-weight: 900;
            color: #4CAF50;
            letter-spacing: -2px;
            margin: 0;
        }

        .tagline {
            font-size: 22px;
            color: #666;
            margin-top: 15px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.5;
        }
        
        .cta-buttons {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        
        .btn-primary {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
            transition: background-color 0.3s, transform 0.3s;
        }
        .btn-primary:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: #4CAF50;
            border: 2px solid #4CAF50;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .btn-secondary:hover {
            background-color: #e3f5e3;
        }

        .footer-text {
            margin-top: 80px;
            color: #aaa;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <nav class="navbar">
            <a href="{{ route('login') }}" class="nav-link">Login</a>
            <a href="{{ route('register') }}" class="btn-register">Register</a>
        </nav>

        <main class="main-content">
            <h1 class="brand-logo">Taleo</h1>

            <p class="tagline">
                **Connect. Share. Grow.** Platform sosial Anda untuk berbagi cerita, menghubungkan minat, dan menemukan komunitas baru.
            </p>

            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn-primary">
                    Mulai Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn-secondary">
                    Saya Sudah Punya Akun
                </a>
            </div>

            <p class="footer-text">
                &copy; {{ date('Y') }} Taleo. All rights reserved.
            </p>
        </main>
    </div>
</body>
</html>