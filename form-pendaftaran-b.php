<?php
// form-pendaftaran-b.php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Start output buffering for safe redirects
ob_start();

// CEK APAKAH STEP A SUDAH DIISI
if (!isset($_SESSION['registration']['step_a'])) {
    $_SESSION['message'] = 'Silakan isi data pemain terlebih dahulu.';
    $_SESSION['message_type'] = 'warning';
    header('Location: form-pendaftaran-a.php');
    exit();
}

// Ambil data yang sudah diisi sebelumnya (jika ada)
$old = isset($_SESSION['registration']['step_b']) ? $_SESSION['registration']['step_b'] : [];

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log('Form B - POST received: ' . print_r($_POST, true));
    // CSRF protection
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        error_log('Form B - CSRF token invalid');
        $_SESSION['message'] = 'Token keamanan tidak valid. Silakan coba lagi.';
        $_SESSION['message_type'] = 'danger';
    } else {
        error_log('Form B - CSRF token valid');
    
    // Validasi data
    $errors = [];
    

    
    if (empty($_POST['transportation'])) {
        $errors[] = 'transportation';
    }
    
    if (empty($_POST['availability'])) {
        $errors[] = 'availability';
    }
    
    if (empty($_POST['additionalNotes'])) {
        $errors[] = 'additionalNotes';
    }
    
    error_log('Form B - Validation errors: ' . print_r($errors, true));
    
    // Jika tidak ada error, simpan ke session
    if (empty($errors)) {
        $sessionData = [
            'transportation' => $_POST['transportation'],
            'availability' => $_POST['availability'],
            'additionalNotes' => $_POST['additionalNotes']
        ];
        
        set_registration_data($sessionData, 'b');
        
        error_log('Form B - Step B saved: ' . print_r($sessionData, true));
        error_log('Form B - Redirecting to form C');
        // Redirect ke halaman berikutnya
        header('Location: form-pendaftaran-c.php');
        exit();
    } else {
        $error_message = "Mohon lengkapi semua field yang wajib diisi.";
    }
    } // Close else block for CSRF validation
}

$pageTitle = "Pendaftaran - Informasi Club";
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
        
        /* INFO BOX */
        .info-box {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
            border-left: 5px solid #ff7e5f;
        }
        
        .info-box h4 {
            color: #1e3c72;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .info-box h4 i {
            color: #ff7e5f;
            margin-right: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .info-item i {
            font-size: 1.5rem;
            color: #28a745;
        }
        
        .info-item strong {
            color: #1e3c72;
            margin-right: 5px;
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
        <div class="progress-container">
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-title">Data Pemain</div>
                </div>
                <div class="progress-line active"></div>
                <div class="step active">
                    <div class="step-number">2</div>
                    <div class="step-title">Informasi Club</div>
                </div>
                <div class="progress-line"></div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-title">Persetujuan</div>
                </div>
                <div class="progress-line"></div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-title">Review</div>
                </div>
            </div>
        </div>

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
                    <i class="fas fa-club"></i>
                </div>
                <h2>Informasi Club</h2>
                <p>Lengkapi data berikut untuk informasi keikutsertaan di club</p>
            </div>
            
            <div class="card-body-custom">
                <!-- INFO BOX -->
                <div class="info-box">
                    <h4><i class="fas fa-info-circle"></i> Informasi Club Burneh Putra</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fas fa-calendar-check"></i>
                            <span><strong>Jadwal:</strong> Senin & Kamis, 16.00-18.00</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Lokasi:</strong> Lapangan Desa Burneh</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <span><strong>Iuran:</strong> Rp 50.000/bulan</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-tshirt"></i>
                            <span><strong>Perlengkapan:</strong> Sepatu, deker, kaos kaki</span>
                        </div>
                    </div>
                </div>

                <!-- FORM -->
                <form method="POST" action="" id="formStepB">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <div class="form-grid">


                        <!-- Transportasi -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-bus"></i>
                                Transportasi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="transportation" required>
                                <option value="">-- Pilih Transportasi --</option>
                                <option value="Jalan Kaki" <?php echo (isset($old['transportation']) && $old['transportation'] == 'Jalan Kaki') ? 'selected' : ''; ?>>Jalan Kaki</option>
                                <option value="Sepeda" <?php echo (isset($old['transportation']) && $old['transportation'] == 'Sepeda') ? 'selected' : ''; ?>>Sepeda</option>
                                <option value="Motor" <?php echo (isset($old['transportation']) && $old['transportation'] == 'Motor') ? 'selected' : ''; ?>>Motor (diantar)</option>
                                <option value="Mobil" <?php echo (isset($old['transportation']) && $old['transportation'] == 'Mobil') ? 'selected' : ''; ?>>Mobil (diantar)</option>
                                <option value="Angkutan Umum" <?php echo (isset($old['transportation']) && $old['transportation'] == 'Angkutan Umum') ? 'selected' : ''; ?>>Angkutan Umum</option>
                                <option value="Lainnya" <?php echo (isset($old['transportation']) && $old['transportation'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>

                        <!-- Ketersediaan -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-clock"></i>
                                Ketersediaan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="availability" required>
                                <option value="">-- Pilih Ketersediaan --</option>
                                <option value="Penuh" <?php echo (isset($old['availability']) && $old['availability'] == 'Penuh') ? 'selected' : ''; ?>>Bisa semua jadwal (Senin & Kamis)</option>
                                <option value="Sebagian" <?php echo (isset($old['availability']) && $old['availability'] == 'Sebagian') ? 'selected' : ''; ?>>Hanya bisa sebagian jadwal</option>
                                <option value="Terbatas" <?php echo (isset($old['availability']) && $old['availability'] == 'Terbatas') ? 'selected' : ''; ?>>Ketersediaan terbatas</option>
                            </select>
                        </div>

                        <!-- Catatan Tambahan -->
                        <div class="form-group full-width">
                            <label class="form-label">
                                <i class="fas fa-pencil-alt"></i>
                                Catatan Tambahan <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" 
                                      name="additionalNotes" 
                                      placeholder="Contoh: Jadwal sekolah yang bentrok, kondisi kesehatan khusus, dll"
                                      required><?php echo isset($old['additionalNotes']) ? htmlspecialchars($old['additionalNotes']) : ''; ?></textarea>
                            <div class="form-text">
                                <i class="fas fa-info-circle"></i>
                                Informasi penting lainnya yang perlu diketahui pelatih
                            </div>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="button-group">
                        <a href="form-pendaftaran-a.php" class="btn btn-outline">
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
        document.getElementById('formStepB').addEventListener('submit', function(e) {
            let isValid = true;
            let errors = [];
            

            const transportation = document.querySelector('select[name="transportation"]');
            const availability = document.querySelector('select[name="availability"]');
            const notes = document.querySelector('textarea[name="additionalNotes"]');
            
            [transportation, availability, notes].forEach(field => {
                field.classList.remove('is-invalid');
            });
            

            
            // Validasi Transportasi
            if (!transportation.value) {
                isValid = false;
                errors.push('Pilih transportasi');
                transportation.classList.add('is-invalid');
            }
            
            // Validasi Ketersediaan
            if (!availability.value) {
                isValid = false;
                errors.push('Pilih ketersediaan latihan');
                availability.classList.add('is-invalid');
            }
            
            // Validasi Catatan
            if (!notes.value.trim()) {
                isValid = false;
                errors.push('Catatan tambahan harus diisi');
                notes.classList.add('is-invalid');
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