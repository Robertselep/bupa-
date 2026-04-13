<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$pageTitle = "Dashboard Admin";
include '../includes/header.php';

// Get dashboard statistics
$stats = getDashboardStats($conn);
$recentRegistrations = getRecentRegistrations($conn, 5);

// Get additional stats (with error handling for tables that might not exist yet)
$totalUsers = 0;
$totalCoaches = 0;
$todayRegistrations = 0;

// Check if users table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $userCountStmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE status = 'active'");
    if ($userCountStmt) {
        $totalUsers = $userCountStmt->fetch_assoc()['total'];
    }
}

// Check if coaches table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'coaches'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $coachCountStmt = $conn->query("SELECT COUNT(*) as total FROM coaches WHERE is_active = 1");
    if ($coachCountStmt) {
        $totalCoaches = $coachCountStmt->fetch_assoc()['total'];
    }
}

$todayStmt = $conn->query("SELECT COUNT(*) as total FROM registrations WHERE DATE(created_at) = CURDATE()");
if ($todayStmt) {
    $todayRegistrations = $todayStmt->fetch_assoc()['total'];
}
?>

<style>
.stat-card-modern {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}
.stat-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}
.stat-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
}
.stat-card-modern.pending::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.stat-card-modern.approved::before { background: linear-gradient(90deg, #10b981, #34d399); }
.stat-card-modern.rejected::before { background: linear-gradient(90deg, #ef4444, #f87171); }
.stat-card-modern.users::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }
.stat-card-modern.coaches::before { background: linear-gradient(90deg, #06b6d4, #22d3ee); }
.stat-card-modern.today::before { background: linear-gradient(90deg, #ec4899, #f472b6); }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(30,58,138,0.1), rgba(59,130,246,0.1));
    color: var(--primary-color);
}
.stat-card-modern.pending .stat-icon { background: linear-gradient(135deg, rgba(245,158,11,0.1), rgba(251,191,36,0.1)); color: #f59e0b; }
.stat-card-modern.approved .stat-icon { background: linear-gradient(135deg, rgba(16,185,129,0.1), rgba(52,211,153,0.1)); color: #10b981; }
.stat-card-modern.rejected .stat-icon { background: linear-gradient(135deg, rgba(239,68,68,0.1), rgba(248,113,113,0.1)); color: #ef4444; }
.stat-card-modern.users .stat-icon { background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(167,139,250,0.1)); color: #8b5cf6; }
.stat-card-modern.coaches .stat-icon { background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(34,211,238,0.1)); color: #06b6d4; }
.stat-card-modern.today .stat-icon { background: linear-gradient(135deg, rgba(236,72,153,0.1), rgba(244,114,182,0.1)); color: #ec4899; }

.stat-number-modern {
    font-size: 2.5rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1;
}
.stat-label-modern {
    color: #64748b;
    font-size: 0.9rem;
    font-weight: 500;
    margin-top: 0.5rem;
    margin-bottom: 0;
}
</style>

<div class="row mb-4">
    <div class="col-12 mb-3">
        <h2 class="mb-1"><i class="fas fa-chart-line text-primary"></i> Dashboard Admin</h2>
        <p class="text-muted">Ringkasan data dan statistik pendaftaran</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="card stat-card-modern">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $stats['total_registrations']; ?></h2>
                <p class="stat-label-modern">Total Pendaftar</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="card stat-card-modern pending">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $stats['pending']; ?></h2>
                <p class="stat-label-modern">Menunggu Review</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card-modern approved">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $stats['approved']; ?></h2>
                <p class="stat-label-modern">Disetujui</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="card stat-card-modern rejected">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $stats['rejected']; ?></h2>
                <p class="stat-label-modern">Ditolak</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card stat-card-modern users">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $totalUsers; ?></h2>
                <p class="stat-label-modern">User Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card stat-card-modern coaches">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $totalCoaches; ?></h2>
                <p class="stat-label-modern">Pelatih Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4">
        <div class="card stat-card-modern today">
            <div class="card-body p-4">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <h2 class="stat-number-modern"><?php echo $todayRegistrations; ?></h2>
                <p class="stat-label-modern">Pendaftaran Hari Ini</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0"><i class="fas fa-history"></i> Pendaftaran Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pendaftaran</th>
                                <th>Nama</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentRegistrations)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data pendaftaran</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentRegistrations as $registration): ?>
                                    <tr>
                                        <td>
                                            <a href="registrations.php?action=view&id=<?php echo $registration['id']; ?>" class="text-decoration-none fw-bold">
                                                <?php echo $registration['registration_number']; ?>
                                            </a>
                                        </td>
                                        <td><?php echo $registration['full_name']; ?></td>
                                        <td><?php echo formatDateID($registration['created_at']); ?></td>
                                        <td><?php echo getStatusBadge($registration['status']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="registrations.php" class="btn btn-primary">Lihat Semua Pendaftaran</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-cogs"></i> Menu Admin</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="registrations.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-users me-2"></i> Kelola Pendaftaran
                    </a>
                    <a href="registrations.php?status=pending" class="list-group-item list-group-item-action">
                        <i class="fas fa-clock me-2"></i> Pendaftaran Menunggu
                        <span class="badge bg-warning float-end"><?php echo $stats['pending']; ?></span>
                    </a>
                    <a href="registrations.php?status=approved" class="list-group-item list-group-item-action">
                        <i class="fas fa-check me-2"></i> Pendaftaran Disetujui
                        <span class="badge bg-success float-end"><?php echo $stats['approved']; ?></span>
                    </a>
                    <a href="registrations.php?status=rejected" class="list-group-item list-group-item-action">
                        <i class="fas fa-times me-2"></i> Pendaftaran Ditolak
                        <span class="badge bg-danger float-end"><?php echo $stats['rejected']; ?></span>
                    </a>
                    <a href="iuran.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-wallet me-2"></i> Manajemen Iuran & Kas
                    </a>
                    <a href="schedules.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-calendar-alt me-2"></i> Kelola Jadwal Latihan
                    </a>
                </div>
                
                <div class="list-group mt-4">
                    <a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="fas fa-key me-2"></i> Ganti Password
                    </a>
                          <a href="logout.php" class="list-group-item list-group-item-action text-danger" 
                              onclick="return confirm('Yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ganti Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="change-password.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>