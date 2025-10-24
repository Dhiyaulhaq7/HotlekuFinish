<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['pengguna_id']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

$db = new Database();
$conn = $db->conn;

$role = $_SESSION['role'];
$username = $_SESSION['username'];

// Statistik umum
$jumlah_pengguna = 0;
$jumlah_kamar = 0;
$jumlah_reservasi = 0;

$res1 = $conn->query("SELECT COUNT(*) AS total FROM pengguna");
if ($res1) $jumlah_pengguna = $res1->fetch_assoc()['total'];

$res2 = $conn->query("SELECT COUNT(*) AS total FROM kamar");
if ($res2) $jumlah_kamar = $res2->fetch_assoc()['total'];

$res3 = $conn->query("SELECT COUNT(*) AS total FROM reservasi");
if ($res3) $jumlah_reservasi = $res3->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f4f9;
      font-family: "Poppins", sans-serif;
    }
    .navbar {
      background-color: #343a40;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .role-tag {
      font-size: 14px;
      color: #aaa;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark">
  <div class="container-fluid text-white">
    <span class="navbar-brand mb-0 h1">🏨 Dashboard Admin</span>
    <div>
      <span>Halo, <strong><?= htmlspecialchars($username) ?></strong> (<?= $role ?>)</span>
      <a href="logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row g-4">

    <?php if ($role === 'admin_pengguna'): ?>
      <div class="col-md-4">
        <div class="card bg-info text-white">
          <div class="card-body">
            <h5 class="card-title">👥 Total Pengguna</h5>
            <h2><?= $jumlah_pengguna ?></h2>
            <p class="role-tag">Data pengguna terdaftar</p>
            <a href="admin_pengguna.php" class="btn btn-light btn-sm mt-2">Kelola Pengguna</a>
          </div>
        </div>
      </div>

    <?php elseif ($role === 'admin_kamar'): ?>
      <div class="col-md-4">
        <div class="card bg-warning text-dark">
          <div class="card-body">
            <h5 class="card-title">🛏️ Total Kamar</h5>
            <h2><?= $jumlah_kamar ?></h2>
            <p class="role-tag">Data semua kamar</p>
            <a href="admin_kamar.php" class="btn btn-dark btn-sm mt-2">Kelola Kamar</a>
          </div>
        </div>
      </div>

    <?php elseif ($role === 'admin_reservasi'): ?>
      <div class="col-md-4">
        <div class="card bg-success text-white">
          <div class="card-body">
            <h5 class="card-title">📅 Total Reservasi</h5>
            <h2><?= $jumlah_reservasi ?></h2>
            <p class="role-tag">Semua data reservasi</p>
            <a href="admin_reservasi.php" class="btn btn-light btn-sm mt-2">Kelola Reservasi</a>
          </div>
        </div>
      </div>

    <?php else: ?>
      <div class="col-12 text-center">
        <h4>Selamat datang di sistem reservasi hotel!</h4>
        <p class="text-muted">Silakan login sebagai admin untuk mengakses fitur manajemen.</p>
      </div>
    <?php endif; ?>

  </div>
</div>

</body>
</html>