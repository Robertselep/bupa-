<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Redirect if already logged in as admin
if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit();
}

$pageTitle = "Login Admin";
// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['message'] = 'Token keamanan tidak valid!';
        $_SESSION['message_type'] = 'danger';
    } else {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        
        $result = loginAdmin($conn, $username, $password);
        
        if ($result['success']) {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = 'success';
            
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = 'danger';
        }
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow login-hero animate" data-anim="zoomIn" data-delay="160">
            <div class="card-header bg-primary text-white">
                <?php
                $logoPng = __DIR__ . '/../assets/img/logo.png';
                $logoSvg = __DIR__ . '/../assets/img/logo.svg';
                $logoUrlPng = '../assets/img/logo.png';
                $logoUrlSvg = '../assets/img/logo.svg';
                ?>
                <div class="d-flex align-items-center">
                    <?php if (file_exists($logoPng)): ?>
                        <img src="<?php echo $logoUrlPng; ?>" alt="Logo" class="login-logo me-2">
                    <?php elseif (file_exists($logoSvg)): ?>
                        <img src="<?php echo $logoUrlSvg; ?>" alt="Logo" class="login-logo me-2">
                    <?php else: ?>
                        <div class="login-logo fallback me-2"><i class="fas fa-futbol"></i></div>
                    <?php endif; ?>
                    <h4 class="card-title mb-0"><i class="fas fa-lock"></i> Login Admin</h4>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="login" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                        <a href="../reset-password.php" class="btn btn-outline-secondary btn-lg" role="button">
                            <i class="fas fa-unlock-alt"></i> Reset Password
                        </a>
                    </div>
                </form>
                
                <div class="text-center mt-3">
                    <a href="../index.php" class="text-decoration-none">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
                
                <!-- Demo credentials info -->
                <div class="alert alert-info mt-4">
                    <small>
                        <strong>Info Login Demo:</strong><br>
                        Username: <code>admin</code><br>
                        Password: <code>password</code>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
