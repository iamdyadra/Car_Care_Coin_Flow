<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoinCarFlow & Service Bekasi</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        border: "hsl(var(--border))",
                        input: "hsl(var(--input))",
                        ring: "hsl(var(--ring))",
                        background: "hsl(var(--background))",
                        foreground: "hsl(var(--foreground))",
                        primary: {
                            DEFAULT: "#2563eb", // blue-600
                            foreground: "#ffffff",
                        },
                        secondary: {
                            DEFAULT: "#f1f5f9", // slate-100
                            foreground: "#0f172a", // slate-900
                        },
                        destructive: {
                            DEFAULT: "hsl(var(--destructive))",
                            foreground: "hsl(var(--destructive-foreground))",
                        },
                        muted: {
                            DEFAULT: "#94a3b8", // slate-400
                            foreground: "#0f172a",
                        },
                        accent: {
                            DEFAULT: "#d97706", // amber-600
                            foreground: "#ffffff",
                        },
                        popover: {
                            DEFAULT: "hsl(var(--popover))",
                            foreground: "hsl(var(--popover-foreground))",
                        },
                        card: {
                            DEFAULT: "#ffffff",
                            foreground: "#0f172a",
                        },
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <!-- Navigation -->
    <nav class="border-b bg-white/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3 cursor-pointer" onclick="window.location.href='index.php'">
                    <div class="flex items-center justify-center w-10 h-10 bg-blue-600 rounded-lg shadow-lg">
                        <i data-lucide="car" class="h-6 w-6 text-white"></i>
                    </div>
                    <div>
                        <div class="font-bold text-xl text-blue-600 tracking-tight">CoinCarFlow</div>
                        <div class="text-xs text-slate-500 font-medium">& Service Bekasi</div>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="index.php" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">
                        Home
                    </a>
                    <a href="admin.php" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors border border-slate-200 rounded-md hover:border-blue-200 hover:bg-blue-50">
                        Admin Dashboard
                    </a>
                    
                    <div class="flex items-center space-x-3 pl-4 border-l border-slate-200">
                         <a href="payment.php" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 text-blue-600 hover:bg-blue-50 border-blue-200">
                            Cek Status Pembayaran
                        </a>
                        <a href="booking.php" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-amber-600 text-white hover:bg-amber-700 h-10 px-4 py-2 shadow-sm">
                            Reservasi Sekarang
                        </a>
                    </div>
                </div>

                <!-- Mobile menu button (simplified) -->
                <div class="md:hidden flex items-center">
                    <button class="mobile-menu-button p-2 rounded-md hover:bg-slate-100">
                        <i data-lucide="menu" class="h-6 w-6 text-slate-600"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu (Hidden by default) -->
        <div class="mobile-menu hidden md:hidden bg-white border-b border-t border-slate-100">
            <a href="index.php" class="block py-3 px-4 text-sm hover:bg-slate-50">Home</a>
            <a href="admin.php" class="block py-3 px-4 text-sm hover:bg-slate-50">Admin Dashboard</a>
            <a href="payment.php" class="block py-3 px-4 text-sm hover:bg-slate-50">Cek Status Pembayaran</a>
            <a href="booking.php" class="block py-3 px-4 text-sm text-amber-600 font-medium hover:bg-slate-50">Reservasi Sekarang</a>
        </div>
    </nav>
    <script>
        // Simple mobile menu toggle
        const btn = document.querySelector('button.mobile-menu-button');
        const menu = document.querySelector('.mobile-menu');
        if(btn) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
        // Initialize Lucide icons
        window.addEventListener('load', function() {
            lucide.createIcons();
        });
    </script>
