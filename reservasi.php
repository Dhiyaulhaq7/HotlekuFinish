<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once "config.php";
require_once "phpqrcode/qrlib.php"; // Library QR code

$db = new Database();
$conn = $db->conn;

// Cek login
if (!isset($_SESSION['pengguna_id'])) {
    header("Location: index.php");
    exit;
}

$pengguna_id = $_SESSION['pengguna_id'];

// === TAMBAH RESERVASI ===
if (isset($_POST['tambah'])) {
    $kamar_id = $_POST['kamar_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    $cek = $conn->query("SELECT status FROM kamar WHERE id = '$kamar_id' LIMIT 1");
    $data = $cek->fetch_assoc();

    if ($data && strtolower($data['status']) == 'tersedia') {
        $sql = "INSERT INTO reservasi (pengguna_id, kamar_id, check_in, check_out)
                VALUES ('$pengguna_id', '$kamar_id', '$check_in', '$check_out')";
        if ($conn->query($sql)) {
            $reservasi_id = $conn->insert_id;
            $conn->query("UPDATE kamar SET status = 'tidak_tersedia' WHERE id = '$kamar_id'");

            if (!file_exists('qr')) mkdir('qr', 0777, true);

            $qr_text = "Reservasi ID: $reservasi_id | Pengguna ID: $pengguna_id | Kamar ID: $kamar_id | Check-in: $check_in | Check-out: $check_out";
            $qr_file = "qr/reservasi_" . $reservasi_id . ".png";
            QRcode::png($qr_text, $qr_file, QR_ECLEVEL_L, 4);

            $conn->query("UPDATE reservasi SET qr_image = '$qr_file' WHERE id = '$reservasi_id'");

            echo "<script>alert('Reservasi berhasil!'); window.location='riwayat.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Kamar tidak tersedia!'); window.location='reservasi.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Reservasi</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f4f6f8;
            margin: 0;
        }
        .navbar {
            background-color: #1e88e5;
            padding: 15px 30px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar img { height: 35px; }
        .navbar a {
            color: white; text-decoration: none; margin-left: 20px; font-weight: 500;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { color: #333; border-bottom: 2px solid #1e88e5; padding-bottom: 5px; }
        select, input[type="date"] {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            background-color: #1e88e5; color: white;
            border: none; padding: 10px 16px;
            border-radius: 6px; cursor: pointer; font-weight: bold;
        }
        button:hover { background-color: #1565c0; }
        a.btn-back {
            display: inline-block; margin-top: 15px;
            background-color: #4caf50; color: white;
            padding: 8px 14px; border-radius: 6px;
            text-decoration: none;
        }
        a.btn-back:hover { background-color: #388e3c; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="left">
            <img src="sigma.png" alt="Logo">
            <strong>Hotel Kita</strong>
        </div>
        <div class="right">
            <a href="dashboard.php">Home</a>
            <a href="reservasi.php">Reservasi</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Tambah Reservasi</h2>
        <form method="POST">
            <select name="kamar_id" required>
                <option value="">Pilih Kamar</option>
                <?php
                $kamar = $conn->query("SELECT * FROM kamar WHERE status='tersedia'");
                while ($row = $kamar->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['tipe']} - Rp " . number_format($row['harga'], 0, ',', '.') . "</option>";
                }
                ?>
            </select>
            <input type="date" name="check_in" required>
            <input type="date" name="check_out" required>
            <button type="submit" name="tambah">Tambah Reservasi</button>
        </form>

        <a href="dashboard.php" class="btn-back">← Kembali ke Home</a>
    </div>
</body>
</html>
