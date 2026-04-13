<?php
require_once 'includes/config.php';

$pageTitle = "Reset Password";
include 'includes/header.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate passwords
    if ($newPassword !== $confirmPassword) {
        $message = 'Password baru dan konfirmasi tidak cocok!';
        $messageType = 'danger';
    } elseif (strlen($newPassword) < 6) {
        $message = 'Password baru minimal 6 karakter!';
        $messageType = 'danger';
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id_admin as id FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            // Hash new password
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

            // Update password
            $updateStmt = $conn->prepare("UPDATE admin SET password = ? WHERE id_admin = ?");
            $updateStmt->bind_param("si", $newPasswordHash, $admin['id']);

            if ($updateStmt->execute()) {
                $message = 'Password berhasil direset! Silakan login dengan password baru Anda.';
                $messageType = 'success';
            } else {
                $message = 'Terjadi kesalahan saat mereset password.';
                $messageType = 'danger';
            }
        } else {
            $message = 'Username tidak ditemukan.';
            $messageType = 'danger';
        }
    }
}

// Always show the form
$showForm = true;
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0"><i class="fas fa-key"></i> Reset Password</h3>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($showForm): ?>
                        <p class="text-muted mb-4">
                            Masukkan password baru Anda.
                        </p>

                        <form method="POST" action="">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                            <div class="mb-3">
                                <label for="username" class="form-label">Username Target</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Reset Password
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center">
                            <p class="text-muted">Token reset tidak valid.</p>
                            <a href="forgot-password.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Lupa Password
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-3">
                        <a href="login.php" class="text-decoration-none">
                            <i class="fas fa-sign-in-alt"></i> Ke Halaman Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
