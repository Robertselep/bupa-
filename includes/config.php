  <?php
// includes/config.php

// Prevent multiple session starts
if (session_status() === PHP_SESSION_NONE) {
    // Set session cookie parameters for better persistence
    session_set_cookie_params([
        'lifetime' => 0, // Until browser closes
        'path' => '/',
        'domain' => '', // Leave empty for localhost
        'secure' => false, // Set to true if using HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
    // ensure a CSRF token exists for forms
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

// Error reporting untuk debugging (aktifkan jika perlu, matikan di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'putraburneh_club');

// Site configuration  
define('SITE_NAME', 'Club Sepakbola Burneh Putra');
define('SITE_URL', 'http://localhost/bupa/');

// Base URL function for dynamic detection
// Always returns the application root regardless of subdirectory depth
function getBaseURL() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Use DOCUMENT_ROOT to find the app root reliably
    $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
    $appRoot = rtrim(str_replace('\\', '/', dirname(dirname(__FILE__))), '/');

    if (!empty($docRoot) && strpos($appRoot, $docRoot) === 0) {
        $basePath = substr($appRoot, strlen($docRoot));
    } else {
        // Fallback: walk up from SCRIPT_NAME until we hit the app root folder name
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        // Strip /admin/ or any subdirectory added by sub-pages
        $basePath = '/bupa'; // hard-coded fallback
        if (preg_match('#^(/[^/]+/bupa)#i', $scriptName, $m)) {
            $basePath = $m[1];
        } elseif (preg_match('#^(/bupa)#i', $scriptName, $m)) {
            $basePath = $m[1];
        }
    }

    return rtrim($protocol . '://' . $host . $basePath, '/') . '/';
}

if (!defined('BASE_URL')) {
    define('BASE_URL', getBaseURL());
}

// Create database connection using global variable
$GLOBALS['conn'] = null;

try {
    $GLOBALS['conn'] = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($GLOBALS['conn']->connect_error) {
        throw new Exception("Connection failed: " . $GLOBALS['conn']->connect_error);
    }
    
    // Set charset to UTF-8mb4
    $GLOBALS['conn']->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Store connection in local variable for convenience 
$conn = &$GLOBALS['conn'];

// Include functions file
require_once __DIR__ . '/functions.php';
