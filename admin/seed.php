<?php
require_once __DIR__ . '/../config/database.php';

$username = 'admin';
$password = 'admin123';
$nama = 'Administrator';

$cek = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
$cek->execute([$username]);

if ($cek->fetch()) {
    echo "Akun admin sudah ada. Tidak ada perubahan.\n";
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO admin (username, password, nama) VALUES (?, ?, ?)");
$stmt->execute([$username, $hash, $nama]);

echo "Akun admin dibuat.\n";
echo "Username: $username\n";
echo "Password: $password\n";
echo "Segera ganti password setelah login.\n";
