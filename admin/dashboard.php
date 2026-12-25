<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$counts = [
    'potensi'  => $pdo->query("SELECT COUNT(*) FROM potensi")->fetchColumn(),
    'aparatur' => $pdo->query("SELECT COUNT(*) FROM aparatur")->fetchColumn(),
    'layanan'  => $pdo->query("SELECT COUNT(*) FROM layanan")->fetchColumn(),
    'portal'   => $pdo->query("SELECT COUNT(*) FROM portal_menu")->fetchColumn(),
    'pesan'    => $pdo->query("SELECT COUNT(*) FROM pesan")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin - Desa Pesantek</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav style="display:flex;gap:16px;align-items:center;padding:14px 20px;background:#211535;color:#fff;flex-wrap:wrap">
  <strong>Admin Desa Pesantek</strong>
  <a href="dashboard.php" style="color:#fff;text-decoration:none">Dashboard</a>
  <a href="profil.php" style="color:#fff;text-decoration:none">Profil</a>
  <a href="potensi.php" style="color:#fff;text-decoration:none">Potensi</a>
  <a href="aparatur.php" style="color:#fff;text-decoration:none">Aparatur</a>
  <a href="layanan.php" style="color:#fff;text-decoration:none">Layanan</a>
  <a href="kontak.php" style="color:#fff;text-decoration:none">Kontak</a>
  <a href="portal.php" style="color:#fff;text-decoration:none">Portal</a>
  <a href="logout.php" style="color:#fff;text-decoration:none;margin-left:auto">Logout</a>
</nav>
<div style="max-width:960px;margin:40px auto;padding:0 20px">
  <h1>Dashboard</h1>
  <p>Halo, <?= e($_SESSION['admin_nama'] ?? 'Admin') ?>.</p>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-top:24px">
    <div style="padding:20px;border:1px solid #ddd;border-radius:12px"><small>Potensi</small><h2 style="margin:8px 0 0"><?= $counts['potensi'] ?></h2></div>
    <div style="padding:20px;border:1px solid #ddd;border-radius:12px"><small>Aparatur</small><h2 style="margin:8px 0 0"><?= $counts['aparatur'] ?></h2></div>
    <div style="padding:20px;border:1px solid #ddd;border-radius:12px"><small>Layanan</small><h2 style="margin:8px 0 0"><?= $counts['layanan'] ?></h2></div>
    <div style="padding:20px;border:1px solid #ddd;border-radius:12px"><small>Menu Portal</small><h2 style="margin:8px 0 0"><?= $counts['portal'] ?></h2></div>
    <div style="padding:20px;border:1px solid #ddd;border-radius:12px"><small>Pesan Masuk</small><h2 style="margin:8px 0 0"><?= $counts['pesan'] ?></h2></div>
  </div>
</div>
</body>
</html>
