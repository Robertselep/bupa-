<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Start output buffering
ob_start();

// Pastikan langkah C sudah diisi
if (!isset($_SESSION['registration']['step_c'])) {
    $_SESSION['message'] = 'Silakan isi pernyataan & persetujuan terlebih dahulu.';
    $_SESSION['message_type'] = 'warning';
    header('Location: form-pendaftaran-c.php');
    exit();
}

// Ambil data lama jika ada
$old = $_SESSION['registration']['step_d'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['message'] = 'Token keamanan tidak valid. Silakan coba lagi.';
        $_SESSION['message_type'] = 'danger';
    } else {
        $errors = [];
        $fatherName = trim($_POST['fatherName'] ?? '');
        $motherName = trim($_POST['motherName'] ?? '');
        $parentPhone = trim($_POST['parentPhone'] ?? '');
        $parentOccupation = trim($_POST['parentOccupation'] ?? '');

        if ($fatherName === '') {
            $errors[] = 'fatherName';
        }
        if ($motherName === '') {
            $errors[] = 'motherName';
        }
        if ($parentPhone === '') {
            $errors[] = 'parentPhone';
        } elseif (!preg_match('/^[0-9]{10,13}$/', $parentPhone)) {
            $errors[] = 'parentPhone_format';
        }
        if ($parentOccupation === '') {
            $errors[] = 'parentOccupation';
        }

        if (empty($errors)) {
            $sessionData = [
                'fatherName' => sanitize($fatherName),
                'motherName' => sanitize($motherName),
                'parentPhone' => sanitize($parentPhone),
                'parentOccupation' => sanitize($parentOccupation)
            ];
            
            set_registration_data($sessionData, 'd');

            // lanjut ke review
            header('Location: form-pendaftaran-review.php');
            exit();
        } else {
            $_SESSION['message'] = 'Mohon lengkapi semua field yang wajib diisi dengan benar.';
            $_SESSION['message_type'] = 'danger';
        }
    }
}

$pageTitle = "Pendaftaran - Data Orang Tua";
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
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-text {
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 5px;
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
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(30, 60, 114, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 126, 95, 0.4);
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
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="container-custom">
        <?php $currentStep = 4; include 'includes/progress-bar.php'; ?>
        <div class="card-custom">
            <div class="card-header-custom text-center">
                <div class="header-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h2>Data Orang Tua / Wali</h2>
                <p>Silakan isi informasi orang tua atau wali</p>
            </div>
            <div class="card-body-custom">
                <form method="POST" action="" id="formStepD" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <div class="form-grid">
                        <!-- Nama Ayah -->
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-male"></i> Nama Ayah <span class="text-danger">*</span></label>
                            <input type="text" name="fatherName" class="form-control" placeholder="Nama lengkap ayah" value="<?php echo isset($old['fatherName']) ? htmlspecialchars($old['fatherName']) : ''; ?>" required>
                        </div>
                        <!-- Nama Ibu -->
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-female"></i> Nama Ibu <span class="text-danger">*</span></label>
                            <input type="text" name="motherName" class="form-control" placeholder="Nama lengkap ibu" value="<?php echo isset($old['motherName']) ? htmlspecialchars($old['motherName']) : ''; ?>" required>
                        </div>
                        <!-- Nomor HP Orang Tua -->
                        <div class="form-group full-width">
                            <label class="form-label"><i class="fas fa-phone-alt"></i> Nomor HP Orang Tua <span class="text-danger">*</span></label>
                            <input type="tel" name="parentPhone" class="form-control" placeholder="081234567890" value="<?php echo isset($old['parentPhone']) ? htmlspecialchars($old['parentPhone']) : ''; ?>" required>
                            <div class="invalid-feedback">Nomor HP harus 10-13 digit angka</div>
                        </div>
                        <!-- Pekerjaan Orang Tua -->
                        <div class="form-group full-width">
                            <label class="form-label"><i class="fas fa-briefcase"></i> Pekerjaan Orang Tua <span class="text-danger">*</span></label>
                            <input type="text" name="parentOccupation" class="form-control" placeholder="Contoh: Petani, Guru, dll" value="<?php echo isset($old['parentOccupation']) ? htmlspecialchars($old['parentOccupation']) : ''; ?>" required>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="button-group">
                        <a href="form-pendaftaran-c.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Simpan &amp; Lanjutkan <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS validation -->
    <script>
        document.getElementById('formStepD').addEventListener('submit', function(e) {
            let isValid = true;
            const father = document.querySelector('input[name="fatherName"]');
            const mother = document.querySelector('input[name="motherName"]');
            const phone = document.querySelector('input[name="parentPhone"]');
            const job = document.querySelector('input[name="parentOccupation"]');

            // Bersihkan nomor HP dari spasi dan karakter non-angka
            const cleanPhone = phone.value.replace(/[^0-9]/g, '');

            [father, mother, phone, job].forEach(f => f.classList.remove('is-invalid'));

            if (!father.value.trim()) {
                isValid = false;
                father.classList.add('is-invalid');
            }
            if (!mother.value.trim()) {
                isValid = false;
                mother.classList.add('is-invalid');
            }
            // Validasi nomor HP - gunakan phone yang sudah dibersihkan
            if (!cleanPhone || cleanPhone.length < 10 || cleanPhone.length > 13) {
                isValid = false;
                phone.classList.add('is-invalid');
            }
            if (!job.value.trim()) {
                isValid = false;
                job.classList.add('is-invalid');
            }

            if (!isValid) {
                e.preventDefault();
            } else {
                // Jika valid, simpan nomor HP yang sudah dibersihkan
                phone.value = cleanPhone;
            }
        });
        
        // Format nomor HP secara real-time - hanya angka
        document.querySelector('input[name="parentPhone"]').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>
