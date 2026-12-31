<?php
session_start();
require_once 'includes/csrf.php';
if (isset($_SESSION['user_id'])) {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - CoinCarFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-xl shadow-lg max-w-sm w-full border border-slate-200">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-600 rounded-lg shadow-sm mb-4">
                <i data-lucide="lock" class="h-6 w-6 text-white"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Admin Login</h1>
            <p class="text-slate-500 text-sm">Masuk untuk mengelola reservasi</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-6 flex items-center">
                <i data-lucide="alert-circle" class="h-4 w-4 mr-2"></i>
                <?php echo $_GET['error'] === 'tunggu' ? 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.' : 'Username atau password salah!'; ?>
            </div>
        <?php endif; ?>

        <form action="auth_process.php" method="POST" class="space-y-4">
            <?php echo csrfField(); ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <div class="relative">
                    <i data-lucide="user" class="absolute left-3 top-2.5 h-5 w-5 text-slate-400"></i>
                    <input type="text" name="username" required 
                           class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="Masukkan username">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <i data-lucide="key" class="absolute left-3 top-2.5 h-5 w-5 text-slate-400"></i>
                    <input type="password" name="password" required 
                           class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition-colors shadow-sm flex items-center justify-center">
                Masuk <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="index.php" class="text-slate-500 hover:text-slate-700 text-sm font-medium inline-flex items-center">
                <i data-lucide="arrow-left" class="mr-1 h-3 w-3"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
