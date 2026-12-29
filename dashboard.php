<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
require_once "koneksi.php";
$total = 0;
$q = $conn->query("SELECT COUNT(*) AS total FROM article");
if ($q) {
    $total = (int)($q->fetch_assoc()["total"] ?? 0);
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin | My Daily Journal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
<style>
body{background:#060812;color:#e8f4ff;font-family:system-ui,sans-serif}
.navbar,.panel{background:rgba(14,20,42,.9);border:1px solid rgba(34,228,255,.25);border-radius:18px}
.panel{padding:28px;box-shadow:0 0 28px rgba(34,228,255,.12)}
.text-cyan{color:#22e4ff}
.btn-cyber{background:linear-gradient(100deg,#22e4ff,#7a5cff,#ff2bd6);border:0;color:#06101b;font-weight:700}
</style>
</head>
<body>
<nav class="navbar navbar-dark mx-3 mt-3 px-3">
  <a class="navbar-brand text-cyan fw-bold" href="admin.php">My Daily Journal | Admin</a>
  <div class="d-flex gap-2 align-items-center">
    <span class="small">Halo, <?= htmlspecialchars($_SESSION["username"]) ?></span>
    <a class="btn btn-outline-info btn-sm" href="index.php" target="_blank">Lihat Website</a>
    <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
  </div>
</nav>
<main class="container py-5">
  <h1 class="mb-2">Dashboard</h1>
  <p class="text-secondary mb-4">Kelola artikel My Daily Journal.</p>
  <div class="row g-4">
    <div class="col-md-4"><div class="panel h-100"><div class="text-cyan fs-1"><i class="bi bi-journal-text"></i></div><div class="text-secondary">Total Artikel</div><div class="display-5 fw-bold"><?= $total ?></div></div></div>
    <div class="col-md-4"><div class="panel h-100"><div class="text-cyan fs-1"><i class="bi bi-pencil-square"></i></div><h5>Kelola Artikel</h5><p class="text-secondary">Tambah, edit, dan hapus artikel.</p><a class="btn btn-cyber" href="article.php">Buka Artikel</a></div></div>
    <div class="col-md-4"><div class="panel h-100"><div class="text-cyan fs-1"><i class="bi bi-house"></i></div><h5>Halaman Pengunjung</h5><p class="text-secondary">Lihat tampilan website publik.</p><a class="btn btn-outline-info" href="index.php" target="_blank">Buka Beranda</a></div></div>
  </div>
</main>
</body></html>
