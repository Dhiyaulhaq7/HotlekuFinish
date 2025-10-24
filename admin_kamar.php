<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['pengguna_id']) || $_SESSION['role'] !== 'admin_kamar') {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->conn;

// === HANDLE TAMBAH, EDIT, HAPUS ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $nomor = $_POST['nomor_kamar'];
        $tipe = $_POST['tipe'];
        $harga = $_POST['harga'];
        $conn->query("INSERT INTO kamar (nomor_kamar, tipe, harga) VALUES ('$nomor', '$tipe', '$harga')");
    }

    if (isset($_POST['edit'])) {
        $id = $_POST['kamar_id'];
        $nomor = $_POST['nomor_kamar'];
        $tipe = $_POST['tipe'];
        $harga = $_POST['harga'];
        $conn->query("UPDATE kamar SET nomor_kamar = '$nomor', tipe = '$tipe', harga = '$harga' WHERE id = '$id'");
    }

    if (isset($_POST['hapus'])) {
        $id = $_POST['kamar_id'];
        $conn->query("DELETE FROM kamar WHERE id = '$id'");
    }
}

// === AMBIL DATA KAMAR ===
$kamar = $conn->query("SELECT * FROM kamar ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: "Poppins", sans-serif; }
        .container { margin-top: 50px; }
        .table th, .table td { vertical-align: middle; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-center">🛏️ Manajemen Kamar</h2>

    <!-- Form Tambah Kamar -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Tambah Kamar Baru</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="nomor_kamar" class="form-control" placeholder="Nomor Kamar" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="tipe" class="form-control" placeholder="Tipe Kamar" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="harga" class="form-control" placeholder="Harga per malam" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Kamar -->
    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nomor</th>
                <th>Tipe</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $kamar->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td><?= $row['id'] ?></td>
                        <td><input type="text" name="nomor_kamar" value="<?= $row['nomor_kamar'] ?>" class="form-control"></td>
                        <td><input type="text" name="tipe" value="<?= $row['tipe'] ?>" class="form-control"></td>
                        <td><input type="number" name="harga" value="<?= $row['harga'] ?>" class="form-control"></td>
                        <td>
                            <input type="hidden" name="kamar_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="edit" class="btn btn-success btn-sm mb-1">Simpan</button>
                            <button type="submit" name="hapus" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Yakin ingin hapus kamar ini?')">Hapus</button>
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
