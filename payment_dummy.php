<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['pengguna_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID reservasi tidak ditemukan.");
}

$id_reservasi = intval($_GET['id']);
$db = new Database();
$conn = $db->conn;

// Ambil data reservasi + kamar
$query = "
    SELECT r.*, k.nomor_kamar, k.tipe, k.harga
    FROM reservasi r
    JOIN kamar k ON r.kamar_id = k.id
    WHERE r.id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_reservasi);
$stmt->execute();
$result = $stmt->get_result();
$reservasi = $result->fetch_assoc();

if (!$reservasi) {
    die("Data reservasi tidak ditemukan.");
}

// Konfirmasi pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = $conn->prepare("UPDATE reservasi SET status = 'menunggu_konfirmasi' WHERE id = ?");
    $update->bind_param("i", $id_reservasi);
    $update->execute();
    header("Location: riwayat.php?msg=pembayaran_berhasil");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Reservasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f9; font-family: "Poppins", sans-serif; }
        .container { max-width: 600px; margin-top: 80px; }
        .card { border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-confirm { background-color: #198754; color: white; }
        .btn-confirm:hover { background-color: #157347; }
    </style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h3 class="mb-3 text-center">💳 Pembayaran Reservasi</h3>
        <hr>
        <p><strong>Nomor Kamar:</strong> <?= htmlspecialchars($reservasi['nomor_kamar']) ?></p>
        <p><strong>Tipe Kamar:</strong> <?= htmlspecialchars($reservasi['tipe']) ?></p>
        <p><strong>Tanggal Check-in:</strong> <?= htmlspecialchars($reservasi['check_in']) ?></p>
        <p><strong>Tanggal Check-out:</strong> <?= htmlspecialchars($reservasi['check_out']) ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format($reservasi['harga'], 0, ',', '.') ?></p>

        <div class="alert alert-info">
            Silakan lakukan pembayaran dummy di bawah ini. (Simulasi)
        </div>

        <form method="POST">
            <button type="submit" class="btn btn-confirm w-100">Konfirmasi Pembayaran</button>
        </form>

        <div class="text-center mt-3">
            <a href="riwayat.php" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
