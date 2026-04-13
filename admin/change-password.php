<?php
// admin/change-password.php
require_once '../includes/config.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'])) {
        $_SESSION['message'] = 'Token keamanan tidak valid!';
        $_SESSION['message_type'] = 'danger';
        header('Location: index.php');
        exit();
    }
    
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validate passwords
    if ($newPassword !== $confirmPassword) {
        $_SESSION['message'] = 'Password baru dan konfirmasi tidak cocok!';
        $_SESSION['message_type'] = 'danger';
    } elseif (strlen($newPassword) < 6) {
        $_SESSION['message'] = 'Password baru minimal 6 karakter!';
        $_SESSION['message_type'] = 'danger';
    } else {
        $result = changePassword($conn, $_SESSION['admin_id'], $currentPassword, $newPassword);
        $_SESSION['message'] = $result['message'];
        $_SESSION['message_type'] = $result['success'] ? 'success' : 'danger';
    }
}

header('Location: index.php');
exit();
?>