<?php
require_once 'includes/config.php';

// Pastikan koneksi ada
if (!isset($conn)) {
    die("Database tidak terhubung.");
}

// cek login
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// ambil data user dan registrasi
$stmt = $conn->prepare("
    SELECT u.*, r.*
    FROM users u
    LEFT JOIN registrations r ON u.id_registration = r.id_regis
    WHERE u.id_user = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User tidak ditemukan.");
}

$userInfo = $result->fetch_assoc();

// --- LOGIKA JADWAL LATIHAN ---
$hariSingkat = date('l');
$hariIndoMap = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$hariIniIndo = $hariIndoMap[$hariSingkat];
$ageGroup = $userInfo['age_group'] ?? '';

// Cek apakah hari ini ada latihan
$stmtSched = $conn->prepare("SELECT * FROM training_schedules WHERE day_of_week = ? AND (age_group = ? OR age_group = 'Semua Usia')");
$stmtSched->bind_param("ss", $hariIniIndo, $ageGroup);
$stmtSched->execute();
$resSched = $stmtSched->get_result();
$isLatihanHariIni = $resSched->num_rows > 0;
$dataLatihan = $isLatihanHariIni ? $resSched->fetch_assoc() : null;

// Jika tidak ada latihan hari ini, cari jadwal berikutnya
$nextSched = null;
if (!$isLatihanHariIni) {
    $resNext = $conn->query("SELECT * FROM training_schedules WHERE age_group = '$ageGroup' OR age_group = 'Semua Usia' ORDER BY FIELD(day_of_week, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')");
    $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $todayIdx = array_search($hariIniIndo, $daysOrder);
    
    $allScheds = $resNext->fetch_all(MYSQLI_ASSOC);
    foreach($allScheds as $s) {
        $sIdx = array_search($s['day_of_week'], $daysOrder);
        if ($sIdx > $todayIdx) {
            $nextSched = $s;
            break;
        }
    }
    // Jika tidak ada di sisa minggu ini, ambil yang pertama di minggu depan
    if (!$nextSched && !empty($allScheds)) {
        $nextSched = $allScheds[0];
    }
}

// --- LOGIKA STATUS IURAN ---
$bulanSekarang = date('n');
$tahunSekarang = date('Y');
$stmtFee = $conn->prepare("SELECT * FROM monthly_payments WHERE id_user = ? AND month = ? AND year = ?");
$stmtFee->bind_param("iii", $userId, $bulanSekarang, $tahunSekarang);
$stmtFee->execute();
$resFee = $stmtFee->get_result();
$isIuranLunas = $resFee->num_rows > 0;
$bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][$bulanSekarang-1];

$pageTitle = "Profil Pemain";
include 'includes/header-user.php';
?>

<div class="container mt-4">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Profil Pemain: <?php echo htmlspecialchars($userInfo['full_name']); ?> 👋</h3>
        <p class="text-muted mb-0">Informasi Data Diri - Club Sepakbola Burneh Putra</p>
    </div>

    <a href="user-logout.php" class="btn btn-danger btn-sm">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<!-- SECTION NOTIFIKASI & ALERT (NEW) -->
<div class="row mb-4">
    <!-- Kolom Iuran -->
    <div class="col-md-6 mb-3 mb-md-0">
        <?php if ($isIuranLunas): ?>
            <div class="card bg-success text-white h-100 shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 fs-1"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Status Iuran: Lunas</h6>
                        <p class="mb-0 small">Terima kasih! Iuran bulan <?php echo $bulanIndo . " " . $tahunSekarang; ?> sudah terbayar.</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card bg-danger text-white h-100 shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 fs-1"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Kamu belum bayar iuran!</h6>
                        <p class="mb-0 small">Iuran bulan <?php echo $bulanIndo . " " . $tahunSekarang; ?> belum tercatat. Silakan hubungi admin.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Kolom Jadwal Latihan -->
    <div class="col-md-6">
        <?php if ($isLatihanHariIni): ?>
            <div class="card bg-primary text-white h-100 shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 fs-1"><i class="fas fa-running"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Latihan Hari Ini!</h6>
                        <p class="mb-0 small">
                            <strong>Jam:</strong> <?php echo date('H:i', strtotime($dataLatihan['time_start'])); ?> - <?php echo date('H:i', strtotime($dataLatihan['time_end'])); ?><br>
                            <strong>Lokasi:</strong> <?php echo htmlspecialchars($dataLatihan['location']); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php elseif ($nextSched): ?>
            <div class="card bg-info text-white h-100 shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 fs-1"><i class="fas fa-calendar-alt"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Jadwal Minggu Ini</h6>
                        <p class="mb-0 small">
                            Latihan berikutnya hari <strong><?php echo $nextSched['day_of_week']; ?></strong><br>
                            Pukul <?php echo date('H:i', strtotime($nextSched['time_start'])); ?> di <?php echo htmlspecialchars($nextSched['location']); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card bg-secondary text-white h-100 shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 fs-1"><i class="fas fa-info-circle"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold">Jadwal Latihan</h6>
                        <p class="mb-0 small">Belum ada jadwal latihan yang diatur untuk grup usia Anda.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- STATUS PENDAFTARAN -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5 class="mb-3">Status Pendaftaran</h5>
                <div class="row">
                    <div class="col-md-4">
                        <p class="text-muted">Nomor Registrasi</p>
                        <h6><?php echo htmlspecialchars($userInfo['registration_number'] ?? '-'); ?></h6>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted">Status</p>
                        <?php
                        $status = $userInfo['status'] ?? 'pending';
                        $badge = "warning";
                        if ($status == "approved") $badge = "success";
                        if ($status == "rejected") $badge = "danger";
                        ?>
                        <span class="badge bg-<?php echo $badge; ?> fs-6">
                            <?php echo ucfirst($status); ?>
                        </span>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted">Grup Usia</p>
                        <h6><?php echo htmlspecialchars($userInfo['age_group'] ?? '-'); ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- INFORMASI DATA DIRI PEMAIN -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-user"></i> Data Diri Pemain</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="35%">Nama Lengkap</th>
                        <td><?php echo htmlspecialchars($userInfo['full_name'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Nama Panggilan</th>
                        <td><?php echo htmlspecialchars($userInfo['nickname'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Tempat Lahir</th>
                        <td><?php echo htmlspecialchars($userInfo['birth_place'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td><?php echo !empty($userInfo['birth_date']) ? formatDateID($userInfo['birth_date']) : '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Usia</th>
                        <td><?php echo htmlspecialchars($userInfo['age'] ?? '-'); ?> tahun</td>
                    </tr>
                    <tr>
                        <th>Tinggi Badan</th>
                        <td><?php echo htmlspecialchars($userInfo['height'] ?? '-'); ?> cm</td>
                    </tr>
                    <tr>
                        <th>Berat Badan</th>
                        <td><?php echo htmlspecialchars($userInfo['weight'] ?? '-'); ?> kg</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="35%">Alamat</th>
                        <td><?php echo nl2br(htmlspecialchars($userInfo['address'] ?? '-')); ?></td>
                    </tr>
                    <tr>
                        <th>Sekolah</th>
                        <td><?php echo htmlspecialchars($userInfo['school'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td><?php echo htmlspecialchars($userInfo['grade'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td><?php echo htmlspecialchars($userInfo['phone'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($userInfo['email'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Golongan Darah</th>
                        <td><?php echo htmlspecialchars($userInfo['blood_type'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- INFORMASI TAMBAHAN -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Tambahan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="35%">Posisi Bermain</th>
                        <td>
                            <?php 
                            $positions = jsonDecodeArray($userInfo['positions']);
                            echo !empty($positions) ? implode(', ', $positions) : '-';
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Alasan Bergabung</th>
                        <td>
                            <?php 
                            $reasons = jsonDecodeArray($userInfo['reasons']);
                            echo !empty($reasons) ? implode(', ', $reasons) : '-';
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Pengalaman</th>
                        <td>
                            <?php
                            if (!empty($userInfo['experience']) && $userInfo['experience'] === 'club_lain' && !empty($userInfo['previous_club'])) {
                                echo 'Klub Lain: ' . htmlspecialchars($userInfo['previous_club']);
                            } elseif (!empty($userInfo['experience'])) {
                                echo ucfirst($userInfo['experience']);
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Alergi</th>
                        <td><?php echo htmlspecialchars($userInfo['allergies'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="35%">Kondisi Kesehatan</th>
                        <td><?php echo nl2br(htmlspecialchars($userInfo['health_conditions'] ?? '-')); ?></td>
                    </tr>
                    <tr>
                        <th>Kontak Darurat</th>
                        <td><?php echo htmlspecialchars($userInfo['emergency_contact'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Transportasi</th>
                        <td><?php echo htmlspecialchars($userInfo['transportation'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Ketersediaan</th>
                        <td><?php echo htmlspecialchars($userInfo['availability'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <?php if (!empty($userInfo['additional_notes'])): ?>
        <div class="alert alert-info mt-3">
            <strong>Catatan Tambahan:</strong><br>
            <?php echo nl2br(htmlspecialchars($userInfo['additional_notes'])); ?>
        </div>
        <?php endif; ?>
    </div>
</div>

</div>

<?php include 'includes/footer.php'; ?>
