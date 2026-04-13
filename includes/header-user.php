<?php
// includes/header-user.php
// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah fungsi yang diperlukan sudah ada
if (!function_exists('isLoggedIn')) {
    require_once 'functions.php';
}

// Sesi Admin dan Pemain sekarang terisolasi (Bisa login keduanya sekaligus)
// Jika Admin ingin melihat halaman pemain, diperbolehkan tanpa paksaan redirect
if (isAdminLoggedIn()) {
    // Tampilkan pesan bahwa sedang mengakses dalam mode dual-role (Admin + Pemain)
    $_SESSION['admin_access_notice'] = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Burneh Putra FC - Pemain'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1a2980;
            --primary-dark: #0f1a4d;
            --secondary: #ff6b35;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
            overflow-x: hidden;
            width: 100%;
        }
        
        /* Navbar Premium */
        .navbar-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 2px solid var(--secondary);
            margin-bottom: 30px;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: white !important;
        }
        
        .navbar-brand i {
            color: var(--secondary);
            margin-right: 10px;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            padding: 10px 15px !important;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white !important;
        }
        
        .navbar-nav .nav-link i {
            margin-right: 8px;
            color: var(--secondary);
        }
        
        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid var(--danger);
            color: white !important;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: var(--danger);
            transform: translateY(-2px);
        }
        
        /* Alert */
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .navbar-premium {
                padding: 10px 0;
            }
            .navbar-brand {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar Pemain -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>index.php">
                <i class="fas fa-futbol"></i> BURNEH PUTRA FC
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarUser">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>index.php">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>user-profil.php">
                            <i class="fas fa-user-circle"></i> Profil Saya
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <div class="d-flex">
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo BASE_URL; ?>user-logout.php" class="btn btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Tampilkan pesan jika ada -->
    <div class="container mt-3">
        <?php if (isset($_SESSION['admin_access_notice']) && $_SESSION['admin_access_notice'] === true): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-user-shield me-2"></i>
                <strong>Mode Admin:</strong> Anda sedang mengakses halaman pendaftaran sebagai Administrator. Anda bisa melihat dan mengisi formulir ini untuk keperluan pengujian.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['admin_access_notice']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show">
                <i class="fas <?php echo ($_SESSION['message_type'] ?? 'info') === 'danger' ? 'fa-exclamation-circle' : 'fa-info-circle'; ?> me-2"></i>
                <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message'], $_SESSION['message_type']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>
