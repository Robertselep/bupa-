<?php
// form-pendaftaran-c.php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Start output buffering for safe redirects
ob_start();

// CEK APAKAH STEP B SUDAH DIISI
if (!isset($_SESSION['registration']['step_b'])) {
    $_SESSION['message'] = 'Silakan isi informasi club terlebih dahulu.';
    $_SESSION['message_type'] = 'warning';
    header('Location: form-pendaftaran-b.php');
    exit();
}

// Debug: Log session status
error_log('Form C - Session registration: ' . print_r($_SESSION['registration'] ?? 'not set', true));
error_log('Form C - Step B exists: ' . (isset($_SESSION['registration']['step_b']) ? 'yes' : 'no'));

// Ambil data yang sudah diisi sebelumnya (jika ada)
$old = isset($_SESSION['registration']['step_c']) ? $_SESSION['registration']['step_c'] : [];

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log('Form C - POST received: ' . print_r($_POST, true));
    // CSRF protection
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        error_log('Form C - CSRF token invalid');
        $_SESSION['message'] = 'Token keamanan tidak valid. Silakan coba lagi.';
        $_SESSION['message_type'] = 'danger';
    } else {
        error_log('Form C - CSRF token valid');
    
    // Validasi data
    $errors = [];
    

    
    if (!isset($_POST['confirmData']) || $_POST['confirmData'] !== 'on') {
        $errors[] = 'confirmData';
    }
    
    error_log('Form C - Validation errors: ' . print_r($errors, true));
    
    // Jika tidak ada error, simpan ke session
    if (empty($errors)) {
        $sessionData = [
            'declarantName' => '', // Removed field
            'declarantRole' => '', // Removed field
            'signatureDate' => date('Y-m-d')
        ];
        
        set_registration_data($sessionData, 'c');
        error_log('Form C - Step C saved, redirecting to step D');
        // Redirect ke halaman data orang tua (langkah berikutnya)
        header('Location: form-pendaftaran-d.php');
        exit();
    } else {
        $error_message = "Mohon lengkapi semua field yang wajib diisi.";
    }
    } // Close else block for CSRF validation
}

$pageTitle = "Pendaftaran - Pernyataan & Persetujuan";
include 'includes/header-user.php';
?>

    <style>
        /* GLOBAL STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }
        
        /* CONTAINER FULL WIDTH */
        .container-custom {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }
        
        /* NAVBAR */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 15px 30px;
            margin-bottom: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: white !important;
            text-decoration: none;
        }
        
        .navbar-brand i {
            color: #ff7e5f;
            margin-right: 10px;
        }
        
        /* PROGRESS BAR */
        .progress-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 20px 30px;
            margin-bottom: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }
        
        .step {
            text-align: center;
            flex: 1;
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.3);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.3rem;
            margin: 0 auto 10px;
        }
        
        .step.completed .step-number {
            background: #28a745;
            border-color: white;
        }
        
        .step.active .step-number {
            background: #ff7e5f;
            border-color: white;
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(255, 126, 95, 0.5);
        }
        
        .step-title {
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .step.active .step-title {
            color: #ff7e5f;
            font-weight: bold;
        }
        
        .progress-line {
            height: 3px;
            background: rgba(255, 255, 255, 0.2);
            flex: 1;
            margin: 0 10px;
            position: relative;
            top: -20px;
        }
        
        .progress-line.active {
            background: linear-gradient(90deg, #ff7e5f, #28a745);
        }
        
        /* CARD UTAMA */
        .card-custom {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            margin-bottom: 40px;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 40px 50px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        }
        
        .header-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .header-icon i {
            font-size: 2.5rem;
            color: white;
        }
        
        .card-header-custom h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e3c72;
            margin-bottom: 5px;
        }
        
        .card-header-custom p {
            color: #6c757d;
            font-size: 1.1rem;
            margin: 0;
        }
        
        .card-body-custom {
            padding: 50px;
        }
        
        /* TERMS BOX */
        .terms-box {
            background: linear-gradient(135deg, #fff3cd, #ffe69c);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
            border-left: 5px solid #ffc107;
        }
        
        .terms-box h4 {
            color: #856404;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .terms-box h4 i {
            margin-right: 10px;
        }
        
        .terms-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .terms-list li {
            padding: 12px 0;
            border-bottom: 1px solid rgba(133, 116, 4, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            color: #856404;
        }
        
        .terms-list li:last-child {
            border-bottom: none;
        }
        
        .terms-list li i {
            color: #28a745;
            font-size: 1.3rem;
        }
        
        /* FORM GRID */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-label {
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-label i {
            color: #ff7e5f;
        }
        
        .form-control, .form-select {
            border: 2px solid #dee2e6;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1rem;
            transition: all 0.3s;
            width: 100%;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #ff7e5f;
            box-shadow: 0 0 0 4px rgba(255, 126, 95, 0.1);
            outline: none;
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
        }
        
        /* CHECKBOX */
        .form-check {
            margin: 30px 0;
            padding-left: 35px;
        }
        
        .form-check-input {
            width: 20px;
            height: 20px;
            margin-left: -35px;
            border: 2px solid #dee2e6;
        }
        
        .form-check-input:checked {
            background-color: #28a745;
            border-color: #28a745;
        }
        
        .form-check-label {
            font-size: 1rem;
            color: #1e3c72;
            font-weight: 500;
        }
        
        /* BUTTONS */
        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #dee2e6;
        }
        
        .btn {
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(30, 60, 114, 0.4);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #1e3c72;
            color: #1e3c72;
        }
        
        .btn-outline:hover {
            background: #1e3c72;
            color: white;
        }
        
        /* ALERT */
        .alert-custom {
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 5px solid #ffc107;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        

        
        /* RESPONSIVE */
        @media (max-width: 992px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .full-width {
                grid-column: span 1;
            }
            
            .card-header-custom {
                padding: 30px;
            }
            
            .card-header-custom h2 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .container-custom {
                padding: 0 15px;
            }
            
            .progress-container {
                display: none;
            }
            
            .card-body-custom {
                padding: 30px 20px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* LOADING */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    <div class="container-custom">
        <!-- PROGRESS STEPS -->
        <?php $currentStep = 3; ?>
        <?php include 'includes/progress-bar.php'; ?>

        <!-- ALERT MESSAGES -->
        <?php if (isset($error_message)): ?>
            <div class="alert-custom alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert-custom alert-<?php echo $_SESSION['message_type']; ?>">
                <i class="fas fa-info-circle"></i>
                <span><?php echo $_SESSION['message']; ?></span>
            </div>
            <?php 
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>

        <!-- MAIN CARD -->
        <div class="card-custom">
            <div class="card-header-custom">
                <div class="header-icon">
                    <i class="fas fa-file-signature"></i>
                </div>
                <h2>Pernyataan & Persetujuan</h2>
                <p>Baca dan setujui ketentuan club sebelum melanjutkan</p>
            </div>
            
            <div class="card-body-custom">
                <!-- TERMS AND CONDITIONS -->
                <div class="terms-box">
                    <h4><i class="fas fa-gavel"></i> Pernyataan Calon Pemain</h4>
                    <ul class="terms-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            Saya menyatakan bahwa data yang saya berikan adalah benar dan dapat dipertanggungjawabkan.
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            Saya bersedia mengikuti semua peraturan dan tata tertib yang berlaku di Club Sepakbola Burneh Putra.
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            Saya memahami jadwal latihan (Senin & Kamis, 16.00-18.00 WIB) dan akan hadir tepat waktu.
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            Saya setuju dengan iuran bulanan sebesar Rp 50.000 dan akan membayar tepat waktu.
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            Saya memahami bahwa sepakbola memiliki risiko cedera dan akan bertanggung jawab atas diri sendiri.
                        </li>
                    </ul>
                </div>

                <!-- FORM -->
                <form method="POST" action="" id="stepCForm">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">




                    <!-- Confirmation Checkbox -->
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="confirmData" id="confirmData" required>
                        <label class="form-check-label" for="confirmData">
                            <strong>Saya menyatakan bahwa semua data yang saya berikan adalah benar</strong> dan saya setuju dengan semua ketentuan yang berlaku.
                        </label>
                    </div>

                    <!-- BUTTONS -->
                    <div class="button-group">
                        <a href="form-pendaftaran-b.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i>
                            Simpan & Lanjutkan
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        document.getElementById('stepCForm').addEventListener('submit', function(e) {
            let isValid = true;
            let errors = [];
            

            const confirm = document.getElementById('confirmData');
            
            if (confirm) confirm.classList.remove('is-invalid');
            

            
            // Validasi Checkbox
            if (!confirm.checked) {
                isValid = false;
                errors.push('Anda harus menyetujui pernyataan');
                confirm.classList.add('is-invalid');
            }
            
            if (!isValid) {
                e.preventDefault();
                
                // Buat alert error
                let alertHTML = '<div class="alert-custom alert-danger"><i class="fas fa-exclamation-circle"></i>';
                alertHTML += '<span>Mohon lengkapi:<br>';
                errors.forEach(err => {
                    alertHTML += '• ' + err + '<br>';
                });
                alertHTML += '</span></div>';
                
                // Hapus alert lama
                const oldAlert = document.querySelector('.alert-custom');
                if (oldAlert) oldAlert.remove();
                
                // Insert alert baru
                document.querySelector('.container-custom').insertAdjacentHTML('afterbegin', alertHTML);
                
                // Scroll ke alert
                document.querySelector('.alert-custom').scrollIntoView({ behavior: 'smooth' });
            } else {
                // Tampilkan loading
                document.getElementById('submitBtn').innerHTML = '<span class="spinner"></span> Memproses...';
                document.getElementById('submitBtn').disabled = true;
            }
        });
        

    </script>
</body>
</html>
<?php
// Flush output buffer
ob_end_flush();
// No footer needed
?>