<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$conn = $GLOBALS['conn'];

// Auto-create schedules table if it doesn't exist
$conn->query("CREATE TABLE IF NOT EXISTS `training_schedules` (
  `id_schedule` int(11) NOT NULL AUTO_INCREMENT,
  `day_of_week` varchar(20) NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `location` varchar(255) NOT NULL,
  `age_group` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_schedule`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_schedule'])) {
        $day = $_POST['day'];
        $start = $_POST['start_time'];
        $end = $_POST['end_time'];
        $location = $_POST['location'];
        $age_group = $_POST['age_group'];
        $notes = $_POST['notes'];

        $stmt = $conn->prepare("INSERT INTO training_schedules (day_of_week, time_start, time_end, location, age_group, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $day, $start, $end, $location, $age_group, $notes);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Jadwal berhasil ditambahkan!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal menambahkan jadwal: " . $conn->error;
            $_SESSION['message_type'] = "danger";
        }
    } elseif (isset($_POST['delete_schedule'])) {
        $id = $_POST['id_schedule'];
        $stmt = $conn->prepare("DELETE FROM training_schedules WHERE id_schedule = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Jadwal berhasil dihapus!";
            $_SESSION['message_type'] = "success";
        }
    }
    header("Location: schedules.php");
    exit();
}

// Get all schedules
$schedules = $conn->query("SELECT * FROM training_schedules ORDER BY FIELD(day_of_week, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), time_start ASC");

$pageTitle = "Kelola Jadwal Latihan";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-calendar-alt text-primary me-2"></i> Kelola Jadwal Latihan</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
            <i class="fas fa-plus me-2"></i>Tambah Jadwal
        </button>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Mingguan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th>Grup Usia</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($schedules->num_rows > 0): ?>
                            <?php while($row = $schedules->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($row['day_of_week']); ?></td>
                                    <td><?php echo date('H:i', strtotime($row['time_start'])) . " - " . date('H:i', strtotime($row['time_end'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($row['age_group']); ?></span></td>
                                    <td><small><?php echo htmlspecialchars($row['notes'] ?? '-'); ?></small></td>
                                    <td>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            <input type="hidden" name="id_schedule" value="<?php echo $row['id_schedule']; ?>">
                                            <button type="submit" name="delete_schedule" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada jadwal yang diatur.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Schedule Modal -->
<div class="modal fade" id="addScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Jadwal Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Hari</label>
                        <select class="form-select" name="day" required>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" class="form-control" name="start_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" class="form-control" name="end_time" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="location" placeholder="Contoh: Lapangan A" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Grup Usia</label>
                        <select class="form-select" name="age_group" required>
                            <option value="Semua Usia">Semua Usia</option>
                            <option value="U-10">U-10 (Bawah 10 Tahun)</option>
                            <option value="U-12">U-12 (Bawah 12 Tahun)</option>
                            <option value="U-15">U-15 (Bawah 15 Tahun)</option>
                            <option value="U-17">U-17 (Bawah 17 Tahun)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_schedule" class="btn btn-primary">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
