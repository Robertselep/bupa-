<?php
// includes/functions.php

// Fungsi cek login Pemain
function isLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

// Fungsi cek login Admin
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Fungsi untuk membersihkan session Admin saat login
function clearAdminSession() {
    unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_name'], $_SESSION['admin_logged_in']);
}

// Fungsi untuk membersihkan session Pemain saat login
function clearUserSession() {
    unset($_SESSION['user_id'], $_SESSION['user_username'], $_SESSION['user_name'], $_SESSION['user_logged_in']);
    clear_registration_data();
}

// Fungsi legacy (untuk kompatibilitas)
function clearSession() {
    // Sebaiknya gunakan fungsi spesifik peran, tapi ini dihapus dari penggunaan login baru
}

// Fungsi generate nomor registrasi
function generateRegistrationNumber($conn) {
    $year = date('Y');
    $month = date('m');
    
    $query = "SELECT COUNT(*) as total FROM registrations WHERE YEAR(created_at) = ? AND MONTH(created_at) = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $year, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $sequence = str_pad($row['total'] + 1, 4, '0', STR_PAD_LEFT);
    
    return "REG/{$year}{$month}/{$sequence}";
}

// Fungsi encode array ke JSON
function jsonEncodeArray($array) {
    return json_encode($array, JSON_UNESCAPED_UNICODE);
}

// Fungsi decode JSON ke array
function jsonDecodeArray($json) {
    return json_decode($json, true) ?? [];
}

// Fungsi validasi email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fungsi validasi phone
function validatePhone($phone) {
    return preg_match('/^[0-9]{10,13}$/', $phone);
}

// Fungsi sanitasi input
function sanitizeInput($data) {
    // Handle arrays recursively
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk mendapatkan user yang sedang login
function getCurrentUser($conn) {
    if (!isLoggedIn() || !isset($_SESSION['user_id'])) {
        return null;
    }
    
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

// Fungsi untuk redirect jika belum login (Pemain)
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}

// Fungsi untuk redirect jika bukan admin
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['message'] = 'Akses ditolak! Silakan login sebagai admin.';
        $_SESSION['message_type'] = 'danger';
        header("Location: " . BASE_URL . "admin/login.php");
        exit();
    }
}

// Fungsi untuk generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Fungsi untuk validasi CSRF token
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Fungsi untuk logout Admin
function logoutAdmin() {
    clearAdminSession();
    return ['success' => true, 'message' => 'Admin telah berhasil logout.'];
}

// Fungsi untuk logout Pemain
function logoutUserRole() {
    clearUserSession();
    return ['success' => true, 'message' => 'Anda telah berhasil logout.'];
}

// Fungsi untuk logout total (Opsional)
function logout() {
    $_SESSION = array();
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    session_destroy();
    return ['success' => true, 'message' => 'Semua sesi telah dibersihkan.'];
}

// Fungsi format tanggal Indonesia
function formatTanggalIndonesia($date) {
    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    
    $tgl = date('j', strtotime($date));
    $bln = $bulan[(int)date('m', strtotime($date))];
    $thn = date('Y', strtotime($date));
    
    return "$tgl $bln $thn";
}

// Fungsi hitung usia
function hitungUsia($birthDate) {
    $lahir = new DateTime($birthDate);
    $sekarang = new DateTime('today');
    $usia = $lahir->diff($sekarang);
    return $usia->y;
}

// Alias untuk sanitizeInput
function sanitize($data) {
    return sanitizeInput($data);
}

// Fungsi format tanggal dengan format yang bisa disesuaikan
function formatDateID($date, $format = 'd/m/Y') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

// Fungsi untuk mendapatkan badge status
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning">Menunggu</span>',
        'approved' => '<span class="badge bg-success">Disetujui</span>',
        'rejected' => '<span class="badge bg-danger">Ditolak</span>'
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">Tidak Diketahui</span>';
}

// Fungsi untuk log aktivitas
function logActivity($conn, $adminId, $action, $details = '') {
    $stmt = $conn->prepare("INSERT INTO activity_logs (id_admin, action, description, created_at) VALUES (?, ?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("iss", $adminId, $action, $details);
        $stmt->execute();
        $stmt->close();
    }
}

// Fungsi untuk registrasi step management
function is_registration_step_complete($step) {
    return isset($_SESSION['registration_step_' . $step]) && $_SESSION['registration_step_' . $step] === true;
}

function get_registration_data() {
    return [
        'step_a' => $_SESSION['registration']['step_a'] ?? [],
        'step_b' => $_SESSION['registration']['step_b'] ?? [],
        'step_c' => $_SESSION['registration']['step_c'] ?? [],
        'step_d' => $_SESSION['registration']['step_d'] ?? []
    ];
}

function clear_registration_data() {
    unset($_SESSION['registration']);
    unset($_SESSION['registration_step_a']);
    unset($_SESSION['registration_step_b']);
    unset($_SESSION['registration_step_c']);
    unset($_SESSION['registration_step_d']);
    unset($_SESSION['registration_data']);
}

function set_registration_data($data, $step) {
    if (!isset($_SESSION['registration'])) {
        $_SESSION['registration'] = [];
    }
    
    // Prefix step keys if necessary to match the structure
    $step_key = (strpos($step, 'step_') === 0) ? $step : 'step_' . $step;
    $_SESSION['registration'][$step_key] = $data;
    $_SESSION['registration_' . $step_key] = true;
}

// Fungsi untuk mendapatkan statistik dashboard
function getDashboardStats($conn) {
    $stats = [];
    
    $result = $conn->query("SELECT COUNT(*) as total FROM registrations");
    $stats['total_registrations'] = $result->fetch_assoc()['total'] ?? 0;
    
    $result = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE status = 'pending'");
    $stats['pending'] = $result->fetch_assoc()['total'] ?? 0;
    
    $result = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE status = 'approved'");
    $stats['approved'] = $result->fetch_assoc()['total'] ?? 0;
    
    $result = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE status = 'rejected'");
    $stats['rejected'] = $result->fetch_assoc()['total'] ?? 0;
    
    $result = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE status = 'approved'");
    $stats['total_members'] = $result->fetch_assoc()['total'] ?? 0;
    
    $result = $conn->query("SELECT COUNT(*) as total FROM admin");
    $stats['total_admins'] = $result->fetch_assoc()['total'] ?? 0;
    
    return $stats;
}

// Fungsi untuk mendapatkan registrasi terbaru
function getRecentRegistrations($conn, $limit = 5) {
    $stmt = $conn->prepare("SELECT r.*, r.id_regis as id, a.full_name as processed_by_name FROM registrations r 
                           LEFT JOIN admin a ON r.id_admin = a.id_admin 
                           ORDER BY r.created_at DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fungsi untuk redirect jika sudah login
function redirectIfLoggedIn() {
    $currentPage = basename($_SERVER['PHP_SELF']);
    $scriptName = $_SERVER['PHP_SELF'];
    $isAdminArea = (strpos($scriptName, '/admin/') !== false);
    $isAdminLoginFile = ($currentPage === 'login.php' && $isAdminArea);
    $isPlayerLoginFile = ($currentPage === 'login.php' && !$isAdminArea);

    if (isAdminLoggedIn()) {
        // Jika admin sudah login dan mencoba ke halaman login admin, lempar ke dashboard
        if ($isAdminLoginFile) {
            header('Location: ' . BASE_URL . 'admin/index.php');
            exit();
        }
    }

    if (isLoggedIn()) {
        // Jika pemain sudah login dan mencoba ke halaman login pemain, lempar ke profil
        if ($isPlayerLoginFile || $currentPage === 'index.php') {
            header('Location: ' . BASE_URL . 'user-profil.php');
            exit();
        }
    }
}

// Fungsi login khusus Admin
function loginAdmin($conn, $username, $password) {
    clearAdminSession();
    
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            if (isset($row['is_active']) && $row['is_active'] == 0) {
                return ['success' => false, 'message' => 'Akun Admin Anda tidak aktif.'];
            }
            
            $_SESSION['admin_id'] = $row['id_admin'];
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['admin_name'] = $row['full_name'];
            $_SESSION['admin_logged_in'] = true;
            
            // Update last login
            $upd = $conn->prepare("UPDATE admin SET last_login = NOW() WHERE id_admin = ?");
            $upd->bind_param("i", $row['id_admin']);
            $upd->execute();
            
            return [
                'success' => true,
                'message' => 'Login Admin berhasil! Selamat datang, ' . htmlspecialchars($row['full_name']) . '.'
            ];
        }
    }
    
    return ['success' => false, 'message' => 'Username atau password Admin salah!'];
}

// Fungsi login khusus User (Pemain)
function loginUser($conn, $username, $password) {
    clearUserSession();
    
    // Cari user: prioritas username, baru email
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            if ($row['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Akun Anda sedang dinonaktifkan atau belum disetujui. Silakan hubungi admin.'
                ];
            }
            
            $_SESSION['user_id'] = $row['id_user'];
            $_SESSION['user_username'] = $row['username'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['user_logged_in'] = true;
            
            // Update last login
            $upd = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id_user = ?");
            $upd->bind_param("i", $row['id_user']);
            $upd->execute();
            
            return [
                'success' => true,
                'message' => 'Login berhasil! Selamat datang, ' . htmlspecialchars($row['full_name']) . '.'
            ];
        }
    }
    
    return ['success' => false, 'message' => 'Username atau password salah!'];
}

