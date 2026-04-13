<?php
require_once '../includes/config.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$conn = $GLOBALS['conn'];

// Auto-create tables if they don't exist
$conn->query("CREATE TABLE IF NOT EXISTS `registration_payments` (
  `id_payment` int(11) NOT NULL AUTO_INCREMENT,
  `id_regis` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT 'cash',
  `status` enum('pending', 'completed', 'failed') DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id_payment`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

$conn->query("CREATE TABLE IF NOT EXISTS `cash_transactions` (
  `id_transaction` int(11) NOT NULL AUTO_INCREMENT,
  `type` enum('in', 'out') NOT NULL,
  `category` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_date` date NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_transaction`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

// Handle form submission for new transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_transaction'])) {
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $date = $_POST['transaction_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO cash_transactions (type, category, amount, transaction_date, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $type, $category, $amount, $date, $description);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Transaksi berhasil ditambahkan!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menambahkan transaksi: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
    header("Location: iuran.php");
    exit();
}

// Handle form submission for player fee
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_player_fee'])) {
    $id_user = $_POST['id_user'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];
    $method = $_POST['payment_method'];
    $notes = $_POST['notes'];

    // 1. Save to monthly_payments
    $stmt = $conn->prepare("INSERT INTO monthly_payments (id_user, month, year, amount, payment_method, payment_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiidsss", $id_user, $month, $year, $amount, $method, $date, $notes);
    
    if ($stmt->execute()) {
        // 2. Also record in cash_transactions for general accounting
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $monthName = $months[$month - 1];
        
        // Get user name for description
        $uStmt = $conn->prepare("SELECT full_name FROM users WHERE id_user = ?");
        $uStmt->bind_param("i", $id_user);
        $uStmt->execute();
        $uName = $uStmt->get_result()->fetch_assoc()['full_name'] ?? 'User';
        
        $desc = "Iuran Bulanan - $uName ($monthName $year)";
        $category = "Iuran Bulanan";
        $type = "in";
        
        $stmtCas = $conn->prepare("INSERT INTO cash_transactions (type, category, amount, transaction_date, description) VALUES (?, ?, ?, ?, ?)");
        $transDate = date('Y-m-d', strtotime($date));
        $stmtCas->bind_param("ssdss", $type, $category, $amount, $transDate, $desc);
        $stmtCas->execute();

        $_SESSION['message'] = "Iuran pemain berhasil dicatat!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal mencatat iuran: " . $conn->error;
        $_SESSION['message_type'] = "danger";
    }
    header("Location: iuran.php");
    exit();
}

// Fetch players for dropdown
$playersRes = $conn->query("SELECT id_user, full_name, username FROM users WHERE status = 'active' ORDER BY full_name ASC");
$players = [];
while($p = $playersRes->fetch_assoc()) $players[] = $p;

// Get Totals
$totalIn = $conn->query("SELECT SUM(amount) as total FROM cash_transactions WHERE type = 'in'")->fetch_assoc()['total'] ?? 0;
$totalOut = $conn->query("SELECT SUM(amount) as total FROM cash_transactions WHERE type = 'out'")->fetch_assoc()['total'] ?? 0;
$currentBalance = $totalIn - $totalOut;

// Get Registration Fees Total (Assuming we count approved registrations that might have fees)
// For now, let's just count total from a potential payments table or just show a placeholder if empty
$regFeesTotal = 0;
$checkTable = $conn->query("SHOW TABLES LIKE 'registration_payments'");
if ($checkTable->num_rows > 0) {
    $regFeesTotal = $conn->query("SELECT SUM(amount) as total FROM registration_payments WHERE status = 'completed'")->fetch_assoc()['total'] ?? 0;
}

// Get Transactions
$transactions = $conn->query("SELECT * FROM cash_transactions ORDER BY transaction_date DESC, created_at DESC LIMIT 50");

$pageTitle = "Manajemen Iuran & Kas";
include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Iuran & Kas</h1>
        <div>
            <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addPlayerFeeModal">
                <i class="fas fa-user-check me-2"></i>Input Iuran Pemain
            </button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                <i class="fas fa-plus me-2"></i>Tambah Transaksi
            </button>
        </div>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kas Masuk</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?php echo number_format($totalIn, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-arrow-down fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Kas Keluar</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?php echo number_format($totalOut, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-arrow-up fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Saldo Kas Saat Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?php echo number_format($currentBalance, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Biaya Pendaftaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?php echo number_format($regFeesTotal, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi Kas</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($transactions->num_rows > 0): ?>
                            <?php while($row = $transactions->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($row['transaction_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['type'] == 'in' ? 'success' : 'danger'; ?>">
                                            <?php echo $row['type'] == 'in' ? 'Masuk' : 'Keluar'; ?>
                                        </span>
                                    </td>
                                    <td class="text-end <?php echo $row['type'] == 'in' ? 'text-success' : 'text-danger'; ?>">
                                        Rp <?php echo number_format($row['amount'], 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada transaksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Transaction Modal -->
<div class="modal fade" id="addTransactionModal" tabindex="-1" aria-labelledby="addTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTransactionModalLabel">Tambah Transaksi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tipe Transaksi</label>
                        <select class="form-select" name="type" required>
                            <option value="in">Kas Masuk</option>
                            <option value="out">Kas Keluar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category" required>
                            <option value="Iuran Bulanan">Iuran Bulanan</option>
                            <option value="Pendaftaran">Pendaftaran</option>
                            <option value="Sponsorship">Sponsorship</option>
                            <option value="Perlengkapan">Perlengkapan</option>
                            <option value="Sewa Lapangan">Sewa Lapangan</option>
                            <option value="Konsumsi">Konsumsi</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah (Rp)</label>
                        <input type="number" class="form-control" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="transaction_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_transaction" class="btn btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Player Fee Modal -->
<div class="modal fade" id="addPlayerFeeModal" tabindex="-1" aria-labelledby="addPlayerFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addPlayerFeeModalLabel">Input Iuran Pemain</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Pemain</label>
                        <select class="form-select" name="id_user" required>
                            <option value="">-- Pilih Pemain --</option>
                            <?php foreach($players as $p): ?>
                                <option value="<?php echo $p['id_user']; ?>">
                                    <?php echo htmlspecialchars($p['full_name']); ?> (<?php echo htmlspecialchars($p['username']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bulan</label>
                            <select class="form-select" name="month" required>
                                <?php
                                $monthsSetting = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                foreach($monthsSetting as $i => $m):
                                    $val = $i + 1;
                                    $selected = ($val == date('n')) ? 'selected' : '';
                                    echo "<option value='$val' $selected>$m</option>";
                                endforeach;
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" class="form-control" name="year" value="<?php echo date('Y'); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Iuran (Rp)</label>
                        <input type="number" class="form-control" name="amount" placeholder="Contoh: 50000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Bayar</label>
                        <input type="datetime-local" class="form-control" name="payment_date" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select class="form-select" name="payment_method">
                            <option value="cash">Tunai (Cash)</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_player_fee" class="btn btn-success">Simpan Iuran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
