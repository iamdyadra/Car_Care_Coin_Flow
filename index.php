<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative text-white py-24 overflow-hidden bg-slate-900">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-20"
         style="background-image: url('assets/hero-automotive.jpg')">
    </div>
    <!-- Simple gradient overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-transparent"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center md:text-left">
            <span class="inline-block mb-6 bg-amber-600/90 text-white border-0 px-4 py-2 font-medium rounded-full text-sm backdrop-blur-sm">
                CoinCarFlow & Service Bekasi
            </span>
            <h1 class="text-5xl lg:text-7xl font-bold mb-6 leading-tight tracking-tight">
                Service Mobil
                <br />
                <span class="text-amber-500">Berkualitas Premium</span>
            </h1>
            <p class="text-xl mb-8 max-w-2xl opacity-90 leading-relaxed text-slate-200">
                Bengkel terpercaya dengan teknologi modern, layanan profesional, 
                dan sistem pembayaran cryptocurrency yang aman untuk kemudahan Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <a href="booking.php" class="inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white bg-amber-600 rounded-lg hover:bg-amber-700 transition-all shadow-lg hover:shadow-amber-600/20 group">
                    <i data-lucide="calendar" class="mr-3 h-5 w-5 group-hover:scale-110 transition-transform"></i>
                    Reservasi Sekarang
                </a>
                <a href="payment.php" class="inline-flex items-center justify-center px-8 py-4 text-lg font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-all shadow-lg hover:shadow-blue-600/20">
                    <i data-lucide="check-circle" class="mr-3 h-5 w-5"></i>
                    Cek Status Pembayaran
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-6 text-slate-900">Layanan Service Profesional</h2>
            <p class="text-slate-600 max-w-2xl mx-auto text-lg leading-relaxed">
                Layanan perawatan kendaraan berkualitas tinggi dengan teknisi bersertifikat 
                dan peralatan modern untuk hasil optimal.
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-100 p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <i data-lucide="wrench" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Perawatan Rutin</h3>
                </div>
                <p class="text-slate-600 mb-6 min-h-[50px]">Ganti oli, filter, dan pemeriksaan menyeluruh untuk menjaga performa mobil Anda.</p>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-2xl font-bold text-blue-600">Rp 150,000</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                        <i data-lucide="clock" class="mr-1 h-3 w-3"></i> 1-2 jam
                    </span>
                </div>
                <a href="booking.php" class="block w-full text-center py-3 px-4 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-medium transition-colors">
                    Pilih Service <i data-lucide="arrow-right" class="inline-block ml-1 h-4 w-4"></i>
                </a>
            </div>

            <!-- Service 2 -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-100 p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300 relative overflow-hidden">
                <div class="absolute top-0 right-0 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">Popular</div>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <i data-lucide="car" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Service Berkala</h3>
                </div>
                <p class="text-slate-600 mb-6 min-h-[50px]">Pemeriksaan komprehensif sesuai kilometer termasuk rem, transmisi, dan mesin.</p>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-2xl font-bold text-blue-600">Rp 350,000</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                        <i data-lucide="clock" class="mr-1 h-3 w-3"></i> 2-4 jam
                    </span>
                </div>
                <a href="booking.php" class="block w-full text-center py-3 px-4 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-medium transition-colors">
                    Pilih Service <i data-lucide="arrow-right" class="inline-block ml-1 h-4 w-4"></i>
                </a>
            </div>

            <!-- Service 3 -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-100 p-6 hover:shadow-xl transition-all hover:-translate-y-1 duration-300">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                        <i data-lucide="shield" class="h-6 w-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Perbaikan Darurat</h3>
                </div>
                <p class="text-slate-600 mb-6 min-h-[50px]">Service kilat untuk masalah urgent dengan prioritas pengerjaan tertinggi.</p>
                <div class="flex justify-between items-center mb-6">
                    <span class="text-2xl font-bold text-blue-600">Rp 200,000+</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                        <i data-lucide="clock" class="mr-1 h-3 w-3"></i> 1-3 jam
                    </span>
                </div>
                <a href="booking.php" class="block w-full text-center py-3 px-4 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-medium transition-colors">
                    Pilih Service <i data-lucide="arrow-right" class="inline-block ml-1 h-4 w-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-6 text-slate-900">
                    Mengapa Memilih <span class="text-blue-600">CoinCarFlow?</span>
                </h2>
                <p class="text-slate-600 mb-8 text-lg">
                    Kami menghadirkan revolusi dalam industri service mobil dengan teknologi 
                    terdepan dan pelayanan premium yang mengutamakan kepuasan pelanggan.
                </p>
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <i data-lucide="check-circle" class="h-5 w-5 text-green-500 flex-shrink-0"></i>
                        <span class="text-slate-700">Reservasi online mudah dan cepat</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="check-circle" class="h-5 w-5 text-green-500 flex-shrink-0"></i>
                        <span class="text-slate-700">Pembayaran cryptocurrency aman</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="check-circle" class="h-5 w-5 text-green-500 flex-shrink-0"></i>
                        <span class="text-slate-700">Teknisi bersertifikat profesional</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="check-circle" class="h-5 w-5 text-green-500 flex-shrink-0"></i>
                        <span class="text-slate-700">Garansi service berkualitas</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i data-lucide="check-circle" class="h-5 w-5 text-green-500 flex-shrink-0"></i>
                        <span class="text-slate-700">Notifikasi real-time status</span>
                    </div>
                </div>
                <a href="booking.php" class="inline-block mt-8 px-8 py-3 bg-amber-600 text-white rounded-lg font-medium hover:bg-amber-700 transition-colors">
                    Mulai Reservasi Sekarang
                </a>
            </div>
            
            <div class="grid grid-cols-2 gap-6">
                <!-- Stat 1 -->
                <div class="p-8 text-center bg-slate-50 rounded-xl hover:shadow-lg transition-shadow border border-slate-100">
                    <div class="text-4xl font-bold text-blue-600 mb-3">1200+</div>
                    <div class="text-slate-600 font-medium">Kendaraan Dilayani</div>
                </div>
                <!-- Stat 2 -->
                <div class="p-8 text-center bg-slate-50 rounded-xl hover:shadow-lg transition-shadow border border-slate-100">
                    <div class="text-4xl font-bold text-blue-600 mb-3">99%</div>
                    <div class="text-slate-600 font-medium">Kepuasan Pelanggan</div>
                </div>
                <!-- Stat 3 -->
                <div class="p-8 text-center bg-slate-50 rounded-xl hover:shadow-lg transition-shadow border border-slate-100">
                    <div class="text-4xl font-bold text-blue-600 mb-3">24/7</div>
                    <div class="text-slate-600 font-medium">Customer Support</div>
                </div>
                <!-- Stat 4 -->
                <div class="p-8 text-center bg-slate-50 rounded-xl hover:shadow-lg transition-shadow border border-slate-100">
                    <div class="flex items-center justify-center space-x-1 text-amber-500 mb-3">
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                        <i data-lucide="star" class="h-6 w-6 fill-current"></i>
                    </div>
                    <div class="text-slate-600 font-medium">Rating Pelayanan</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
