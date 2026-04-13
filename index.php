<?php
session_start();
require_once 'includes/config.php';
$pageTitle = "Burneh Putra Football Club - Bergabung Sekarang";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FONT AWESOME 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- ANIMATE.CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --primary: #0f172a;
            --primary-dark: #020617;
            --primary-light: #1e293b;
            --secondary: #f97316;
            --secondary-dark: #ea580c;
            --accent: #38bdf8;
            --success: #22c55e;
            --dark: #0f172a;
            --light: #f8fafc;
            --gray: #64748b;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.7;
            background: var(--light);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        
        /* ===== PREMIUM NAVBAR ===== */
        .navbar-premium {
            background: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            border-bottom: 1px solid var(--glass-border);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .navbar-premium.scrolled {
            padding: 15px 0;
            background: rgba(13, 27, 72, 0.98) !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }
        
        .navbar-brand {
            font-size: 2rem;
            font-weight: 900;
            color: white !important;
            letter-spacing: 1px;
            background: linear-gradient(45deg, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .navbar-brand i {
            color: var(--secondary);
            margin-right: 10px;
            text-shadow: 0 0 15px rgba(255, 107, 53, 0.5);
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 600;
            font-size: 1.05rem;
            padding: 12px 25px !important;
            margin: 0 5px;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--secondary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: white !important;
            background: rgba(255, 107, 53, 0.15);
        }
        
        .nav-link:hover::after {
            width: 70%;
        }
        
        /* ===== FULL SCREEN HERO SECTION ===== */
        .hero-premium {
            min-height: 100vh;
            background: linear-gradient(135deg, 
                var(--primary) 0%, 
                var(--primary-dark) 30%, 
                #1a237e 70%,
                var(--primary) 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding-top: 100px;
        }
        
        /* Animated Background Effects */
        .hero-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 107, 53, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 212, 255, 0.15) 0%, transparent 50%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="80" r="0.8" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="40" r="1.2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
            animation: floatBackground 20s linear infinite;
        }
        
        /* Hero Content Container */
        .hero-container {
            position: relative;
            z-index: 2;
            padding: 80px 0;
        }
        
        /* Main Title */
        .hero-title {
            font-size: clamp(2.2rem, 8vw, 4.2rem); /* Ukuran teks otomatis sesuai layar */
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 25px;
            color: white;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .hero-title span {
            background: linear-gradient(45deg, var(--secondary), #ffd166);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }
        
        .hero-title span::after {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 0;
            width: 100%;
            height: 10px;
            background: rgba(255, 107, 53, 0.3);
            border-radius: 5px;
            z-index: -1;
        }
        
        /* Hero Subtitle */
        .hero-subtitle {
            font-size: clamp(1rem, 4vw, 1.4rem);
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 40px;
            max-width: 650px;
            font-weight: 300;
            line-height: 1.6;
        }
        
        /* Hero Stats Cards */
        .hero-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin: 50px 0;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: var(--secondary);
        }
        
        .stat-number {
            font-size: 3.2rem;
            font-weight: 900;
            background: linear-gradient(45deg, var(--secondary), #ffd166);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            display: block;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-desc {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
        }
        
        /* Hero CTA Buttons */
        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        
        .btn-premium-primary {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            border: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.4);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .btn-premium-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
            z-index: -1;
        }
        
        .btn-premium-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 107, 53, 0.6);
        }
        
        .btn-premium-primary:hover::before {
            left: 100%;
        }
        
        .btn-premium-primary i {
            margin-right: 12px;
            font-size: 1.3rem;
        }
        
        .btn-premium-secondary {
            background: transparent;
            color: white;
            padding: 20px 45px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            border: 2px solid white;
            transition: all 0.4s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }
        
        .btn-premium-secondary:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
        }
        
        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-size: 2.5rem;
            opacity: 0.7;
            animation: bounce 2s infinite;
            cursor: pointer;
            z-index: 10;
        }
        
        .scroll-indicator:hover {
            opacity: 1;
            color: var(--accent);
        }
        
        /* ===== FEATURES SECTION ===== */
        .features-section {
            padding: 120px 0;
            background: var(--light);
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }
        
        .section-title {
            font-size: 3.2rem;
            color: var(--dark);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
            border-radius: 3px;
        }
        
        .section-subtitle {
            color: var(--gray);
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto;
            font-weight: 400;
        }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }
        
        .feature-card {
            background: white;
            border-radius: 25px;
            padding: 50px 35px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            color: white;
            font-size: 2.2rem;
            box-shadow: 0 15px 35px rgba(13, 27, 72, 0.3);
        }
        
        .feature-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--dark);
        }
        
        .feature-text {
            color: #666;
            margin-bottom: 0;
            line-height: 1.9;
            font-size: 1.05rem;
        }
        
        /* ===== INFO SECTION ===== */
        .info-section {
            padding: 120px 0;
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        }
        
        .info-card {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.1);
        }
        
        .info-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 60px;
            text-align: center;
        }
        
        .info-body {
            padding: 60px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 50px;
        }
        
        .info-block {
            padding: 40px;
            background: #f8f9ff;
            border-radius: 20px;
            border-left: 5px solid var(--secondary);
        }
        
        .info-icon {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .info-list {
            list-style: none;
            padding: 0;
        }
        
        .info-item {
            padding: 15px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-item i {
            color: var(--accent);
            margin-right: 20px;
            font-size: 1.4rem;
            min-width: 30px;
        }
        
        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 150px 0;
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
        }
        
        .cta-title {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 40px;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .cta-text {
            font-size: 1.4rem;
            opacity: 0.95;
            margin-bottom: 50px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }
        
        .cta-buttons {
            display: flex;
            gap: 25px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        /* ===== FOOTER ===== */
        .footer-premium {
            background: var(--dark);
            color: white;
            padding: 100px 0 40px;
            position: relative;
        }
        
        .footer-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary), var(--accent));
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 60px;
            margin-bottom: 80px;
        }
        
        .footer-logo {
            font-size: 2.5rem;
            font-weight: 900;
            color: white;
            margin-bottom: 25px;
            background: linear-gradient(45deg, var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .footer-text {
            opacity: 0.8;
            line-height: 1.9;
            font-size: 1.05rem;
        }
        
        .footer-links h5 {
            color: white;
            margin-bottom: 30px;
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        .footer-links h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--secondary);
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 15px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            font-size: 1.05rem;
        }
        
        .footer-links a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }
        
        .footer-links a i {
            margin-right: 15px;
            color: var(--secondary);
            font-size: 1.2rem;
        }
        
        .social-links {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.3rem;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--secondary);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 107, 53, 0.4);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.7;
            font-size: 0.95rem;
        }
        
        /* ===== ANIMATIONS ===== */
        @keyframes floatBackground {
            0% {
                transform: translate(0, 0);
            }
            100% {
                transform: translate(50px, 50px);
            }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0) translateX(-50%);
            }
            40% {
                transform: translateY(-20px) translateX(-50%);
            }
            60% {
                transform: translateY(-10px) translateX(-50%);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 0.5;
            }
            50% {
                opacity: 1;
            }
        }
        
        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1400px) {
            .hero-title {
                font-size: 3.8rem;
            }
        }
        
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.2rem;
            }
            
            .section-title {
                font-size: 2.8rem;
            }
            
            .cta-title {
                font-size: 3rem;
            }
        }
        
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .hero-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .section-title {
                font-size: 2.5rem;
            }
            
            .btn-premium-primary,
            .btn-premium-secondary {
                padding: 18px 40px;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .hero-container {
                padding: 40px 15px;
            }

            .hero-title {
                margin-top: 20px;
            }
            
            .hero-stats {
                grid-template-columns: 1fr; /* Satu kolom di HP */
                gap: 15px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-number {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
            
            .hero-stats {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-premium-primary,
            .btn-premium-secondary {
                width: 100%;
                max-width: 350px;
                justify-content: center;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .feature-card,
            .info-block {
                padding: 35px 25px;
            }
            
            .cta-title {
                font-size: 2.2rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .footer-grid {
                gap: 40px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .cta-title {
                font-size: 1.8rem;
            }
            
            .cta-text {
                font-size: 1.1rem;
            }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 4px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--secondary-dark), var(--primary-dark));
        }
    </style>
</head>
<body>
    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-futbol"></i>BURNEH PUTRA FC
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#info">Informasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                    <?php if (isLoggedIn() || isAdminLoggedIn()): ?>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-premium-primary w-100" href="<?php echo isAdminLoggedIn() ? 'admin/index.php' : 'user-profil.php'; ?>">
                            <i class="fas fa-user-circle me-2"></i>Dashboard
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-premium-primary w-100" href="login.php">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Full Screen Hero Section -->
    <section id="home" class="hero-premium">
        <div class="container">
            <div class="hero-container">
                <h1 class="hero-title animate__animated animate__fadeInUp">
                    Bergabunglah dengan <span>Club Sepakbola Burneh Putra</span>
                </h1>
                
                <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-1s">
                    Membuka kesempatan bagi calon pemain muda untuk bergabung dan berkembang bersama 
                    dalam komunitas sepakbola yang solid dan profesional dan pelatihnya dari Brazil
                </p>
                
                <!-- Stats Cards -->
                <div class="hero-stats animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="stat-card">
                        <span class="stat-number">5-8</span>
                        <div class="stat-label">Menit Pendaftaran</div>
                        <p class="stat-desc">Proses cepat & mudah online</p>
                    </div>
                    
                    <div class="stat-card">
                        <span class="stat-number">50K</span>
                        <div class="stat-label">Iuran/Bulan</div>
                        <p class="stat-desc">Terjangkau berkualitas premium</p>
                    </div>
                    
                    <div class="stat-card">
                        <span class="stat-number">2x</span>
                        <div class="stat-label">Latihan/Minggu</div>
                        <p class="stat-desc">Program latihan profesional</p>
                    </div>
                    
                    <div class="stat-card">
                        <span class="stat-number">100+</span>
                        <div class="stat-label">Pemain Aktif</div>
                        <p class="stat-desc">Komunitas sepakbola terbesar</p>
                    </div>
                </div>
                
                <!-- CTA Buttons -->
                <div class="hero-buttons animate__animated animate__fadeInUp animate__delay-3s">
                    <a href="form-pendaftaran-a.php" class="btn btn-premium-primary">
                        <i class="fas fa-rocket me-2"></i> DAFTAR SEKARANG - GRATIS!
                    </a>
                    <a href="#features" class="btn btn-premium-secondary">
                        <i class="fas fa-play-circle me-2"></i> JELAJAHI PROGRAM
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <a href="#features" class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Mengapa Memilih Burneh Putra?</h2>
                <p class="section-subtitle">
                    Bergabunglah dengan club yang berkomitmen membentuk pemain berkualitas 
                    dengan program terbaik dan pelatih dari brazil.
                </p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users-gear"></i>
                    </div>
                    <h3 class="feature-title">Pelatihan Profesional</h3>
                    <p class="feature-text">
                        Dibimbing oleh pelatih bersertifikat dengan metode latihan modern. 
                        Program latihan disusun secara ilmiah untuk mengembangkan potensi maksimal setiap pemain.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="feature-title">Pengembangan Bakat</h3>
                    <p class="feature-text">
                        Sistem scouting profesional untuk identifikasi bakat sejak dini. 
                        Program pengembangan holistik yang fokus pada teknik, taktik, fisik, dan mental pemain.
                    </p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake-angle"></i>
                    </div>
                    <h3 class="feature-title">Komunitas Solid</h3>
                    <p class="feature-text">
                        Bergabung dengan komunitas 100+ pemain aktif yang solid. Networking 
                        dengan alumni yang sukses di berbagai klub profesional.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section id="info" class="info-section">
        <div class="container">
            <div class="info-card">
                <div class="info-header">
                    <h2 class="mb-4">
                        <i class="fas fa-info-circle me-3"></i>Informasi Lengkap Club
                    </h2>
                    <p class="mb-0 opacity-95">Semua yang perlu Anda ketahui sebelum bergabung</p>
                </div>
                
                <div class="info-body">
                    <div class="info-grid">
                        <div class="info-block">
                            <div class="info-icon">
                                <div class="icon-wrapper">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                            </div>
                            <h4 class="text-center mb-4">Jadwal & Lokasi Latihan</h4>
                            <ul class="info-list">
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Hari:</strong> Senin & Kamis</span>
                                </li>
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Latihan Khusus:</strong> Sabtu</span>
                                </li>
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Waktu:</strong> 16.00 - 18.00 WIB</span>
                                </li>
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Lokasi:</strong> Lapangan Sepakbola Desa Burneh, Bangkalan</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="info-block">
                            <div class="info-icon">
                                <i class="fas fa-money-bill-wave fa-3x" style="color: var(--accent);"></i>
                            </div>
                            <h4 class="text-center mb-4">Biaya & Persyaratan</h4>
                            <ul class="info-list">
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Iuran Bulanan:</strong> Rp 50.000</span>
                                </li>
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Biaya Pendaftaran:</strong> GRATIS</span>
                                </li>
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Usia:</strong> 12 - 25 tahun</span>
                                </li>
                                <li class="info-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span><strong>Peralatan:</strong> Sepatu boots, deker, kaos kaki</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="contact">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Siap Bergabung Bersama Kami?</h2>
                <p class="cta-text">
                    Jangan lewatkan kesempatan untuk berkembang menjadi pemain sepakbola berkualitas. 
                    Proses pendaftaran hanya membutuhkan waktu 5-8 menit. Data Anda terlindungi dengan 
                    sistem keamanan terbaik.
                </p>
                
                <div class="cta-buttons">
                    <a href="form-pendaftaran-a.php" class="btn btn-premium-primary" id="start-registration-btn">
                        <i class="fas fa-user-plus me-2"></i> MULAI PENDAFTARAN
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-premium">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">
                        <i class="fas fa-futbol me-2"></i>BURNEH PUTRA FC
                    </div>
                    <p class="footer-text">
                        Wadah pembinaan sepakbola profesional yang berkomitmen mengembangkan 
                        bakat pemain muda dengan program terbaik dan pelatih berpengalaman.
                    </p>
                    <div class="social-links">
                        <a href="https://www.instagram.com/burnehputra.fc?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="text-white me-2" target="_blank"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="https://wa.me/6289525651721" target="_blank"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h5>Kontak Kami</h5>
                    <ul>
                        <li>
                            <a href="#">
                                <i class="fas fa-map-marker-alt"></i>
                                Lapangan Desa Burneh, Bangkalan
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6289525651721" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                                0895-2565-1721
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info@burnehputra.com">
                                <i class="fas fa-envelope"></i>
                                info@burnehputra.com
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-clock"></i>
                                Sabtu (14.00 - 17.00) - Minggu (07.00 - 10.00)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Burneh Putra Football Club. All rights reserved.</p>
                <p class="mt-2">
                    Dibuat Oleh <i class="fas fa-heart text-danger"></i> Robert fuadi
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-premium');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    // Close mobile navbar if open
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                        bsCollapse.hide();
                    }
                    
                    window.scrollTo({
                        top: targetElement.offsetTop - 90,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animate elements on scroll using Intersection Observer for better performance
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature-card, .info-block, .stat-card').forEach(el => {
            el.classList.add('animate-hidden');
            observer.observe(el);
        });
    </script>
    <style>
        .animate-hidden {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .animate-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .icon-wrapper {
            width: 70px;
            height: 70px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        .icon-wrapper::after {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border: 2px solid var(--secondary);
            border-radius: 50%;
            z-index: -1;
            opacity: 0.5;
        }
    </style>
</body>
</html>