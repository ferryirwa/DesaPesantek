<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM potensi WHERE id = ?");
    $stmt->execute([(int)$_GET['hapus']]);
    header('Location: potensi.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $kategori = trim($_POST['kategori'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $foto = trim($_POST['foto'] ?? '') ?: null;
    $urutan = (int)($_POST['urutan'] ?? 0);

    if ($kategori !== '' && $judul !== '') {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE potensi SET kategori=?, judul=?, deskripsi=?, foto=?, urutan=? WHERE id=?");
            $stmt->execute([$kategori, $judul, $deskripsi, $foto, $urutan, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO potensi (kategori, judul, deskripsi, foto, urutan) VALUES (?,?,?,?,?)");
            $stmt->execute([$kategori, $judul, $deskripsi, $foto, $urutan]);
        }
    }
    header('Location: potensi.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM potensi WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$rows = getList($pdo, 'potensi');
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Kelola Potensi</title>
<link rel="stylesheet" href="../assets/style.css"></head>
<body>
<nav style="display:flex;gap:16px;padding:14px 20px;background:#211535;color:#fff;flex-wrap:wrap">
  <a href="dashboard.php" style="color:#fff;text-decoration:none">Dashboard</a>
  <a href="potensi.php" style="color:#fff;text-decoration:none">Potensi</a>
  <a href="logout.php" style="color:#fff;text-decoration:none;margin-left:auto">Logout</a>
</nav>
<div style="max-width:960px;margin:40px auto;padding:0 20px">
  <h1>Kelola Potensi Desa</h1>

  <form method="post" style="display:grid;gap:12px;margin-bottom:40px;padding:20px;border:1px solid #ddd;border-radius:12px">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
    <label>Kategori<input name="kategori" value="<?= e($edit['kategori'] ?? '') ?>" required style="width:100%;padding:8px"></label>
    <label>Judul<input name="judul" value="<?= e($edit['judul'] ?? '') ?>" required style="width:100%;padding:8px"></label>
    <label>Deskripsi<textarea name="deskripsi" rows="3" style="width:100%;padding:8px"><?= e($edit['deskripsi'] ?? '') ?></textarea></label>
    <label>Nama file foto (di folder foto/)<input name="foto" value="<?= e($edit['foto'] ?? '') ?>" style="width:100%;padding:8px"></label>
    <label>Urutan<input type="number" name="urutan" value="<?= e($edit['urutan'] ?? 0) ?>" style="width:100%;padding:8px"></label>
    <button type="submit" style="padding:10px 20px;border:0;border-radius:8px;background:#D44A1C;color:#fff;font-weight:700;cursor:pointer"><?= $edit ? 'Update' : 'Tambah' ?></button>
  </form>

  <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse">
    <tr style="background:#f4f4f4"><th>Urutan</th><th>Kategori</th><th>Judul</th><th>Deskripsi</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['urutan']) ?></td>
      <td><?= e($r['kategori']) ?></td>
      <td><?= e($r['judul']) ?></td>
      <td><?= e($r['deskripsi']) ?></td>
      <td>
        <a href="?edit=<?= $r['id'] ?>">Edit</a> |
        <a href="?hapus=<?= $r['id'] ?>" onclick="return confirm('Hapus potensi ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
