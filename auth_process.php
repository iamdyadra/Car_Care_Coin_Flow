<?php
session_start();
require_once 'config/database.php';
require_once 'includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}
cekCsrf();

$db = (new Database())->getConnection();
$ip = $_SERVER['REMOTE_ADDR'];

// Setelah 5 kali gagal dalam 15 menit, alamat IP itu harus menunggu.
$db->exec("DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 15 MINUTE");
$stmt = $db->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip_address = ?");
$stmt->execute([$ip]);
if ($stmt->fetchColumn() >= 5) {
    header('Location: login.php?error=tunggu');
    exit;
}

$stmt = $db->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$_POST['username'] ?? '']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
    $db->prepare("DELETE FROM login_attempts WHERE ip_address = ?")->execute([$ip]);
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: admin.php');
} else {
    $db->prepare("INSERT INTO login_attempts (ip_address) VALUES (?)")->execute([$ip]);
    header('Location: login.php?error=1');
}
exit;
