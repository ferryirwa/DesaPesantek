<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM aparatur WHERE id = ?");
    $stmt->execute([(int)$_GET['hapus']]);
    header('Location: aparatur.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $kategori = $_POST['kategori'] ?? 'perangkat';
    $foto = trim($_POST['foto'] ?? '') ?: null;
    $urutan = (int)($_POST['urutan'] ?? 0);

    if ($nama !== '' && $jabatan !== '' && in_array($kategori, ['kades','perangkat','dusun','bpd'])) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE aparatur SET nama=?, jabatan=?, kategori=?, foto=?, urutan=? WHERE id=?");
            $stmt->execute([$nama, $jabatan, $kategori, $foto, $urutan, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO aparatur (nama, jabatan, kategori, foto, urutan) VALUES (?,?,?,?,?)");
            $stmt->execute([$nama, $jabatan, $kategori, $foto, $urutan]);
        }
    }
    header('Location: aparatur.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM aparatur WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$rows = getList($pdo, 'aparatur');
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Kelola Aparatur</title>
<link rel="stylesheet" href="../assets/style.css"></head>
<body>
<nav style="display:flex;gap:16px;padding:14px 20px;background:#211535;color:#fff;flex-wrap:wrap">
  <a href="dashboard.php" style="color:#fff;text-decoration:none">Dashboard</a>
  <a href="aparatur.php" style="color:#fff;text-decoration:none">Aparatur</a>
  <a href="logout.php" style="color:#fff;text-decoration:none;margin-left:auto">Logout</a>
</nav>
<div style="max-width:960px;margin:40px auto;padding:0 20px">
  <h1>Kelola Aparatur</h1>

  <form method="post" style="display:grid;gap:12px;margin-bottom:40px;padding:20px;border:1px solid #ddd;border-radius:12px">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
    <label>Nama<input name="nama" value="<?= e($edit['nama'] ?? '') ?>" required style="width:100%;padding:8px"></label>
    <label>Jabatan<input name="jabatan" value="<?= e($edit['jabatan'] ?? '') ?>" required style="width:100%;padding:8px"></label>
    <label>Kategori
      <select name="kategori" style="width:100%;padding:8px">
        <?php foreach (['kades'=>'Kades','perangkat'=>'Perangkat','dusun'=>'Kepala Dusun','bpd'=>'BPD'] as $v=>$l): ?>
          <option value="<?= $v ?>" <?= ($edit['kategori'] ?? '') === $v ? 'selected' : '' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Nama file foto<input name="foto" value="<?= e($edit['foto'] ?? '') ?>" style="width:100%;padding:8px"></label>
    <label>Urutan<input type="number" name="urutan" value="<?= e($edit['urutan'] ?? 0) ?>" style="width:100%;padding:8px"></label>
    <button type="submit" style="padding:10px 20px;border:0;border-radius:8px;background:#D44A1C;color:#fff;font-weight:700;cursor:pointer"><?= $edit ? 'Update' : 'Tambah' ?></button>
  </form>

  <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse">
    <tr style="background:#f4f4f4"><th>Urutan</th><th>Kategori</th><th>Nama</th><th>Jabatan</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['urutan']) ?></td>
      <td><?= e($r['kategori']) ?></td>
      <td><?= e($r['nama']) ?></td>
      <td><?= e($r['jabatan']) ?></td>
      <td>
        <a href="?edit=<?= $r['id'] ?>">Edit</a> |
        <a href="?hapus=<?= $r['id'] ?>" onclick="return confirm('Hapus aparatur ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
