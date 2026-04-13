<?php
session_start();

require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Initialize variables
$errors = $_SESSION['form_errors'] ?? [];
$fieldErrors = $_SESSION['form_errors'] ?? [];

// Generate CSRF token if not exists
generateCSRFToken();

// Process POST before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // CSRF protection
    if (!isset($_SESSION['csrf_token']) || !validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'csrf';
    }
    
    // Sanitize input
    $data = [];
    foreach ($_POST as $key => $value) {
        if (is_array($value)) {
            $data[$key] = array_map('trim', $value);
        } else {
            $data[$key] = trim($value);
        }
    }

    // Validasi required fields
    $required = ['fullName','birthPlace','birthDate','height','weight','address','school','grade','phone','email','password','password_confirm','bloodType','allergies','healthConditions'];
    foreach ($required as $r) {
        if (!isset($data[$r]) || strlen($data[$r]) === 0) {
            $errors[] = $r;
        }
    }

    // Validasi posisi
    if (empty($data['position']) || !is_array($data['position'])) {
        $errors[] = 'position';
    }

    // Validasi alasan
    if (empty($data['reason']) || !is_array($data['reason'])) {
        $errors[] = 'reason';
    }

    // Validasi conditional fields
    if (in_array('Lainnya', $data['reason'] ?? []) && empty(trim($data['reason_other_text'] ?? ''))) {
        $errors[] = 'reason_other_text';
    }
    
    if (($data['experience'] ?? '') === 'club_lain' && empty(trim($data['exp_club_text'] ?? ''))) {
        $errors[] = 'exp_club_text';
    }

    // Validasi nomor telepon
    $phone = preg_replace('/[^0-9]/', '', $data['phone']);
    if (!preg_match('/^[0-9]{10,13}$/', $phone)) {
        $errors[] = 'phone_format';
    } else {
        $data['phone'] = $phone;
    }

    // Validasi email
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'email_format';
    }

    // Validasi password
    if ($data['password'] !== $data['password_confirm']) {
        $errors[] = 'password_mismatch';
    } elseif (strlen($data['password']) < 6) {
        $errors[] = 'password_length';
    }

        if (empty($errors)) {
        // Simpan ke session menggunakan helper
        $sessionData = [
            'fullName' => $data['fullName'],
            'nickname' => $data['nickname'] ?? '',
            'birthPlace' => $data['birthPlace'],
            'birthDate' => $data['birthDate'],
            'height' => $data['height'],
            'weight' => $data['weight'],
            'address' => $data['address'],
            'school' => $data['school'],
            'grade' => $data['grade'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
            'bloodType' => $data['bloodType'],
            'allergies' => $data['allergies'],
            'healthConditions' => $data['healthConditions'],
            'position' => $data['position'],
            'reason' => $data['reason'],
            'reason_other_text' => $data['reason_other_text'] ?? '',
            'experience' => $data['experience'] ?? 'pemula',
            'exp_club_text' => $data['exp_club_text'] ?? ''
        ];
        
        set_registration_data($sessionData, 'a');
        
        // Redirect ke step B
        header('Location: form-pendaftaran-b.php');
        exit();
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['message'] = 'Mohon lengkapi semua field yang wajib diisi dengan benar.';
        $_SESSION['message_type'] = 'danger';
    }
}

// Now include header after POST processing
$pageTitle = "Formulir Pendaftaran - Data Diri";
include 'includes/header-user.php';

// Ambil data yang sudah diisi sebelumnya
$old = $_SESSION['registration']['step_a'] ?? [];
?>

    <style>
        :root {
            --primary: #1a2980;
            --primary-dark: #0f1a4d;
            --primary-light: #26d0ce;
            --secondary: #ff6b35;
            --secondary-dark: #e55a2b;
            --accent: #00d4ff;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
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
            line-height: 1.6;
        }
        
        /* Navbar */
        .navbar-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 2px solid rgba(255, 107, 53, 0.3);
            margin-bottom: 30px;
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
        
        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: white;
            color: var(--primary);
        }
        
        /* Main Container */
        .form-container {
            max-width: 1400px;
            margin: 0 auto 50px;
            padding: 0 20px;
        }
        
        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 40px;
            gap: 15px;
            background: white;
            padding: 20px 30px;
            border-radius: 60px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            flex: 1;
        }
        
        .step-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }
        
        .step-circle.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 10px 20px rgba(26, 41, 128, 0.3);
            transform: scale(1.1);
        }
        
        .step-circle.completed {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
        }
        
        .step-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #6b7280;
            text-align: center;
        }
        
        .step-label.active {
            color: var(--primary);
            font-weight: 700;
        }
        
        .step-connector {
            flex: 1;
            height: 3px;
            background: #e5e7eb;
            margin: 0 10px;
            position: relative;
            top: -15px;
        }
        
        .step-connector.active {
            background: linear-gradient(90deg, var(--primary), var(--success));
        }
        
        /* Card Premium */
        .card-premium {
            background: white;
            border: none;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 25px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .card-header-premium h3 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .card-header-premium i {
            color: var(--secondary);
            font-size: 2rem;
        }
        
        .card-body-premium {
            padding: 40px;
        }
        
        /* Form Controls */
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .form-label i {
            color: var(--primary);
        }
        
        .form-control, .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(26, 41, 128, 0.1);
        }
        
        .form-control.is-invalid {
            border-color: var(--danger);
        }
        
        /* Position Grid */
        .position-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        
        .position-item {
            background: #f8fafc;
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.2s ease;
        }
        
        .position-item:hover {
            background: #e5e7eb;
        }
        
        /* Button Styles */
        .btn {
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            box-shadow: 0 10px 20px rgba(26, 41, 128, 0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(26, 41, 128, 0.3);
        }
        
        .btn-outline-secondary {
            border: 2px solid #d1d5db;
            color: #4b5563;
            background: transparent;
        }
        
        .btn-outline-secondary:hover {
            background: #f3f4f6;
            transform: translateY(-2px);
        }
        
        /* Alert */
        .alert-premium {
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
            font-weight: 500;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 5px solid #dc2626;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .progress-steps {
                flex-wrap: wrap;
                border-radius: 30px;
                padding: 15px;
            }
            
            .step-item {
                min-width: 70px;
            }
            
            .step-connector {
                display: none;
            }
            
            .card-body-premium {
                padding: 25px;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .d-flex {
                flex-direction: column;
            }
        }

        /* Bootstrap Validation Styling */
        .was-validated .form-control:invalid,
        .was-validated .form-select:invalid {
            border-color: var(--danger);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        .was-validated .form-control:invalid:focus,
        .was-validated .form-select:invalid:focus {
            border-color: var(--danger);
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }

        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: var(--danger);
        }

        .was-validated .form-control:invalid ~ .invalid-feedback,
        .was-validated .form-select:invalid ~ .invalid-feedback {
            display: block;
        }

        .checkbox-error {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

        .alert {
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
            font-weight: 500;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 5px solid #dc2626;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-left: 5px solid #10b981;
        }

        /* Password Toggle Styling */
        .password-toggle {
            cursor: pointer;
            border-top-right-radius: 15px !important;
            border-bottom-right-radius: 15px !important;
            background: #fff;
            border: 2px solid #e5e7eb;
            border-left: none;
            color: var(--gray);
            display: flex;
            align-items: center;
            padding: 0 15px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary);
            background: #f8fafc;
        }

        .input-group > .form-control:focus + .password-toggle {
            border-color: var(--primary);
        }

        .input-group > .form-control.is-invalid + .password-toggle {
            border-color: var(--danger);
        }
    </style>

    <div class="form-container">
        <!-- Progress Steps -->
        <?php $currentStep = 1; ?>
        <?php include 'includes/progress-bar.php'; ?>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                <i class="fas <?php echo $_SESSION['message_type'] === 'danger' ? 'fa-exclamation-circle' : 'fa-info-circle'; ?> me-2"></i>
                <?php 
                echo $_SESSION['message'];
                
                // Tampilkan field yang error jika ada
                if (!empty($_SESSION['form_errors'])) {
                    echo '<ul class="mb-0 mt-2">';
                    foreach ($_SESSION['form_errors'] as $error) {
                        echo '<li>' . htmlspecialchars($error) . '</li>';
                    }
                    echo '</ul>';
                }
                
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                unset($_SESSION['form_errors']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="card-premium">
            <div class="card-header-premium">
                <i class="fas fa-user"></i>
                <h3>Data Pemain</h3>
            </div>
            
            <div class="card-body-premium">
                <form method="POST" id="stepAForm">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <div class="row g-4">
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-id-card"></i> Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control <?php echo in_array('fullName', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="fullName" value="<?php echo htmlspecialchars($old['fullName'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-smile"></i> Nama Panggilan
                            </label>
                            <input type="text" class="form-control" name="nickname" 
                                   value="<?php echo htmlspecialchars($old['nickname'] ?? ''); ?>">
                        </div>
                        
                        <!-- Tempat/Tgl Lahir -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Tempat Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control <?php echo in_array('birthPlace', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="birthPlace" value="<?php echo htmlspecialchars($old['birthPlace'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-calendar"></i> Tanggal Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control <?php echo in_array('birthDate', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="birthDate" value="<?php echo htmlspecialchars($old['birthDate'] ?? ''); ?>" required>
                        </div>
                        
                        <!-- Tinggi/Berat -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-ruler"></i> Tinggi Badan (cm) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control <?php echo in_array('height', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="height" placeholder="Contoh: 150" value="<?php echo htmlspecialchars($old['height'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-weight-scale"></i> Berat Badan (kg) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control <?php echo in_array('weight', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="weight" placeholder="Contoh: 45.5" step="0.1" value="<?php echo htmlspecialchars($old['weight'] ?? ''); ?>" required>
                        </div>
                        
                        <!-- Alamat -->
                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-home"></i> Alamat Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control <?php echo in_array('address', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                      name="address" rows="3" required><?php echo htmlspecialchars($old['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <!-- Sekolah -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-school"></i> Asal Sekolah <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control <?php echo in_array('school', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="school" value="<?php echo htmlspecialchars($old['school'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-layer-group"></i> Kelas <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control <?php echo in_array('grade', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="grade" placeholder="Contoh: 5 SD / 8 SMP" value="<?php echo htmlspecialchars($old['grade'] ?? ''); ?>" required>
                        </div>
                        
                        <!-- Kontak -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-phone"></i> Nomor Handphone <span class="text-danger">*</span>
                            </label>
                            <input type="tel" class="form-control <?php echo in_array('phone', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="phone" pattern="[0-9]{10,13}" placeholder="081234567890" 
                                   value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>" required>
                            <div class="invalid-feedback">
                                Nomor handphone harus 10-13 digit angka
                            </div>
                            <small class="text-muted">10-13 digit angka</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control <?php echo in_array('email', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                   name="email" placeholder="nama@email.com" value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> Buat Kata Sandi <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php echo (in_array('password', $fieldErrors) || in_array('password_mismatch', $fieldErrors) || in_array('password_length', $fieldErrors)) ? 'is-invalid' : ''; ?>" 
                                       name="password" id="password" placeholder="Minimal 6 karakter" required>
                                <span class="password-toggle" onclick="togglePassword('password', this)">
                                    <i class="fas fa-eye"></i>
                                </span>
                                <?php if (in_array('password_length', $fieldErrors)): ?>
                                    <div class="invalid-feedback">Kata sandi minimal 6 karakter.</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-shield-alt"></i> Konfirmasi Kata Sandi <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php echo in_array('password_mismatch', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                       name="password_confirm" id="password_confirm" placeholder="Ulangi kata sandi" required>
                                <span class="password-toggle" onclick="togglePassword('password_confirm', this)">
                                    <i class="fas fa-eye"></i>
                                </span>
                                <?php if (in_array('password_mismatch', $fieldErrors)): ?>
                                    <div class="invalid-feedback">Konfirmasi kata sandi tidak cocok.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Kesehatan -->
                    <div class="card mt-4 p-3 bg-light">
                        <h5 class="mb-3"><i class="fas fa-heartbeat text-primary"></i> Informasi Kesehatan</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Golongan Darah <span class="text-danger">*</span></label>
                                <select class="form-select <?php echo in_array('bloodType', $fieldErrors) ? 'is-invalid' : ''; ?>" name="bloodType" required>
                                    <option value="">Pilih</option>
                                    <?php
                                    $bloodTypes = ['A', 'B', 'AB', 'O', 'unknown'];
                                    foreach ($bloodTypes as $type):
                                        $selected = ($old['bloodType'] ?? '') === $type ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo $type; ?>" <?php echo $selected; ?>>
                                            <?php echo $type === 'unknown' ? 'Tidak Tahu' : $type; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Alergi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?php echo in_array('allergies', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                       name="allergies" placeholder="Contoh: Debu, Udang, dll" 
                                       value="<?php echo htmlspecialchars($old['allergies'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kondisi Kesehatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?php echo in_array('healthConditions', $fieldErrors) ? 'is-invalid' : ''; ?>" 
                                       name="healthConditions" placeholder="Asma, dll (tulis 'Sehat' jika tidak ada)" 
                                       value="<?php echo htmlspecialchars($old['healthConditions'] ?? ''); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Posisi -->
                    <div class="mt-4">
                        <label class="form-label">
                            <i class="fas fa-futbol"></i> Posisi yang Diinginkan <span class="text-danger">*</span>
                        </label>
                        <div class="position-grid" id="position-container">
                            <?php
                            $positions = [
                                'GK' => 'Penjaga Gawang (GK)',
                                'CB' => 'Bek Tengah (CB)',
                                'RB' => 'Bek Kanan (RB)',
                                'LB' => 'Bek Kiri (LB)',
                                'CDM' => 'Gelandang Bertahan (CDM)',
                                'CM' => 'Gelandang Tengah (CM)',
                                'CAM' => 'Gelandang Serang (CAM)',
                                'RW' => 'Sayap Kanan (RW)',
                                'LW' => 'Sayap Kiri (LW)',
                                'CF' => 'Striker/Penyerang (CF)'
                            ];
                            
                            $selectedPositions = $old['position'] ?? [];
                            foreach ($positions as $value => $label):
                                $checked = in_array($value, $selectedPositions) ? 'checked' : '';
                            ?>
                                <div class="position-item">
                                    <div class="form-check">
                                        <input class="form-check-input position-checkbox" type="checkbox" name="position[]" 
                                               id="position_<?php echo $value; ?>" value="<?php echo $value; ?>" <?php echo $checked; ?>>
                                        <label class="form-check-label" for="position_<?php echo $value; ?>">
                                            <?php echo $label; ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="invalid-feedback d-block" id="position-error" style="display: none;">
                            Pilih minimal 1 posisi
                        </div>
                    </div>

                    <!-- Alasan Bergabung -->
                    <div class="mt-4">
                        <label class="form-label">
                            <i class="fas fa-question-circle"></i> Alasan Bergabung <span class="text-danger">*</span>
                        </label>
                        <div class="row g-3" id="reason-container">
                            <?php
                            $reasons = [
                                'Hobi & Menjaga Kesehatan' => 'Hobi & Menjaga Kesehatan',
                                'Ingin Bermain dengan Teman' => 'Ingin Bermain dengan Teman',
                                'Ingin Menjadi Pemain Profesional' => 'Ingin Menjadi Pemain Profesional'
                            ];
                            
                            $selectedReasons = $old['reason'] ?? [];
                            foreach ($reasons as $value => $label):
                                $checked = in_array($value, $selectedReasons) ? 'checked' : '';
                            ?>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input reason-checkbox" type="checkbox" name="reason[]" 
                                               id="reason_<?php echo strtolower(preg_replace('/[^a-z0-9]+/', '_', $value)); ?>" 
                                               value="<?php echo $value; ?>" <?php echo $checked; ?>>
                                        <label class="form-check-label" for="reason_<?php echo strtolower(preg_replace('/[^a-z0-9]+/', '_', $value)); ?>">
                                            <?php echo $label; ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="col-md-4">
                                <div class="form-check mb-2">
                                    <input class="form-check-input reason-checkbox" type="checkbox" name="reason[]" 
                                           id="reason_other" value="Lainnya" <?php echo in_array('Lainnya', $selectedReasons) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="reason_other">Lainnya</label>
                                </div>
                                <input type="text" class="form-control" name="reason_other_text" 
                                       placeholder="Sebutkan" value="<?php echo htmlspecialchars($old['reason_other_text'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="invalid-feedback d-block" id="reason-error" style="display: none;">
                            Pilih minimal 1 alasan
                        </div>
                    </div>

                    <!-- Pengalaman -->
                    <div class="mt-4">
                        <label class="form-label">
                            <i class="fas fa-chart-line"></i> Pengalaman Bermain
                        </label>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="experience" 
                                           id="exp_beginner" value="pemula" <?php echo (!isset($old['experience']) || $old['experience'] === 'pemula') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="exp_beginner">Pemula (Baru Belajar)</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="experience" 
                                           id="exp_school" value="sekolah" <?php echo ($old['experience'] ?? '') === 'sekolah' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="exp_school">Pernah di Sekolah/Turnamen</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="experience" 
                                           id="exp_club" value="club_lain" <?php echo ($old['experience'] ?? '') === 'club_lain' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="exp_club">Pernah di Club Lain</label>
                                </div>
                                <input type="text" class="form-control" name="exp_club_text" 
                                       placeholder="Nama club" value="<?php echo htmlspecialchars($old['exp_club_text'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            Simpan & Lanjutkan <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('stepAForm');
            const reasonOther = document.getElementById('reason_other');
            const reasonOtherText = document.querySelector('input[name="reason_other_text"]');
            const expClub = document.getElementById('exp_club');
            const expClubText = document.querySelector('input[name="exp_club_text"]');
            const phoneInput = document.querySelector('input[name="phone"]');

            // Initialize field states
            reasonOtherText.disabled = !reasonOther.checked;
            expClubText.disabled = !expClub.checked;

            // Toggle reason other text field
            reasonOther.addEventListener('change', function() {
                reasonOtherText.disabled = !this.checked;
                if (this.checked) reasonOtherText.focus();
                
                // Update required attribute
                reasonOtherText.required = this.checked;
            });

            // Toggle club text field
            document.querySelectorAll('input[name="experience"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    expClubText.disabled = this.value !== 'club_lain';
                    if (this.value !== 'club_lain') expClubText.value = '';
                    
                    // Update required attribute
                    expClubText.required = (this.value === 'club_lain');
                });
            });

            // Phone number formatting
            phoneInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // Validasi dan submit form
            form.addEventListener('submit', function(e) {
                let hasErrors = false;
                let firstErrorElement = null;
                
                // Validasi checkbox position
                const positionChecked = document.querySelectorAll('input[name="position[]"]:checked').length > 0;
                const positionError = document.getElementById('position-error');
                const positionContainer = document.getElementById('position-container');
                
                if (!positionChecked) {
                    hasErrors = true;
                    positionError.classList.add('checkbox-error');
                    positionError.style.display = 'block';
                    positionContainer.classList.add('border', 'border-danger', 'rounded', 'p-2');
                    if (!firstErrorElement) firstErrorElement = positionContainer;
                } else {
                    positionError.classList.remove('checkbox-error');
                    positionError.style.display = 'none';
                    positionContainer.classList.remove('border', 'border-danger', 'rounded', 'p-2');
                }
                
                // Validasi checkbox reason
                const reasonChecked = document.querySelectorAll('input[name="reason[]"]:checked').length > 0;
                const reasonError = document.getElementById('reason-error');
                const reasonContainer = document.getElementById('reason-container');
                
                if (!reasonChecked) {
                    hasErrors = true;
                    reasonError.classList.add('checkbox-error');
                    reasonError.style.display = 'block';
                    reasonContainer.classList.add('border', 'border-danger', 'rounded', 'p-2');
                    if (!firstErrorElement) firstErrorElement = reasonContainer;
                } else {
                    reasonError.classList.remove('checkbox-error');
                    reasonError.style.display = 'none';
                    reasonContainer.classList.remove('border', 'border-danger', 'rounded', 'p-2');
                }
                
                // Validasi reason_other_text jika "Lainnya" dipilih
                if (reasonOther.checked && !reasonOtherText.value.trim()) {
                    hasErrors = true;
                    reasonOtherText.classList.add('is-invalid');
                    if (!firstErrorElement) firstErrorElement = reasonOtherText;
                } else {
                    reasonOtherText.classList.remove('is-invalid');
                }
                
                // Validasi exp_club_text jika "club_lain" dipilih
                if (expClub.checked && !expClubText.value.trim()) {
                    hasErrors = true;
                    expClubText.classList.add('is-invalid');
                    if (!firstErrorElement) firstErrorElement = expClubText;
                } else {
                    expClubText.classList.remove('is-invalid');
                }
                
                // Check HTML5 validation
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Cari field invalid pertama
                    const invalidFields = form.querySelectorAll(':invalid');
                    if (invalidFields.length > 0 && !firstErrorElement) {
                        firstErrorElement = invalidFields[0];
                    }
                }
                
                form.classList.add('was-validated');
                
                // Scroll ke error pertama jika ada
                if (hasErrors || !form.checkValidity()) {
                    e.preventDefault();
                    
                    if (firstErrorElement) {
                        // Hitung offset untuk navbar
                        const navbarHeight = document.querySelector('.navbar-premium')?.offsetHeight || 70;
                        const elementPosition = firstErrorElement.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - navbarHeight - 20;
                        
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                        
                        // Focus ke element
                        if (firstErrorElement.tagName === 'INPUT' || 
                            firstErrorElement.tagName === 'SELECT' || 
                            firstErrorElement.tagName === 'TEXTAREA') {
                            firstErrorElement.focus();
                        }
                    }
                    return;
                }
                
                // Jika validasi berhasil, simpan scroll position di sessionStorage
                // untuk mempertahankan posisi setelah redirect
                sessionStorage.setItem('formScrollPosition', window.scrollY);
                
                // Biarkan form submit normally
            }, false);
            
            // Sembunyikan error message ketika checkbox position dipilih
            document.querySelectorAll('input[name="position[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const positionChecked = document.querySelectorAll('input[name="position[]"]:checked').length > 0;
                    const positionError = document.getElementById('position-error');
                    const positionContainer = document.getElementById('position-container');
                    if (positionChecked) {
                        positionError.classList.remove('checkbox-error');
                        positionError.style.display = 'none';
                        positionContainer.classList.remove('border', 'border-danger', 'rounded', 'p-2');
                    }
                });
            });
            
            // Sembunyikan error message ketika checkbox reason dipilih
            document.querySelectorAll('input[name="reason[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const reasonChecked = document.querySelectorAll('input[name="reason[]"]:checked').length > 0;
                    const reasonError = document.getElementById('reason-error');
                    const reasonContainer = document.getElementById('reason-container');
                    if (reasonChecked) {
                        reasonError.classList.remove('checkbox-error');
                        reasonError.style.display = 'none';
                        reasonContainer.classList.remove('border', 'border-danger', 'rounded', 'p-2');
                    }
                });
            });
            
            // Pulihkan posisi scroll setelah redirect jika ada
            const savedPosition = sessionStorage.getItem('formScrollPosition');
            if (savedPosition) {
                sessionStorage.removeItem('formScrollPosition');
                // Sedikit delay agar halaman sudah ready
                setTimeout(function() {
                    window.scrollTo(0, parseInt(savedPosition));
                }, 100);
            }
        });

        // Function to toggle password visibility
        function togglePassword(inputId, toggleElement) {
            const input = document.getElementById(inputId);
            const icon = toggleElement.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

<?php include 'includes/footer.php'; ?>
