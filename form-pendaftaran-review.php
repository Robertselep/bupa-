<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Start output buffering for safe redirects
ob_start();

// require final parent step D complete (flow guarantees earlier steps)
if (!is_registration_step_complete('d')) {
    $_SESSION['message'] = 'Silakan lengkapi data orang tua terlebih dahulu.';
    $_SESSION['message_type'] = 'warning';
    header('Location: form-pendaftaran-d.php');
    exit();
}

// Get all registration data
$registrationData = get_registration_data();
$stepA = $registrationData['step_a'] ?? [];
$stepB = $registrationData['step_b'] ?? []; // contains logistics/emergency info
$stepC = $registrationData['step_c'] ?? [];
$stepD = $registrationData['step_d'] ?? []; // parent information

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_submit'])) {
    // CSRF validation
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['message'] = 'Token keamanan tidak valid. Silakan coba lagi.';
        $_SESSION['message_type'] = 'danger';
    } else {
    // Final submission - save to database
    try {
        // Generate registration number
        $registrationNumber = generateRegistrationNumber($conn);
        
        // Prepare data for insertion
        $fullName = $stepA['fullName'] ?? '';
        $nickname = $stepA['nickname'] ?? '';
        $birthPlace = $stepA['birthPlace'] ?? '';
        $birthDate = $stepA['birthDate'] ?? '';
        $height = $stepA['height'] ?? 0;
        $weight = $stepA['weight'] ?? 0;
        $address = $stepA['address'] ?? '';
        $school = $stepA['school'] ?? '';
        $grade = $stepA['grade'] ?? '';
        $phone = $stepA['phone'] ?? '';
        $email = $stepA['email'] ?? '';
        $bloodType = $stepA['bloodType'] ?? '';
        $allergies = $stepA['allergies'] ?? '';
        $healthConditions = $stepA['healthConditions'] ?? '';
        
        // Positions and reasons as JSON
        $positions = jsonEncodeArray($stepA['position'] ?? []);
        $reasons = jsonEncodeArray($stepA['reason'] ?? []);
        $experience = $stepA['experience'] ?? '';
        $expClubText = $stepA['exp_club_text'] ?? '';
        
        // Step D data (parent data)
        $fatherName = $stepD['fatherName'] ?? '';
        $motherName = $stepD['motherName'] ?? '';
        $parentPhone = $stepD['parentPhone'] ?? '';
        $parentOccupation = $stepD['parentOccupation'] ?? '';
        // Step B still holds logistics/emergency info
        $emergencyContact = ($stepD['fatherName'] ?? 'Ortu') . ' (' . ($stepD['parentPhone'] ?? '0') . ')'; 
        $transportation = $stepB['transportation'] ?? '';
        $availability = $stepB['availability'] ?? '';
        $additionalNotes = $stepB['additionalNotes'] ?? '';
        
        // Step C data
        $declarantName = $stepC['declarantName'] ?? '';
        $declarantRole = $stepC['declarantRole'] ?? '';
        $signatureDate = $stepC['signatureDate'] ?? date('Y-m-d');
        
        // Calculate age
        $age = 0;
        if (!empty($birthDate)) {
            $birthDateObj = new DateTime($birthDate);
            $today = new DateTime('today');
            $age = $birthDateObj->diff($today)->y;
        }
        
        // Insert into database
        $status = 'pending';
        $stmt = $conn->prepare("INSERT INTO registrations (
            registration_number, full_name, nickname, birth_place, birth_date, age,
            height, weight, address, school, grade, phone, email,
            positions, reasons, experience, previous_club,
            blood_type, allergies, health_conditions,
            emergency_contact, transportation, availability, additional_notes,
            declarant_name, declarant_role, signature_date,
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssssissssssssssssssssssssss", 
            $registrationNumber, $fullName, $nickname, $birthPlace, $birthDate, $age,
            $height, $weight, $address, $school, $grade, $phone, $email,
            $positions, $reasons, $experience, $expClubText,
            $bloodType, $allergies, $healthConditions,
            $emergencyContact, $transportation, $availability, $additionalNotes,
            $declarantName, $declarantRole, $signatureDate,
            $status
        );
        
        if ($stmt->execute()) {
            $registrationId = $conn->insert_id;
            
            // Create user account and auto-login
            $username = '';
            $userPassword = $stepA['password'] ?? (substr($phone, 0, 6) . substr($phone, -4));
            $tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
            if ($tableCheck && $tableCheck->num_rows > 0) {
                $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $fullName)) . rand(100, 999);
                $checkUser = $conn->prepare("SELECT id_user FROM users WHERE username = ?");
                $checkUser->bind_param("s", $username);
                $checkUser->execute();
                if ($checkUser->get_result()->num_rows > 0) {
                    $username .= rand(1000, 9999);
                }
                $hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);
                $userStmt = $conn->prepare("INSERT INTO users (id_registration, username, password, email, phone, full_name, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
                if ($userStmt) {
                    $userStmt->bind_param("isssss", $registrationId, $username, $hashedPassword, $email, $phone, $fullName);
                    if ($userStmt->execute()) {
                        $userId = $conn->insert_id;
                        $columnCheck = $conn->query("SHOW COLUMNS FROM registrations LIKE 'id_user'");
                        if ($columnCheck && $columnCheck->num_rows > 0) {
                            $upd = $conn->prepare("UPDATE registrations SET id_user = ? WHERE id_regis = ?");
                            $upd->bind_param("ii", $userId, $registrationId);
                            $upd->execute();
                        }
                        // Auto-login: set session user (Isolated from admin session)
                        clearUserSession();
                        $_SESSION['user_id'] = $userId;
                        $_SESSION['user_username'] = $username;
                        $_SESSION['user_name'] = $fullName;
                        $_SESSION['user_logged_in'] = true;

                        // Simpan kredensial untuk ditampilkan (opsional, karena sudah auto-login)
                        $_SESSION['registration_username'] = $username;
                        $_SESSION['registration_password'] = $userPassword; // Menggunakan password asli (plain)

                        $_SESSION['message'] = "Pendaftaran berhasil! Nomor pendaftaran: <strong>{$registrationNumber}</strong>.<br>Username Anda: <strong>{$username}</strong>.<br>Gunakan kata sandi yang telah Anda buat untuk login kembali.";
                        $_SESSION['message_type'] = 'success';
                        
                        // Clear registration session data
                        clear_registration_data();
                        
                        header("Location: user-profil.php");
                        exit();
                    }
                }
            }
            
            // Clear registration session data
            clear_registration_data();
            
            // Redirect to success page or show success message
            $_SESSION['message'] = 'Pendaftaran berhasil! Nomor registrasi: ' . $registrationNumber;
            $_SESSION['message_type'] = 'success';
            $_SESSION['successRegistration'] = $registrationNumber;
            
            header('Location: form-pendaftaran.php?success=' . $registrationNumber);
            exit();
        } else {
            $_SESSION['message'] = 'Terjadi kesalahan saat menyimpan data: ' . $stmt->error;
            $_SESSION['message_type'] = 'danger';
        }
    } catch (Exception $e) {
        $_SESSION['message'] = 'Terjadi kesalahan: ' . $e->getMessage();
        $_SESSION['message_type'] = 'danger';
    } // Close else block for CSRF validation
    }
}

// Now include header after processing or for initial view
$pageTitle = "Review Pendaftaran - Burneh Putra FC";
include 'includes/header-user.php';
?>

    <style>
        :root {
            --primary: #1a2980;
            --primary-dark: #0f1a4d;
            --primary-light: #26d0ce;
            --secondary: #ff6b35;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
        }
        
        .navbar-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: white !important;
        }
        
        .navbar-brand i { color: var(--secondary); margin-right: 10px; }
        
        .form-container { max-width: 1400px; margin: 30px auto; padding: 0 20px; }
        
        .card-premium {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 25px 30px;
        }
        
        .card-header-premium h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .card-header-premium i { color: var(--secondary); font-size: 2rem; }
        
        .card-body-premium { padding: 40px; }
        
        .progress-steps {
            display: flex;
            justify-content: center;
            align-items: center;
             gap: 15px;
        }
        
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            flex: 1;
        }
        
        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        
        .step-circle.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .step-circle.completed {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
        }
        
        .step-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #6b7280;
        }
        
        .step-label.active { color: var(--primary); font-weight: 700; }
        
        .step-connector {
            flex: 1;
            height: 3px;
            background: #e5e7eb;
            margin: 0 10px;
            position: relative;
            top: -20px;
        }
        
        .step-connector.active { background: linear-gradient(90deg, var(--primary), var(--success)); }
        
        .section-card {
            background: #f9fafb;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid #e5e7eb;
        }
        
        .section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .review-label {
            font-weight: 600;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .review-value {
            font-weight: 500;
            color: #1f2937;
        }
        
        .btn {
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(26, 41, 128, 0.3);
        }
        
        .btn-outline-secondary {
            border: 2px solid #d1d5db;
            color: #4b5563;
            background: white;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: none;
            border-left: 5px solid #059669;
            border-radius: 12px;
            padding: 20px;
        }
        
        @media (max-width: 768px) {
            .card-body-premium { padding: 25px; }
            .progress-steps { flex-wrap: wrap; gap: 10px; }
            .step-connector { display: none; }
            .btn { width: 100%; margin-bottom: 10px; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card-premium { animation: fadeIn 0.5s ease-out; }
    </style>

    <div class="form-container">
        <!-- Progress Steps -->
        <!-- Progress Steps -->
        <?php $currentStep = 5; ?>
        <?php include 'includes/progress-bar.php'; ?>

        <!-- Success Message -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <!-- Main Form Card -->
        <div class="card-premium">
            <div class="card-header-premium">
                <h5>
                    <i class="fas fa-clipboard-check"></i>
                    Review Data Pendaftaran
                </h5>
            </div>
            
            <div class="card-body-premium">
                <div class="alert alert-success">
                    <h5><i class="fas fa-check-circle"></i> Data Pendaftaran Anda</h5>
                    <p class="mb-0">Silakan periksa kembali data di bawah ini. Jika sudah benar, klik tombol "Kirim Pendaftaran" di bagian bawah.</p>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
                    <!-- Data Pemain -->
                    <div class="section-card">
                        <h6 class="section-title">
                            <i class="fas fa-user"></i> Data Diri Pemain
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="review-label">Nama Lengkap</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepA['fullName'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Nama Panggilan</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepA['nickname'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Tempat/Tgl Lahir</p>
                                <p class="review-value"><?php echo htmlspecialchars(($stepA['birthPlace'] ?? '-') . ', ' . ($stepA['birthDate'] ?? '-')); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Alamat</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepA['address'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Sekolah/Kelas</p>
                                <p class="review-value"><?php echo htmlspecialchars(($stepA['school'] ?? '-') . ' / ' . ($stepA['grade'] ?? '-')); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Kontak</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepA['phone'] ?? '-'); ?> / <?php echo htmlspecialchars($stepA['email'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Tinggi/Berat Badan</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepA['height'] ?? '-'); ?> cm / <?php echo htmlspecialchars($stepA['weight'] ?? '-'); ?> kg</p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Golongan Darah</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepA['bloodType'] ?? '-'); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Data Orang Tua -->
                    <div class="section-card">
                        <h6 class="section-title">
                            <i class="fas fa-users"></i> Data Orang Tua / Wali
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="review-label">Nama Ayah</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepD['fatherName'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Pekerjaan Ayah/Orang Tua</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepD['parentOccupation'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Nama Ibu</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepD['motherName'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Nomor HP Orang Tua</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepD['parentPhone'] ?? '-'); ?></p>
                            </div>

                        </div>
                    </div>
                    
                    <!-- Informasi Club -->
                    <div class="section-card">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle"></i> Informasi Tambahan
                        </h6>
                         <div class="row">
                            <div class="col-md-6">
                                <p class="review-label">Transportasi</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepB['transportation'] ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="review-label">Ketersediaan</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepB['availability'] ?? '-'); ?></p>
                            </div>
                            <div class="col-12">
                                <p class="review-label">Catatan Tambahan</p>
                                <p class="review-value"><?php echo htmlspecialchars($stepB['additionalNotes'] ?? '-'); ?></p>
                            </div>
                        </div>
                    </div>
                    

                    
                    <!-- Confirmation -->
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="confirmData" name="confirmData" required>
                        <label class="form-check-label" for="confirmData">
                            Saya menyatakan bahwa data yang saya berikan adalah benar dan siap bertanggung jawab atas kebenarannya.
                        </label>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="form-pendaftaran-c.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" name="confirm_submit" class="btn btn-primary px-5">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
         </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'includes/footer.php'; ?>
