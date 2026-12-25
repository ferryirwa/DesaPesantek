<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - Desa Pesantek</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div style="max-width:420px;margin:80px auto;padding:32px;background:#fff;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.08)">
  <h2 style="margin-top:0">Login Admin</h2>
  <?php if ($error): ?>
    <p style="color:#D44A1C;font-weight:600"><?= e($error) ?></p>
  <?php endif; ?>
  <form method="post" style="display:grid;gap:16px">
    <label>Username
      <input name="username" required autocomplete="username" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:8px">
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:8px">
    </label>
    <button type="submit" style="padding:12px;border:0;border-radius:8px;background:#D44A1C;color:#fff;font-weight:700;cursor:pointer">Masuk</button>
  </form>
</div>
</body>
</html>
