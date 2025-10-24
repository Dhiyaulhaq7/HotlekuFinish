<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['pengguna_id']) || $_SESSION['role'] !== 'admin_reservasi') {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->conn;

// === HANDLE AKSI ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['setujui'])) {
        $id = $_POST['reservasi_id'];
        $cek = $conn->query("SELECT status FROM reservasi WHERE id = '$id' LIMIT 1");
        $data = $cek->fetch_assoc();

        if ($data['status'] == 'menunggu_konfirmasi') {
            $conn->query("UPDATE reservasi SET status = 'disetujui' WHERE id = '$id'");
        } elseif ($data['status'] == 'menunggu_pembatalan') {
            $conn->query("UPDATE reservasi SET status = 'dibatalkan' WHERE id = '$id'");
        }
    }

    if (isset($_POST['tolak'])) {
        $id = $_POST['reservasi_id'];
        $conn->query("UPDATE reservasi SET status = 'disetujui' WHERE id = '$id'");
    }

    if (isset($_POST['hapus'])) {
        $id = $_POST['reservasi_id'];
        $conn->query("DELETE FROM reservasi WHERE id = '$id'");
    }

    if (isset($_POST['edit'])) {
        $id = $_POST['reservasi_id'];
        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'];
        $status = $_POST['status'];
        $conn->query("UPDATE reservasi SET check_in = '$check_in', check_out = '$check_out', status = '$status' WHERE id = '$id'");
    }
}

// === AMBIL DATA RESERVASI ===
$reservasi = $conn->query("
    SELECT r.*, p.username, k.nomor_kamar, k.tipe
    FROM reservasi r
    JOIN pengguna p ON r.pengguna_id = p.id
    JOIN kamar k ON r.kamar_id = k.id
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Reservasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: "Poppins", sans-serif; }
        .container { margin-top: 50px; }
        .table th, .table td { vertical-align: middle; }
        .status-tag {
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
            display: inline-block;
        }
        .menunggu_pembatalan { background-color: #fbc02d; }
        .menunggu_konfirmasi { background-color: #42a5f5; }
        .disetujui { background-color: #43a047; }
        .dibatalkan { background-color: #e53935; }
        .selesai { background-color: #8e24aa; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-center">📋 Manajemen Reservasi</h2>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Pengguna</th>
                <th>Kamar</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th>Alasan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $reservasi->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['tipe']) ?> (<?= $row['nomor_kamar'] ?>)</td>
                        <td><input type="date" name="check_in" value="<?= substr($row['check_in'], 0, 10) ?>" class="form-control"></td>
                        <td><input type="date" name="check_out" value="<?= substr($row['check_out'], 0, 10) ?>" class="form-control"></td>
                        <td>
                            <select name="status" class="form-select">
                                <?php
                                $statuses = ['menunggu_pembatalan', 'menunggu_konfirmasi', 'disetujui', 'dibatalkan', 'selesai'];
                                foreach ($statuses as $s) {
                                    $selected = $row['status'] == $s ? 'selected' : '';
                                    echo "<option value='$s' $selected>$s</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td><?= $row['alasan_pembatalan'] ?? '-' ?></td>
                        <td>
                            <input type="hidden" name="reservasi_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="edit" class="btn btn-primary btn-sm mb-1">Simpan</button>
                            <button type="submit" name="hapus" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                            <?php if ($row['status'] == 'menunggu_pembatalan' || $row['status'] == 'menunggu_konfirmasi'): ?>
                                <button type="submit" name="setujui" class="btn btn-success btn-sm mb-1">Setujui</button>
                                <button type="submit" name="tolak" class="btn btn-warning btn-sm mb-1">Tolak</button>
                            <?php endif; ?>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="text-center mt-4">
        <a href="admin_dashboard.php" class="btn btn-outline-primary">← Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
