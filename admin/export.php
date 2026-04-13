<?php
// admin/export.php
require_once '../includes/config.php';
requireAdmin();

// Headers will be set below based on export type

// Get filter parameters
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$searchQuery = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
if ($id > 0) {
    $sql = "SELECT * FROM registrations WHERE id_regis = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $firstRow = $result->fetch_assoc();
    
    // Reset result for the loop below, but keep firstRow for filename
    if ($firstRow) {
        $filename = "pendaftaran_" . strtolower(str_replace(' ', '_', $firstRow['full_name'])) . "_" . date('Y-m-d') . ".xls";
        // Re-execute to get the result set for the while loop
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        die("Data pendaftaran tidak ditemukan!");
    }
} else {
    $whereClauses = [];
    $params = [];
    $types = '';

    if (!empty($statusFilter)) {
        $whereClauses[] = "status = ?";
        $params[] = $statusFilter;
        $types .= 's';
    }

    if (!empty($searchQuery)) {
        $whereClauses[] = "(full_name LIKE ? OR registration_number LIKE ? OR school LIKE ?)";
        $params[] = "%{$searchQuery}%";
        $params[] = "%{$searchQuery}%";
        $params[] = "%{$searchQuery}%";
        $types .= 'sss';
    }

    $whereSQL = empty($whereClauses) ? '' : 'WHERE ' . implode(' AND ', $whereClauses);
    $sql = "SELECT * FROM registrations $whereSQL ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $filename = 'pendaftaran_putra_burneh_' . date('Y-m-d') . '.xls';
}

// Set headers for Excel file
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Start HTML table for Excel
echo '<table border="1">';
echo '<tr>';
echo '<th>No. Pendaftaran</th>';
echo '<th>Nama Lengkap</th>';
echo '<th>Tanggal Lahir</th>';
echo '<th>Usia</th>';
echo '<th>Alamat</th>';
echo '<th>Sekolah</th>';
echo '<th>Kelas</th>';
echo '<th>Telepon</th>';
echo '<th>Email</th>';
echo '<th>Posisi</th>';
echo '<th>Status</th>';
echo '<th>Tanggal Daftar</th>';
echo '</tr>';

while ($row = $result->fetch_assoc()) {
    $positions = jsonDecodeArray($row['positions']);
    
    echo '<tr>';
    echo '<td>' . $row['registration_number'] . '</td>';
    echo '<td>' . $row['full_name'] . '</td>';
    echo '<td>' . formatDateID($row['birth_date']) . '</td>';
    echo '<td>' . $row['age'] . '</td>';
    echo '<td>' . $row['address'] . '</td>';
    echo '<td>' . $row['school'] . '</td>';
    echo '<td>' . $row['grade'] . '</td>';
    echo '<td>' . $row['phone'] . '</td>';
    echo '<td>' . $row['email'] . '</td>';
    echo '<td>' . (!empty($positions) ? implode(', ', $positions) : '') . '</td>';
    echo '<td>' . $row['status'] . '</td>';
    echo '<td>' . formatDateID($row['created_at']) . '</td>';
    echo '</tr>';
}

echo '</table>';

// Log export activity
logActivity($conn, $_SESSION['admin_id'], 'EXPORT_DATA', 'Exported registrations to Excel');
exit();
?>