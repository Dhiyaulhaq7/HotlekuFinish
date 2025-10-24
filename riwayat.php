<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['pengguna_id'])) {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->conn;
$pengguna_id = $_SESSION['pengguna_id'];

// === HANDLE PEMBATALAN ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['batal'])) {
        $id = $_POST['reservasi_id'];
        $conn->query("UPDATE reservasi SET status = 'dibatalkan' WHERE id = '$id'");
        echo "<script>alert('Reservasi berhasil dibatalkan.'); window.location='riwayat.php';</script>";
        exit;
    }

    if (isset($_POST['ajukan_batal'])) {
        $id = $_POST['reservasi_id'];
        $alasan = $conn->real_escape_string($_POST['alasan']);
        $conn->query("UPDATE reservasi SET status = 'menunggu_konfirmasi', alasan_pembatalan = '$alasan' WHERE id = '$id'");
        echo "<script>alert('Permintaan pembatalan diajukan. Menunggu konfirmasi admin.'); window.location='riwayat.php';</script>";
        exit;
    }
}

// === AMBIL DATA RESERVASI USER ===
$query = "
SELECT r.*, k.nomor_kamar, k.tipe, k.harga 
FROM reservasi r
JOIN kamar k ON r.kamar_id = k.id
WHERE r.pengguna_id = ?
ORDER BY r.id DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $pengguna_id);
$stmt->execute();
$data = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Reservasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: "Poppins", sans-serif; }
        .container { margin-top: 60px; }
        .card { border-radius: 12px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
        .status {
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
        }
        .status.menunggu_pembayaran { background-color: #fbc02d; }
        .status.menunggu_konfirmasi { background-color: #42a5f5; }
        .status.disetujui { background-color: #43a047; }
        .status.dibatalkan { background-color: #e53935; }
        .status.selesai { background-color: #8e24aa; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-center">📋 Riwayat Reservasi</h2>

    <?php if ($data->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                        <th>QR Code</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nomor_kamar']) ?></td>
                            <td><?= htmlspecialchars($row['tipe']) ?></td>
                            <td><?= htmlspecialchars($row['check_in']) ?></td>
                            <td><?= htmlspecialchars($row['check_out']) ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="status <?= strtolower($row['status']) ?>">
                                    <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'menunggu_pembayaran'): ?>
                                    <a href="payment_dummy.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm mb-1">
                                        Bayar Sekarang
                                    </a>
                                    <form method="POST">
                                        <input type="hidden" name="reservasi_id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="batal" class="btn btn-danger btn-sm">Batalkan</button>
                                    </form>
                                <?php elseif ($row['status'] == 'sudah_dibayar'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="reservasi_id" value="<?= $row['id'] ?>">
                                        <textarea name="alasan" class="form-control mb-2" placeholder="Alasan pembatalan" required></textarea>
                                        <button type="submit" name="ajukan_batal" class="btn btn-warning btn-sm">Ajukan Pembatalan</button>
                                    </form>
                                <?php elseif ($row['status'] == 'menunggu_konfirmasi'): ?>
                                    <button class="btn btn-secondary btn-sm" disabled>Menunggu Konfirmasi</button>
                                <?php elseif ($row['status'] == 'disetujui'): ?>
                                    <button class="btn btn-outline-success btn-sm" disabled>Disetujui</button>
                                <?php elseif ($row['status'] == 'dibatalkan'): ?>
                                    <button class="btn btn-danger btn-sm" disabled>Dibatalkan</button>
                                <?php elseif ($row['status'] == 'selesai'): ?>
                                    <button class="btn btn-primary btn-sm" disabled>Selesai</button>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (in_array($row['status'], ['disetujui', 'dikonfirmasi'])): ?>
                                    <?php if (!empty($row['qr_image']) && file_exists($row['qr_image'])): ?>
                                        <img src="<?= $row['qr_image'] ?>" alt="QR Code" width="100">
                                    <?php else: ?>
                                        <span class="text-muted">QR belum tersedia</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">Belum ada reservasi yang kamu buat.</div>
    <?php endif; ?>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-outline-primary">← Kembali ke Dashboard</a>
    </div>
</div>

</body>
</html>
