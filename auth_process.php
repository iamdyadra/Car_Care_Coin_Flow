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
$stmt = $db->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$_POST['username'] ?? '']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: admin.php');
} else {
    header('Location: login.php?error=1');
}
exit;
