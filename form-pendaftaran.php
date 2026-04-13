<?php
require_once 'includes/config.php';
header("Location: form-pendaftaran-a.php");
exit();
?>

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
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
        
        /* Main Container */
        .form-container {
            max-width: 1400px;
            margin: 0 auto 50px;
            padding: 0 20px;
        }
        
        /* Hero Section */
        .registration-hero {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 30px;
            padding: 40px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .hero-logo {
            font-size: 4rem;
            color: var(--secondary);
        }
        
        .hero-content {
            flex: 1;
        }
        
        .hero-content h2 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        
        .hero-meta {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .hero-meta .estimate {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--secondary);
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
            cursor: pointer;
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
            justify-content: space-between;
        }
        
        .card-header-premium h3 {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .card-header-premium i {
            color: var(--secondary);
        }
        
        .card-body-premium {
            padding: 40px;
        }
        
        /* Form Sections */
        .form-section {
            display: none;
            animation: fadeIn 0.5s ease-out;
        }
        
        .form-section.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            color: var(--secondary);
            font-size: 1.8rem;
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
        
        /* Info Card */
        .info-card {
            background: linear-gradient(135deg, #f0f9ff, #e6f0fa);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid var(--primary);
        }
        
        .info-card h5 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .info-card ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
        
        .info-card li {
            margin-bottom: 8px;
            color: #374151;
        }
        
        /* Checkbox & Radio */
        .form-check {
            padding-left: 2rem;
            margin-bottom: 10px;
        }
        
        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            margin-left: -2rem;
            border: 2px solid #d1d5db;
        }
        
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .form-check-label {
            font-size: 0.95rem;
            color: #374151;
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
        }
        
        .btn-outline-secondary:hover {
            background: #f3f4f6;
            transform: translateY(-2px);
        }
        
        /* Success Alert */
        .success-alert {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
        }
        
        .success-icon {
            font-size: 5rem;
            color: var(--success);
            margin-bottom: 20px;
        }
        
        .success-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin: 20px 0;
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
            
            .registration-hero {
                flex-direction: column;
                text-align: center;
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
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-futbol"></i> BURNEH PUTRA FC
            </a>
            <div class="ms-auto">
                <a href="admin/login.php" class="btn btn-back">
                    <i class="fas fa-lock me-2"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <div class="form-container">
        <?php if (!empty($successRegistration)): ?>
            <?php
            $regUser = $_SESSION['registration_username'] ?? '';
            $regPass = $_SESSION['registration_password'] ?? '';
            if ($regUser) { unset($_SESSION['registration_username'], $_SESSION['registration_password']); }
            ?>
            <!-- Success Page -->
            <div class="success-alert">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="fw-bold mb-3">Pendaftaran Berhasil!</h2>
                <p class="lead">Nomor pendaftaran Anda:</p>
                <div class="success-number"><?php echo htmlspecialchars($successRegistration); ?></div>
                <?php if ($regUser): ?>
                <div class="alert alert-info mt-3 text-start">
                    <strong><i class="fas fa-key me-2"></i>Akun Anda telah dibuat:</strong>
                    <p class="mb-1 mt-2">Username: <strong><?php echo htmlspecialchars($regUser); ?></strong></p>
                    <p class="mb-2">Password: <strong><?php echo htmlspecialchars($regPass); ?></strong></p>
                    <form method="POST" action="user-login.php">
                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($regUser); ?>">
                        <input type="hidden" name="password" value="<?php echo htmlspecialchars($regPass); ?>">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-sign-in-alt me-1"></i> Login Sekarang
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <p class="text-muted mb-4">Tim kami akan menghubungi Anda dalam waktu 1-3 hari kerja.</p>
                <?php endif; ?>
                <div class="d-flex justify-content-center gap-3 flex-wrap mt-3">
                    <a href="form-pendaftaran.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Daftar Lagi
                    </a>
                    <a href="user-login.php" class="btn btn-outline-primary">Login Pemain</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Hero Section -->
            <div class="registration-hero">
                <div class="hero-logo">
                    <i class="fas fa-futbol"></i>
                </div>
                <div class="hero-content">
                    <h2>Daftar Menjadi Pemain Burneh Putra</h2>
                    <p class="mb-0 opacity-90">Isi formulir singkat ini. Estimasi waktu pengisian sekitar 5-8 menit. Pastikan data yang dimasukkan benar.</p>
                </div>
                <div class="hero-meta">
                    <div class="estimate">5–8 menit</div>
                    <div class="small opacity-75">Dokumen: KTP/KK (opsional)</div>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="step-item" data-step="1">
                    <div class="step-circle active">1</div>
                    <div class="step-label active">Data Pemain</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-item" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Informasi Club</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-item" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Persetujuan</div>
                </div>
                <div class="step-connector"></div>
                <div class="step-item" data-step="4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Review</div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card-premium">
                <div class="card-header-premium">
                    <h3><i class="fas fa-user-plus"></i> Formulir Pendaftaran</h3>
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                        <i class="fas fa-info-circle"></i> Semua field wajib diisi
                    </span>
                </div>
                
                <div class="card-body-premium">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <h5><i class="fas fa-exclamation-circle"></i> Terdapat kesalahan:</h5>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="registrationForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <!-- SECTION 1: Data Pemain -->
                        <div class="form-section active" id="section1">
                            <h4 class="section-title">
                                <i class="fas fa-user"></i>
                                A. DATA DIRI CALON PEMAIN
                            </h4>
                            
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-id-card"></i> Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="fullName" value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-smile"></i> Nama Panggilan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="nickname" value="<?php echo htmlspecialchars($_POST['nickname'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-map-marker-alt"></i> Tempat Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="birthPlace" value="<?php echo htmlspecialchars($_POST['birthPlace'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-calendar"></i> Tanggal Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control" name="birthDate" value="<?php echo htmlspecialchars($_POST['birthDate'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-ruler"></i> Tinggi Badan (cm) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" name="height" min="100" max="250" value="<?php echo htmlspecialchars($_POST['height'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-weight-scale"></i> Berat Badan (kg) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" name="weight" min="20" max="200" step="0.1" value="<?php echo htmlspecialchars($_POST['weight'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-home"></i> Alamat Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" name="address" rows="3" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-school"></i> Asal Sekolah <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="school" value="<?php echo htmlspecialchars($_POST['school'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-layer-group"></i> Kelas <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="grade" placeholder="Contoh: 5 SD / 8 SMP" value="<?php echo htmlspecialchars($_POST['grade'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-phone"></i> Nomor Handphone <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" class="form-control" name="phone" pattern="[0-9]{10,13}" placeholder="081234567890" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" name="email" placeholder="nama@email.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <!-- Kesehatan -->
                            <div class="info-card mt-4">
                                <h5><i class="fas fa-heartbeat"></i> Informasi Kesehatan</h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Golongan Darah <span class="text-danger">*</span></label>
                                        <select class="form-select" name="bloodType" required>
                                            <option value="">Pilih</option>
                                            <?php 
                                            $bloodTypes = ['A', 'B', 'AB', 'O', 'unknown'];
                                            foreach ($bloodTypes as $type):
                                                $selected = ($_POST['bloodType'] ?? '') === $type ? 'selected' : '';
                                            ?>
                                                <option value="<?php echo $type; ?>" <?php echo $selected; ?>>
                                                    <?php echo $type === 'unknown' ? 'Tidak Tahu' : $type; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Alergi <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="allergies" placeholder="Contoh: Debu, Udang, dll" value="<?php echo htmlspecialchars($_POST['allergies'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Kondisi Kesehatan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="healthConditions" placeholder="Asma, dll (tulis 'Sehat' jika tidak ada)" value="<?php echo htmlspecialchars($_POST['healthConditions'] ?? ''); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Posisi -->
                            <div class="mt-4">
                                <label class="form-label">
                                    <i class="fas fa-futbol"></i> Posisi yang Diinginkan (Bisa lebih dari satu) <span class="text-danger">*</span>
                                </label>
                                <div class="position-grid">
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
                                    
                                    $selectedPositions = $_POST['position'] ?? [];
                                    foreach ($positions as $value => $label):
                                        $checked = in_array($value, $selectedPositions) ? 'checked' : '';
                                    ?>
                                        <div class="position-item">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="position[]" 
                                                       id="position_<?php echo $value; ?>" value="<?php echo $value; ?>" <?php echo $checked; ?>>
                                                <label class="form-check-label" for="position_<?php echo $value; ?>">
                                                    <?php echo $label; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Alasan Bergabung -->
                            <div class="mt-4">
                                <label class="form-label">
                                    <i class="fas fa-question-circle"></i> Alasan Bergabung <span class="text-danger">*</span>
                                </label>
                                <div class="row g-3">
                                    <?php
                                    $reasons = [
                                        'Hobi & Menjaga Kesehatan' => 'Hobi & Menjaga Kesehatan',
                                        'Ingin Bermain dengan Teman' => 'Ingin Bermain dengan Teman',
                                        'Ingin Menjadi Pemain Profesional' => 'Ingin Menjadi Pemain Profesional'
                                    ];
                                    
                                    $selectedReasons = $_POST['reason'] ?? [];
                                    foreach ($reasons as $value => $label):
                                        $checked = in_array($value, $selectedReasons) ? 'checked' : '';
                                    ?>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="reason[]" 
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
                                            <input class="form-check-input" type="checkbox" name="reason[]" 
                                                   id="reason_other" value="Lainnya" <?php echo in_array('Lainnya', $selectedReasons) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="reason_other">Lainnya</label>
                                        </div>
                                        <input type="text" class="form-control" name="reason_other_text" 
                                               placeholder="Sebutkan" value="<?php echo htmlspecialchars($_POST['reason_other_text'] ?? ''); ?>">
                                    </div>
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
                                                   id="exp_beginner" value="pemula" <?php echo (!isset($_POST['experience']) || $_POST['experience'] === 'pemula') ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="exp_beginner">Pemula (Baru Belajar)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="experience" 
                                                   id="exp_school" value="sekolah" <?php echo ($_POST['experience'] ?? '') === 'sekolah' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="exp_school">Pernah di Sekolah/Turnamen</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="experience" 
                                                   id="exp_club" value="club_lain" <?php echo ($_POST['experience'] ?? '') === 'club_lain' ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="exp_club">Pernah di Club Lain</label>
                                        </div>
                                        <input type="text" class="form-control" name="exp_club_text" 
                                               placeholder="Nama club" value="<?php echo htmlspecialchars($_POST['exp_club_text'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end">
                                <button type="button" class="btn btn-primary next-section" data-next="2">
                                    Selanjutnya <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 2: Informasi Club -->
                        <div class="form-section" id="section2">
                            <h4 class="section-title">
                                <i class="fas fa-club"></i>
                                B. INFORMASI CLUB & PERSYARATAN
                            </h4>
                            
                            <div class="info-card">
                                <h5><i class="fas fa-info-circle"></i> INFORMASI PENTING CLUB SEPAKBOLA BURNEH PUTRA</h5>
                                <ul>
                                    <li><strong>Jadwal Latihan:</strong> Hari Senin & Kamis, Pukul 16.00 s/d 18.00 WIB</li>
                                    <li><strong>Tempat Latihan:</strong> Lapangan Sepakbola Desa Burneh, Bangkalan</li>
                                    <li><strong>Iuran/Biaya Operasional:</strong> Rp 50.000 /bulan</li>
                                    <li><strong>Sarana dari Pemain:</strong> Sepatu boots, deker, kaos kaki, pakaian latihan, botol minum</li>
                                </ul>
                            </div>
                            
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-phone-alt"></i> Kontak Darurat <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="emergencyContact" 
                                           placeholder="Nama dan nomor telepon kontak darurat"
                                           value="<?php echo htmlspecialchars($_POST['emergencyContact'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-bus"></i> Transportasi ke Lokasi Latihan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="transportation" required>
                                        <option value="">Pilih transportasi</option>
                                        <?php
                                        $transports = [
                                            'jalan_kaki' => 'Jalan Kaki',
                                            'sepeda' => 'Sepeda',
                                            'motor' => 'Motor (diantar/dibonceng)',
                                            'mobil' => 'Mobil (diantar)',
                                            'lainnya' => 'Lainnya'
                                        ];
                                        foreach ($transports as $value => $label):
                                            $selected = ($_POST['transportation'] ?? '') === $value ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $value; ?>" <?php echo $selected; ?>><?php echo $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="fas fa-clock"></i> Ketersediaan Latihan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="availability" required>
                                        <option value="">Pilih ketersediaan</option>
                                        <?php
                                        $availabilities = [
                                            'penuh' => 'Bisa mengikuti semua jadwal latihan',
                                            'sebagian' => 'Bisa mengikuti sebagian jadwal latihan',
                                            'terbatas' => 'Ketersediaan terbatas'
                                        ];
                                        foreach ($availabilities as $value => $label):
                                            $selected = ($_POST['availability'] ?? '') === $value ? 'selected' : '';
                                        ?>
                                            <option value="<?php echo $value; ?>" <?php echo $selected; ?>><?php echo $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">
                                        <i class="fas fa-pencil-alt"></i> Catatan Tambahan <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" name="additionalNotes" rows="3" 
                                              placeholder="Informasi tambahan yang perlu diketahui oleh pelatih" required><?php echo htmlspecialchars($_POST['additionalNotes'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary prev-section" data-prev="1">
                                    <i class="fas fa-arrow-left"></i> Sebelumnya
                                </button>
                                <button type="button" class="btn btn-primary next-section" data-next="3">
                                    Selanjutnya <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 3: Persetujuan -->
                        <div class="form-section" id="section3">
                            <h4 class="section-title">
                                <i class="fas fa-file-signature"></i>
                                C. PERNYATAAN DAN PERSETUJUAN
                            </h4>
                            
                            <div class="card border-warning mb-4">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0"><i class="fas fa-gavel"></i> PERNYATAAN CALON PEMAIN DAN/ATAU WALI</h5>
                                </div>
                                <div class="card-body">
                                    <p>Saya yang bertanda tangan di bawah ini:</p>
                                    
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="declarantName" 
                                                   value="<?php echo htmlspecialchars($_POST['declarantName'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Peran <span class="text-danger">*</span></label>
                                            <select class="form-select" name="declarantRole" required>
                                                <option value="">Pilih peran</option>
                                                <?php
                                                $roles = [
                                                    'calon_pemain' => 'Calon Pemain',
                                                    'wali' => 'Wali/Orang Tua',
                                                    'lainnya' => 'Lainnya'
                                                ];
                                                foreach ($roles as $value => $label):
                                                    $selected = ($_POST['declarantRole'] ?? '') === $value ? 'selected' : '';
                                                ?>
                                                    <option value="<?php echo $value; ?>" <?php echo $selected; ?>><?php echo $label; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-light border">
                                        <h6 class="alert-heading">MENYATAKAN BAHWA:</h6>
                                        <ol class="mb-0">
                                            <li>Saya memberikan izin untuk mengikuti semua kegiatan Club Sepakbola Burneh Putra.</li>
                                            <li>Saya memahami dan menyetujui jadwal, iuran, serta peraturan yang berlaku di club.</li>
                                            <li>Saya akan mendukung penuh dan memastikan kehadiran serta kedisiplinan selama mengikuti kegiatan.</li>
                                            <li>Saya memahami bahwa sepakbola adalah olahraga dengan risiko cedera.</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="row mt-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="signatureDate" 
                                                   value="<?php echo htmlspecialchars($_POST['signatureDate'] ?? date('Y-m-d')); ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tempat</label>
                                            <input type="text" class="form-control" value="Burneh, Bangkalan" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary prev-section" data-prev="2">
                                    <i class="fas fa-arrow-left"></i> Sebelumnya
                                </button>
                                <button type="button" class="btn btn-primary next-section" data-next="4">
                                    Selanjutnya <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 4: Review -->
                        <div class="form-section" id="section4">
                            <h4 class="section-title">
                                <i class="fas fa-check-circle"></i>
                                D. REVIEW DAN KIRIM PENDAFTARAN
                            </h4>
                            
                            <div class="alert alert-success">
                                <h5><i class="fas fa-check-circle"></i> FORMULIR PENDAFTARAN ANDA TELAH LENGKAP</h5>
                                <p class="mb-0">Silakan periksa kembali data yang telah Anda isi. Jika sudah benar, klik tombol <strong>"Kirim Pendaftaran"</strong>.</p>
                            </div>
                            
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Ringkasan Data</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Nama Pemain:</strong> <span id="reviewFullName">-</span></p>
                                            <p><strong>Tempat/Tgl Lahir:</strong> <span id="reviewBirth">-</span></p>
                                            <p><strong>Usia:</strong> <span id="reviewAge">-</span> tahun</p>
                                            <p><strong>Alamat:</strong> <span id="reviewAddress">-</span></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Sekolah:</strong> <span id="reviewSchool">-</span></p>
                                            <p><strong>Kontak:</strong> <span id="reviewPhone">-</span></p>
                                            <p><strong>Email:</strong> <span id="reviewEmail">-</span></p>
                                            <p><strong>Kontak Darurat:</strong> <span id="reviewEmergency">-</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="confirmData" name="confirmData" required>
                                <label class="form-check-label" for="confirmData">
                                    <strong>Saya menyatakan bahwa data yang saya berikan adalah benar</strong> dan siap bertanggung jawab atas kebenarannya.
                                </label>
                            </div>
                            
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary prev-section" data-prev="3">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </button>
                                <button type="submit" name="submit_registration" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i> Kirim Pendaftaran
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="text-center text-white py-4">
        <small>&copy; <?php echo date('Y'); ?> Burneh Putra FC. All rights reserved.</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navigation between sections
        document.querySelectorAll('.next-section').forEach(button => {
            button.addEventListener('click', function() {
                const nextStep = this.dataset.next;
                showSection(nextStep);
            });
        });
        
        document.querySelectorAll('.prev-section').forEach(button => {
            button.addEventListener('click', function() {
                const prevStep = this.dataset.prev;
                showSection(prevStep);
            });
        });
        
        document.querySelectorAll('.step-item').forEach(item => {
            item.addEventListener('click', function() {
                const step = this.dataset.step;
                showSection(step);
            });
        });
        
        function showSection(step) {
            // Hide all sections
            document.querySelectorAll('.form-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(`section${step}`).classList.add('active');
            
            // Update progress steps
            document.querySelectorAll('.step-item .step-circle').forEach((circle, index) => {
                const stepNum = index + 1;
                circle.classList.remove('active', 'completed');
                
                if (stepNum < parseInt(step)) {
                    circle.classList.add('completed');
                    circle.innerHTML = '<i class="fas fa-check"></i>';
                } else if (stepNum == parseInt(step)) {
                    circle.classList.add('active');
                    circle.innerHTML = stepNum;
                } else {
                    circle.innerHTML = stepNum;
                }
            });
            
            // Update step labels
            document.querySelectorAll('.step-item .step-label').forEach((label, index) => {
                const stepNum = index + 1;
                label.classList.remove('active');
                if (stepNum == parseInt(step)) {
                    label.classList.add('active');
                }
            });
            
            // Update connectors
            document.querySelectorAll('.step-connector').forEach((connector, index) => {
                const stepNum = index + 1;
                connector.classList.remove('active');
                if (stepNum < parseInt(step)) {
                    connector.classList.add('active');
                }
            });
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Update review section if showing section 4
            if (step == 4) {
                updateReview();
            }
        }
        
        // Update review summary
        function updateReview() {
            const fields = {
                fullName: document.querySelector('input[name="fullName"]').value,
                birthPlace: document.querySelector('input[name="birthPlace"]').value,
                birthDate: document.querySelector('input[name="birthDate"]').value,
                address: document.querySelector('textarea[name="address"]').value,
                school: document.querySelector('input[name="school"]').value,
                phone: document.querySelector('input[name="phone"]').value,
                email: document.querySelector('input[name="email"]').value,
                emergencyContact: document.querySelector('input[name="emergencyContact"]').value
            };
            
            document.getElementById('reviewFullName').textContent = fields.fullName || '-';
            document.getElementById('reviewBirth').textContent = fields.birthPlace && fields.birthDate ? 
                fields.birthPlace + ', ' + fields.birthDate : '-';
            document.getElementById('reviewAge').textContent = fields.birthDate ? 
                Math.floor((new Date() - new Date(fields.birthDate)) / (365.25 * 24 * 60 * 60 * 1000)) : '-';
            document.getElementById('reviewAddress').textContent = fields.address || '-';
            document.getElementById('reviewSchool').textContent = fields.school || '-';
            document.getElementById('reviewPhone').textContent = fields.phone || '-';
            document.getElementById('reviewEmail').textContent = fields.email || '-';
            document.getElementById('reviewEmergency').textContent = fields.emergencyContact || '-';
        }
        
        // Enable/disable fields based on selections
        document.getElementById('reason_other').addEventListener('change', function() {
            const otherText = document.querySelector('input[name="reason_other_text"]');
            otherText.disabled = !this.checked;
        });
        
        document.querySelectorAll('input[name="experience"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const clubText = document.querySelector('input[name="exp_club_text"]');
                clubText.disabled = this.value !== 'club_lain';
            });
        });
        
        // Form validation before submit
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            let isValid = true;
            let errors = [];
            
            // Check required fields in current section
            const currentSection = document.querySelector('.form-section.active');
            const requiredFields = currentSection.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Check positions
            const positions = document.querySelectorAll('input[name="position[]"]:checked');
            if (positions.length === 0 && currentSection.id === 'section1') {
                isValid = false;
                errors.push('Pilih minimal 1 posisi');
            }
            
            // Check reasons
            const reasons = document.querySelectorAll('input[name="reason[]"]:checked');
            if (reasons.length === 0 && currentSection.id === 'section1') {
                isValid = false;
                errors.push('Pilih minimal 1 alasan bergabung');
            }
            
            // Check phone format
            const phone = document.querySelector('input[name="phone"]');
            if (phone && !/^[0-9]{10,13}$/.test(phone.value)) {
                isValid = false;
                errors.push('Nomor telepon harus 10-13 digit angka');
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Mohon lengkapi data dengan benar:\n- ' + errors.join('\n- '));
            }
        });
        
        // Auto-format phone number
        document.querySelector('input[name="phone"]')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>

<?php include 'includes/footer.php'; ?>