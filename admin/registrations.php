<?php
require_once '../includes/config.php';
requireAdmin();

$pageTitle = "Manajemen Pendaftaran";

// Handle actions
if (isset($_GET['action'])) {
    $action = sanitize($_GET['action']);
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($action === 'view' && $id > 0) {
        // Check if id_admin column exists
        $adminColCheck = $conn->query("SHOW COLUMNS FROM registrations LIKE 'id_admin'");
        $hasAdminCol = $adminColCheck && $adminColCheck->num_rows > 0;
        
        // Check if coaches table exists
        $coachTableCheck = $conn->query("SHOW TABLES LIKE 'coaches'");
        $hasCoachTable = $coachTableCheck && $coachTableCheck->num_rows > 0;
        
        // Build robust query
        $viewSQL = "SELECT r.*, r.id_regis as id ";
        $joins = "";
        
        if ($hasAdminCol) {
            $viewSQL .= ", a.full_name as processed_by_name ";
            $joins .= "LEFT JOIN admin a ON r.id_admin = a.id_admin ";
        } else {
            $viewSQL .= ", NULL as processed_by_name ";
        }
        
        if ($hasCoachTable) {
            $viewSQL .= ", c.id_coach, c.name as coach_name_from_table ";
            $joins .= "LEFT JOIN coaches c ON r.id_coach = c.id_coach ";
        } else {
            $viewSQL .= ", NULL as id_coach, NULL as coach_name_from_table ";
        }
        
        $viewSQL .= "FROM registrations r $joins WHERE r.id_regis = ?";
        
        $stmt = $conn->prepare($viewSQL);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $registration = $result->fetch_assoc();
        
        if (!$registration) {
            $_SESSION['message'] = 'Data pendaftaran tidak ditemukan!';
            $_SESSION['message_type'] = 'danger';
            header('Location: registrations.php');
            exit();
        }

        $stmtUser = $conn->prepare("SELECT id_user, username, status FROM users WHERE id_registration = ?");
        $stmtUser->bind_param("i", $id);
        $stmtUser->execute();
        $linkedUserData = $stmtUser->get_result()->fetch_assoc();

        // Fetch Payment History
        $payments = [];
        if ($linkedUserData) {
            $stmtPay = $conn->prepare("SELECT * FROM monthly_payments WHERE id_user = ? ORDER BY year DESC, month DESC");
            $stmtPay->bind_param("i", $linkedUserData['id_user']);
            $stmtPay->execute();
            $payments = $stmtPay->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        // Fetch Registration Payment
        $regPayment = null;
        $stmtRegPay = $conn->prepare("SELECT * FROM registration_payments WHERE id_regis = ? AND status = 'completed'");
        $stmtRegPay->bind_param("i", $id);
        $stmtRegPay->execute();
        $regPayment = $stmtRegPay->get_result()->fetch_assoc();
    }
    
    if ($action === 'delete' && $id > 0) {
        // Delete registration (with confirmation)
        if (isset($_POST['confirm_delete'])) {
            $stmt = $conn->prepare("DELETE FROM registrations WHERE id_regis = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                logActivity($conn, $_SESSION['admin_id'], 'DELETE_REGISTRATION', "Deleted registration ID: $id");
                $_SESSION['message'] = 'Pendaftaran berhasil dihapus!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Gagal menghapus pendaftaran!';
                $_SESSION['message_type'] = 'danger';
            }
            header('Location: registrations.php');
            exit();
        }
    }
    
    if ($action === 'update_status' && $id > 0 && isset($_POST['status'])) {
        // Update registration status
        $status = sanitize($_POST['status']);
        $ageGroup = sanitize($_POST['age_group'] ?? '');
        $coachId = isset($_POST['id_coach']) ? intval($_POST['id_coach']) : null;
        $adminNotes = sanitize($_POST['admin_notes'] ?? '');
        
        // Check if coaches table exists
        $tableCheck = $conn->query("SHOW TABLES LIKE 'coaches'");
        $coachName = '';
        
        if ($tableCheck && $tableCheck->num_rows > 0 && $coachId) {
            // Get coach name if coach_id is provided
            $coachStmt = $conn->prepare("SELECT name FROM coaches WHERE id_coach = ?");
            $coachStmt->bind_param("i", $coachId);
            $coachStmt->execute();
            $coachResult = $coachStmt->get_result();
            if ($coachRow = $coachResult->fetch_assoc()) {
                $coachName = $coachRow['name'];
            }
            
            // Check if id_coach column exists in registrations table
            $columnCheck = $conn->query("SHOW COLUMNS FROM registrations LIKE 'id_coach'");
            if ($columnCheck && $columnCheck->num_rows > 0) {
                $stmt = $conn->prepare("UPDATE registrations
                                       SET status = ?, age_group = ?, coach_name = ?, id_coach = ?,
                                           admin_notes = ?, id_admin = ?, processed_at = NOW()
                                       WHERE id_regis = ?");
                $stmt->bind_param("sssissi", $status, $ageGroup, $coachName, $coachId, $adminNotes,
                                 $_SESSION['admin_id'], $id);
            } else {
                $stmt = $conn->prepare("UPDATE registrations
                                       SET status = ?, age_group = ?, coach_name = ?,
                                           admin_notes = ?, id_admin = ?, processed_at = NOW()
                                       WHERE id_regis = ?");
                $stmt->bind_param("ssssii", $status, $ageGroup, $coachName, $adminNotes,
                                 $_SESSION['admin_id'], $id);
            }
        } else {
            // Coaches table doesn't exist, use old method
            $coachName = sanitize($_POST['coach_name'] ?? '');
            $stmt = $conn->prepare("UPDATE registrations
                                   SET status = ?, age_group = ?, coach_name = ?,
                                       admin_notes = ?, id_admin = ?, processed_at = NOW()
                                   WHERE id_regis = ?");
            $stmt->bind_param("ssssii", $status, $ageGroup, $coachName, $adminNotes,
                             $_SESSION['admin_id'], $id);
        }
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['admin_id'], 'UPDATE_STATUS', 
                       "Updated registration ID: $id to status: $status");
            $_SESSION['message'] = 'Status pendaftaran berhasil diperbarui!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal memperbarui status!';
            $_SESSION['message_type'] = 'danger';
        }
        header('Location: registrations.php');
        exit();
    }

    if ($action === 'change_player_password' && $id > 0 && isset($_POST['new_password'])) {
        // CSRF validation
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['message'] = 'Invalid CSRF token!';
            $_SESSION['message_type'] = 'danger';
            header("Location: registrations.php?action=view&id=$id");
            exit();
        }

        $newPassword = $_POST['new_password'];
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id_registration = ?");
        $stmt->bind_param("si", $hashedPassword, $id);
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['admin_id'], 'CHANGE_PLAYER_PASSWORD', "Changed password for player linked to registration ID: $id");
            $_SESSION['message'] = 'Password pemain berhasil diubah!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal mengubah password!';
            $_SESSION['message_type'] = 'danger';
        }
        header("Location: registrations.php?action=view&id=$id");
        exit();
    }
}

// Get filter parameters
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$searchQuery = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Build query for registrations
$whereClauses = [];
$params = [];
$types = '';

if (!empty($statusFilter)) {
    $whereClauses[] = "r.status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

if (!empty($searchQuery)) {
    $whereClauses[] = "(r.full_name LIKE ? OR r.registration_number LIKE ? OR r.school LIKE ?)";
    $params[] = "%{$searchQuery}%";
    $params[] = "%{$searchQuery}%";
    $params[] = "%{$searchQuery}%";
    $types .= 'sss';
}

$whereSQL = empty($whereClauses) ? '' : 'WHERE ' . implode(' AND ', $whereClauses);

// Get total count for pagination
$countSQL = "SELECT COUNT(*) as total FROM registrations r $whereSQL";
$countStmt = $conn->prepare($countSQL);

if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}

$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Check if id_admin column exists for list view
$adminColCheck = $conn->query("SHOW COLUMNS FROM registrations LIKE 'id_admin'");
$hasAdminColList = $adminColCheck && $adminColCheck->num_rows > 0;

// Get registrations with pagination
$registrationsSQL = "SELECT r.*, r.id_regis as id ";
$joinsList = "";

if ($hasAdminColList) {
    $registrationsSQL .= ", a.full_name as processed_by_name ";
    $joinsList .= "LEFT JOIN admin a ON r.id_admin = a.id_admin ";
} else {
    $registrationsSQL .= ", NULL as processed_by_name ";
}

$registrationsSQL .= "FROM registrations r $joinsList $whereSQL ORDER BY r.created_at DESC LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($registrationsSQL);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$registrations = $result->fetch_all(MYSQLI_ASSOC);

// Aggregate counts for dashboard
$counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
$countStmt2 = $conn->prepare("SELECT status, COUNT(*) as c FROM registrations GROUP BY status");
if ($countStmt2) {
    $countStmt2->execute();
    $countRes = $countStmt2->get_result();
    while ($r = $countRes->fetch_assoc()) {
        $counts[$r['status']] = intval($r['c']);
    }
}

// Get all coaches for dropdown (check if table exists first)
$coaches = [];
$tableCheck = $conn->query("SHOW TABLES LIKE 'coaches'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $coachesStmt = $conn->prepare("SELECT id_coach, name, specialization, age_groups FROM coaches WHERE is_active = 1 ORDER BY name");
    if ($coachesStmt) {
        $coachesStmt->execute();
        $coachesResult = $coachesStmt->get_result();
        while ($row = $coachesResult->fetch_assoc()) {
            $coaches[] = $row;
        }
    }
}

include '../includes/header.php';
?>

<?php if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($registration)): ?>
    <!-- View Registration Details -->
    <div class="card">
        <div class="card-body pb-0">
            <div class="row g-3 mb-3">
                <div class="col-sm-4">
                    <div class="card p-2 shadow-sm border-0">
                        <div class="d-flex align-items-center">
                            <div class="me-3 display-6 text-primary"><i class="fas fa-hourglass-half"></i></div>
                            <div>
                                <div class="text-muted small">Menunggu</div>
                                <div class="h4 mb-0"><?php echo $counts['pending']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card p-2 shadow-sm border-0">
                        <div class="d-flex align-items-center">
                            <div class="me-3 display-6 text-success"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <div class="text-muted small">Disetujui</div>
                                <div class="h4 mb-0"><?php echo $counts['approved']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card p-2 shadow-sm border-0">
                        <div class="d-flex align-items-center">
                            <div class="me-3 display-6 text-danger"><i class="fas fa-ban"></i></div>
                            <div>
                                <div class="text-muted small">Ditolak</div>
                                <div class="h4 mb-0"><?php echo $counts['rejected']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-user-circle"></i> Detail Pendaftaran
            </h5>
            <div>
                <a href="registrations.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="export.php?id=<?php echo $registration['id']; ?>" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-excel"></i> Excel
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Data Pemain</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">No. Pendaftaran</th>
                            <td><?php echo $registration['registration_number']; ?></td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td><?php echo $registration['full_name']; ?></td>
                        </tr>
                        <tr>
                            <th>Nama Panggilan</th>
                            <td><?php echo $registration['nickname'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Tempat/Tgl Lahir</th>
                            <td><?php echo $registration['birth_place'] . ', ' . formatDateID($registration['birth_date']); ?></td>
                        </tr>
                        <tr>
                            <th>Usia</th>
                            <td><?php
                                $age = isset($registration['age']) ? $registration['age'] : null;
                                if ($age === null && !empty($registration['birth_date'])) {
                                    $age = date_diff(date_create($registration['birth_date']), date_create('today'))->y;
                                }
                                echo $age !== null ? $age . ' tahun' : '-';
                            ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?php echo nl2br($registration['address'] ?? ''); ?></td>
                        </tr>
                        <tr>
                            <th>Sekolah</th>
                            <td><?php echo $registration['school']; ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td><?php echo $registration['grade']; ?></td>
                        </tr>
                        <tr>
                            <th>Kontak</th>
                            <td><?php echo $registration['phone']; ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo $registration['email'] ?: '-'; ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>Informasi Tambahan</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Golongan Darah</th>
                            <td><?php echo $registration['blood_type'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Alergi</th>
                            <td><?php echo $registration['allergies'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Kondisi Kesehatan</th>
                            <td><?php echo nl2br($registration['health_conditions'] ?? '') ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Posisi</th>
                            <td>
                                <?php 
                                $positions = jsonDecodeArray($registration['positions']);
                                echo !empty($positions) ? implode(', ', $positions) : '-';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Alasan Bergabung</th>
                            <td>
                                <?php 
                                $reasons = jsonDecodeArray($registration['reasons']);
                                echo !empty($reasons) ? implode(', ', $reasons) : '-';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Pengalaman</th>
                            <td>
                                <?php
                                if (!empty($registration['experience']) && $registration['experience'] === 'club_lain' && !empty($registration['previous_club'])) {
                                    echo $registration['previous_club'];
                                } elseif (!empty($registration['experience'])) {
                                    echo ucfirst($registration['experience']);
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Transportasi</th>
                            <td><?php echo $registration['transportation'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Ketersediaan</th>
                            <td><?php echo $registration['availability'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Catatan Tambahan</th>
                            <td><?php echo nl2br($registration['additional_notes'] ?? '') ?: '-'; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            

                <div class="col-md-6">
                    <h6>Admin Information</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Status</th>
                            <td><?php echo getStatusBadge($registration['status']); ?></td>
                        </tr>
                        <tr>
                            <th>Grup Usia</th>
                            <td><?php echo $registration['age_group'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Pelatih</th>
                            <td>
                                <?php 
                                $coachDisplay = $registration['coach_name_from_table'] ?: $registration['coach_name'];
                                echo $coachDisplay ?: '-'; 
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Diproses Oleh</th>
                            <td><?php echo $registration['processed_by_name'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal Diproses</th>
                            <td><?php echo $registration['processed_at'] ? formatDateID($registration['processed_at']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th>Catatan Admin</th>
                            <td><?php echo nl2br($registration['admin_notes'] ?? '') ?: '-'; ?></td>
                        </tr>
                    </table>
                </div>

                <!-- Status Pembayaran (NEW) -->
                <div class="col-md-12 mt-4">
                    <div class="card border-info shadow-sm">
                        <div class="card-header bg-info text-white py-2">
                            <h6 class="mb-0"><i class="fas fa-money-bill-wave"></i> Status Pembayaran & Iuran</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 border-end">
                                    <p class="text-muted small mb-1">Biaya Pendaftaran</p>
                                    <?php if ($regPayment): ?>
                                        <div class="text-success fw-bold"><i class="fas fa-check-circle"></i> LUNAS</div>
                                        <div class="small">Rp <?php echo number_format($regPayment['amount'], 0, ',', '.'); ?> (<?php echo date('d/m/Y', strtotime($regPayment['payment_date'])); ?>)</div>
                                    <?php else: ?>
                                        <div class="text-danger fw-bold"><i class="fas fa-times-circle"></i> BELUM BAYAR</div>
                                        <p class="small text-muted">Biaya pendaftaran awal belum tercatat lunas.</p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-8">
                                    <p class="text-muted small mb-1">Riwayat Iuran Bulanan</p>
                                    <?php if (empty($payments)): ?>
                                        <p class="text-muted italic small">Belum ada riwayat iuran bulanan.</p>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0" style="font-size: 0.85rem;">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th>Bulan/Tahun</th>
                                                        <th>Jumlah</th>
                                                        <th>Tanggal Bayar</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($payments as $p): ?>
                                                        <?php 
                                                        $mNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                                                        $mName = $mNames[$p['month']-1];
                                                        ?>
                                                        <tr>
                                                            <td><?php echo "$mName {$p['year']}"; ?></td>
                                                            <td>Rp <?php echo number_format($p['amount'], 0, ',', '.'); ?></td>
                                                            <td><?php echo date('d/m/Y', strtotime($p['payment_date'])); ?></td>
                                                            <td><span class="badge bg-success">Lunas</span></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mt-3">
                                        <a href="iuran.php" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-plus-circle"></i> Input Iuran Baru
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (isset($linkedUserData) && $linkedUserData): ?>
            <!-- Change Player Password -->
            <div class="card mt-4 border-warning shadow-sm">
                <div class="card-header bg-warning text-dark py-2">
                    <h6 class="card-title mb-0"><i class="fas fa-key"></i> Ubah Password Akun Pemain</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Akun terhubung: <strong><?php echo htmlspecialchars($linkedUserData['username']); ?></strong></p>
                    <form method="POST" action="registrations.php?action=change_player_password&id=<?php echo $registration['id']; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="row align-items-end g-3">
                            <div class="col-md-6">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru" required minlength="6">
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="fas fa-sync-alt"></i> Update Password Pemain
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Admin Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">Aksi Admin</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="registrations.php?action=update_status&id=<?php echo $registration['id']; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending" <?php echo $registration['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                                    <option value="approved" <?php echo $registration['status'] == 'approved' ? 'selected' : ''; ?>>Disetujui</option>
                                    <option value="rejected" <?php echo $registration['status'] == 'rejected' ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Grup Usia</label>
                                <select name="age_group" class="form-select">
                                    <option value="">Pilih Grup</option>
                                    <option value="U-10" <?php echo $registration['age_group'] == 'U-10' ? 'selected' : ''; ?>>U-10</option>
                                    <option value="U-12" <?php echo $registration['age_group'] == 'U-12' ? 'selected' : ''; ?>>U-12</option>
                                    <option value="U-15" <?php echo $registration['age_group'] == 'U-15' ? 'selected' : ''; ?>>U-15</option>
                                    <option value="U-17" <?php echo $registration['age_group'] == 'U-17' ? 'selected' : ''; ?>>U-17</option>
                                    <option value="Senior" <?php echo $registration['age_group'] == 'Senior' ? 'selected' : ''; ?>>Senior</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pelatih</label>
                                <select name="id_coach" class="form-select">
                                    <option value="">Pilih Pelatih</option>
                                    <?php foreach ($coaches as $coach): ?>
                                        <option value="<?php echo $coach['id_coach']; ?>" 
                                                <?php echo ($registration['id_coach'] == $coach['id_coach']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($coach['name']); ?>
                                            <?php if ($coach['specialization']): ?>
                                                - <?php echo htmlspecialchars($coach['specialization']); ?>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Atau biarkan kosong jika belum ditentukan</small>
                            </div>
                            <div class="col-md-12 mt-2">
                                <label class="form-label">Catatan Admin</label>
                                <textarea name="admin_notes" class="form-control" rows="3" placeholder="Catatan internal untuk admin"><?php echo $registration['admin_notes'] ?? ''; ?></textarea>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary d-inline-flex">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <button type="button" class="btn btn-danger ms-2" onclick="if(confirm('Yakin ingin menghapus pendaftaran ini?')) { document.getElementById('deleteForm').submit(); }">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Separate Delete Form to avoid nested forms -->
                    <form id="deleteForm" method="POST" action="registrations.php?action=delete&id=<?php echo $registration['id']; ?>" style="display:none">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <input type="hidden" name="confirm_delete" value="1">
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-start mt-3">
        <a href="registrations.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

<?php else: ?>
    <!-- Registration List -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-users"></i> Daftar Pendaftaran
            </h5>
            <div>
                <a href="../form-pendaftaran.php" class="btn btn-outline-primary btn-sm" target="_blank">
                    <i class="fas fa-plus"></i> Form Pendaftaran
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Search and Filter -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" id="searchInput" name="search" class="form-control" 
                               placeholder="Cari nama, no. pendaftaran, sekolah..." 
                               value="<?php echo $searchQuery; ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                        <button type="button" id="clearSearch" class="btn btn-outline-secondary" title="Bersihkan pencarian">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" <?php echo $statusFilter == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="approved" <?php echo $statusFilter == 'approved' ? 'selected' : ''; ?>>Disetujui</option>
                        <option value="rejected" <?php echo $statusFilter == 'rejected' ? 'selected' : ''; ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <a href="registrations.php" class="btn btn-outline-secondary">Reset Filter</a>
                </div>
            </form>
            
            <!-- Registrations Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No. Pendaftaran</th>
                            <th>Nama Pemain</th>
                            <th>Tanggal Daftar</th>
                            <th>Usia</th>
                            <th>Sekolah</th>
                            <th>Posisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($registrations)): ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data pendaftaran</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($registrations as $reg): ?>
                                <tr>
                                    <td><?php echo $reg['registration_number']; ?></td>
                                    <td>
                                        <strong><?php echo $reg['full_name']; ?></strong>
                                        <?php if ($reg['nickname']): ?>
                                            <br><small class="text-muted"><?php echo $reg['nickname']; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo formatDateID($reg['created_at'], 'd/m/Y'); ?></td>
                                    <td><?php
                                        $age = isset($reg['age']) ? $reg['age'] : null;
                                        if ($age === null && !empty($reg['birth_date'])) {
                                            $age = date_diff(date_create($reg['birth_date']), date_create('today'))->y;
                                        }
                                        echo $age !== null ? $age . ' thn' : '-';
                                    ?></td>
                                    <td><?php echo $reg['school']; ?></td>
                                    <td>
                                        <?php 
                                        $positions = jsonDecodeArray($reg['positions']);
                                        echo !empty($positions) ? implode(', ', $positions) : '-';
                                        ?>
                                    </td>
                                    <td><?php echo getStatusBadge($reg['status']); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="registrations.php?action=view&id=<?php echo $reg['id']; ?>" 
                                               class="btn btn-primary" title="Lihat Detail">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <form method="POST" action="registrations.php?action=delete&id=<?php echo $reg['id']; ?>" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                <input type="hidden" name="confirm_delete" value="1">
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo $page == 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&status=<?php echo $statusFilter; ?>&search=<?php echo $searchQuery; ?>">
                                Sebelumnya
                            </a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&status=<?php echo $statusFilter; ?>&search=<?php echo $searchQuery; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?php echo $page == $totalPages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&status=<?php echo $statusFilter; ?>&search=<?php echo $searchQuery; ?>">
                                Selanjutnya
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
            
            <!-- Export Option -->
            <div class="mt-4">
                <a href="export.php?status=<?php echo $statusFilter; ?>&search=<?php echo $searchQuery; ?>" 
                   class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export ke Excel
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>