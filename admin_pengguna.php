<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['pengguna_id']) || $_SESSION['role'] !== 'admin_pengguna') {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->conn;

// === HANDLE TAMBAH, EDIT, HAPUS ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $conn->query("INSERT INTO pengguna (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')");
    }

    if (isset($_POST['edit'])) {
        $id = $_POST['pengguna_id'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $role = $_POST['role'];
        $conn->query("UPDATE pengguna SET username = '$username', email = '$email', role = '$role' WHERE id = '$id'");
    }

    if (isset($_POST['hapus'])) {
        $id = $_POST['pengguna_id'];
        $conn->query("DELETE FROM pengguna WHERE id = '$id'");
    }
}

// === AMBIL DATA PENGGUNA ===
$pengguna = $conn->query("SELECT * FROM pengguna ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: "Poppins", sans-serif; }
        .container { margin-top: 50px; }
        .table th, .table td { vertical-align: middle; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-center">👥 Manajemen Pengguna</h2>

    <!-- Form Tambah Pengguna -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Tambah Pengguna Baru</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="col-md-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="col-md-2">
                    <select name="role" class="form-select" required>
                        <option value="">Role</option>
                        <option value="user">User</option>
                        <option value="admin_pengguna">Admin Pengguna</option>
                        <option value="admin_kamar">Admin Kamar</option>
                        <option value="admin_reservasi">Admin Reservasi</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" name="tambah" class="btn btn-primary w-100">+</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Pengguna -->
    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $pengguna->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td><?= $row['id'] ?></td>
                        <td><input type="text" name="username" value="<?= $row['username'] ?>" class="form-control"></td>
                        <td><input type="email" name="email" value="<?= $row['email'] ?>" class="form-control"></td>
                        <td>
                            <select name="role" class="form-select">
                                <?php
                                $roles = ['user', 'admin_pengguna', 'admin_kamar', 'admin_reservasi'];
                                foreach ($roles as $r) {
                                    $selected = $row['role'] == $r ? 'selected' : '';
                                    echo "<option value='$r' $selected>$r</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <input type="hidden" name="pengguna_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="edit" class="btn btn-success btn-sm mb-1">Simpan</button>
                            <button type="submit" name="hapus" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Yakin ingin hapus pengguna ini?')">Hapus</button>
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
