<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';

// Proses login DULU (supaya login baru mengalahkan session lama)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $result = loginUser($conn, $username, $password);
        
        if ($result['success']) {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = 'success';
            header('Location: user-profil.php');
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

// Redirect jika sudah login
if (isLoggedIn() && isset($_SESSION['user_id'])) {
    header('Location: user-profil.php');
    exit();
}

$pageTitle = "Login Pemain";
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center g-0">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5">
            <div class="card shadow-lg border-0 mx-2">
                <div class="card-header bg-primary text-white text-center py-4 px-3">
                    <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> Login Pemain</h4>
                    <p class="mb-0 mt-2 small">Masuk ke akun Anda untuk melihat jadwal latihan dan informasi lainnya</p>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['registration_username'])): ?>
                        <div class="alert alert-success">
                            <h6><i class="fas fa-check-circle"></i> Pendaftaran Berhasil!</h6>
                            <p class="mb-1"><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['registration_username']); ?></p>
                            <p class="mb-0"><strong>Password:</strong> <?php echo htmlspecialchars($_SESSION['registration_password']); ?></p>
                            <small class="text-muted">Silakan gunakan kredensial ini untuk login.</small>
                        </div>
                        <?php unset($_SESSION['registration_username'], $_SESSION['registration_password']); ?>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username atau Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                                       placeholder="Masukkan username atau email" required autofocus>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Masukkan password" required>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Masuk
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Belum punya akun? <a href="form-pendaftaran-a.php">Daftar di sini</a></p>
                        <hr>
                        <p class="text-muted mt-2 mb-0">
                            <a href="admin/login.php" class="text-decoration-none text-secondary">
                                <i class="fas fa-user-shield"></i> Login sebagai Admin
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>