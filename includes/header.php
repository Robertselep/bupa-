<?php
// includes/header.php
// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah fungsi yang diperlukan sudah ada
if (!function_exists('isLoggedIn')) {
    require_once 'functions.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Burneh Putra FC'; ?></title>
    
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
            overflow-x: hidden; /* Perlindungan geser horizontal global */
            width: 100%;
        }
        
        .navbar-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            padding: 10px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 2px solid var(--secondary);
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .navbar-premium .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            .navbar-brand {
                font-size: 1.4rem;
            }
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
        
        /* User Dropdown */
        .user-dropdown .dropdown-toggle {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 500;
        }
        
        .user-dropdown .dropdown-toggle:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .user-dropdown .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            padding: 10px 0;
        }
        
        .user-dropdown .dropdown-item {
            padding: 10px 20px;
            font-weight: 500;
            color: #333;
        }
        
        .user-dropdown .dropdown-item:hover {
            background: #f8f9fa;
            color: var(--primary);
        }
        
        .user-dropdown .dropdown-item i {
            margin-right: 10px;
            color: var(--secondary);
            width: 20px;
        }
        
        /* Buttons */
        .btn-warning {
            background: var(--secondary);
            border: none;
            color: white;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 50px;
        }
        
        .btn-warning:hover {
            background: #e55a2b;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255,255,255,0.5);
            color: white;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 50px;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        /* Alert */
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            margin-top: 50px;
        }
        
        footer a {
            transition: all 0.3s ease;
        }
        
        footer a:hover {
            color: var(--secondary) !important;
            padding-left: 5px;
        }
        
        .social-links a {
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            transform: translateY(-3px);
            color: var(--secondary) !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }
            
            .navbar-nav {
                margin-top: 15px;
            }
            
            .d-flex {
                margin-top: 15px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>index.php">
                <i class="fas fa-futbol"></i> BURNEH PUTRA FC
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>index.php">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <?php if (isAdminLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>admin/index.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (!isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>login.php">
                            <i class="fas fa-sign-in-alt"></i> Login Pemain
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>user-profil.php">
                            <i class="fas fa-user-circle"></i> Profil Saya
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    <?php if (isAdminLoggedIn()): ?>
                        <div class="dropdown user-dropdown">
                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-shield"></i> Admin: <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>admin/index.php">
                                        <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>admin/logout.php">
                                        <i class="fas fa-sign-out-alt"></i> Logout Admin
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown user-dropdown">
                            <button class="btn dropdown-toggle btn-outline-light" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Pemain'); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>user-profil.php">
                                        <i class="fas fa-id-card"></i> Profil Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>user-logout.php">
                                        <i class="fas fa-sign-out-alt"></i> Logout Pemain
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Tampilkan pesan jika ada -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show">
                <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message'], $_SESSION['message_type']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>
