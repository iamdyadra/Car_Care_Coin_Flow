<?php
require_once 'config/layanan.php';
include 'includes/header.php';
?>

<div class="min-h-screen bg-slate-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center space-x-4 mb-8">
            <a href="index.php" class="inline-flex items-center text-slate-600 hover:text-slate-900 transition-colors">
                <i data-lucide="arrow-left" class="mr-2 h-4 w-4"></i>
                Kembali
            </a>
            <div>
                <h1 class="text-4xl font-bold text-slate-900">Reservasi Service Mobil</h1>
                <p class="text-slate-500 text-lg">Lengkapi form untuk membuat reservasi</p>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="flex items-center justify-between mb-8" id="progress-steps">
            <!-- Populated by JS -->
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center space-x-2 mb-1">
                    <i data-lucide="car" class="h-5 w-5 text-blue-600"></i>
                    <h2 class="text-xl font-bold text-slate-900" id="step-title">Pilih Jenis Service</h2>
                </div>
                <p class="text-slate-500" id="step-desc">Pilih jenis layanan service yang Anda butuhkan</p>
            </div>
            
            <div class="p-6">
                <form id="booking-form" onsubmit="return false;">
                    
                    <!-- Step 1: Services -->
                    <div id="step-1" class="step-content">
                        <div class="grid gap-4">
                            <!-- Populated by JS -->
                        </div>
                    </div>

                    <!-- Step 2: Vehicle & Contact -->
                    <div id="step-2" class="step-content hidden grid md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg border-b pb-2">Informasi Kontak</h3>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                                <input type="tel" name="phone" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                                <input type="email" name="email" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                        </div>
                        <div class="space-y-4">
                            <h3 class="font-semibold text-lg border-b pb-2">Informasi Kendaraan</h3>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Merek Mobil</label>
                                <input type="text" name="carBrand" placeholder="Toyota, Honda, dll" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Model</label>
                                <input type="text" name="carModel" placeholder="Avanza, Civic, dll" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tahun</label>
                                    <input type="number" name="carYear" placeholder="2020" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Polisi</label>
                                    <input type="text" name="licensePlate" placeholder="B 1234 ABC" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                             <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                             <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"></textarea>
                        </div>
                    </div>

                    <!-- Step 3: Schedule & Payment -->
                    <div id="step-3" class="step-content hidden space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Tanggal</label>
                                <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>" class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Waktu</label>
                                <select name="time" required class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">Pilih jam service</option>
                                    <?php foreach (JAM_SERVIS as $jam): ?>
                                    <option value="<?php echo $jam; ?>"><?php echo $jam; ?> WIB</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-3">Metode Pembayaran</label>
                            <div class="grid grid-cols-2 gap-4">
                                <!-- Populated by JS -->
                                <div id="payment-methods" class="contents"></div>
                            </div>
                             <input type="hidden" name="paymentMethod" id="paymentMethodInput" required>
                        </div>

                        <!-- Summary -->
                        <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                             <h3 class="font-semibold text-lg mb-3">Ringkasan Reservasi</h3>
                             <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Service:</span>
                                    <span class="font-medium" id="summary-service">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Kendaraan:</span>
                                    <span class="font-medium" id="summary-vehicle">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Jadwal:</span>
                                    <span class="font-medium" id="summary-schedule">-</span>
                                </div>
                                <div class="border-t pt-2 mt-2">
                                    <div class="flex justify-between text-lg font-bold">
                                        <span class="text-slate-900">Total:</span>
                                        <span class="text-blue-600" id="summary-price">-</span>
                                    </div>
                                </div>
                             </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-between pt-6 border-t mt-6">
                        <button type="button" id="btn-back" class="px-4 py-2 border border-slate-300 text-slate-700 font-medium rounded-md hover:bg-slate-50 transition-colors">
                            Kembali
                        </button>
                        <button type="button" id="btn-next" class="px-6 py-2 bg-amber-600 text-white font-medium rounded-md hover:bg-amber-700 transition-colors shadow-sm">
                            Selanjutnya
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Data
    const services = <?php echo json_encode(array_map(function ($id, $l) {
        return [
            'id' => $id,
            'name' => $l['nama'],
            'price' => number_format($l['harga'], 0, ',', '.'),
            'duration' => $l['durasi'],
            'description' => $l['keterangan'],
        ];
    }, array_keys(LAYANAN), LAYANAN), JSON_HEX_TAG); ?>;

    const paymentMethods = [
        { id: "bitcoin", name: "Bitcoin (BTC)", color: "text-amber-500", icon: "bitcoin" },
        { id: "ethereum", name: "Ethereum (ETH)", color: "text-slate-800", icon: "circle" }, // Lucide doesn't have exact ETH, using circle/custom
        { id: "binance", name: "Binance Coin (BNB)", color: "text-yellow-500", icon: "hexagon" },
        { id: "bank", name: "Transfer Bank", color: "text-slate-600", icon: "credit-card" }
    ];

    // State
    let currentStep = 1;
    let selectedServiceId = "";

    // DOM Elements
    const form = document.getElementById('booking-form');
    const step1Container = document.querySelector('#step-1 .grid');
    const paymentContainer = document.getElementById('payment-methods');
    const btnNext = document.getElementById('btn-next');
    const btnBack = document.getElementById('btn-back');
    const paymentInput = document.getElementById('paymentMethodInput');

    // Init
    function init() {
        renderServices();
        renderPaymentMethods();
        updateUI();
        
        btnNext.addEventListener('click', handleNext);
        btnBack.addEventListener('click', handleBack);
        
        // Input listeners for summary updates
        form.addEventListener('change', updateSummary);
        form.addEventListener('input', updateSummary);
        form.elements.date.addEventListener('change', perbaruiJam);
    }

    // Matikan jam yang sudah penuh atau sudah lewat pada tanggal yang dipilih.
    async function perbaruiJam() {
        const tanggal = form.elements.date.value;
        const pilihan = form.elements.time;
        if (!tanggal) return;
        let tersedia;
        try {
            const respons = await fetch('jadwal.php?date=' + encodeURIComponent(tanggal));
            if (!respons.ok) return;
            tersedia = (await respons.json()).tersedia;
        } catch (e) {
            return; // server tetap memeriksa jadwal saat reservasi dikirim
        }
        if (form.elements.date.value !== tanggal) return;
        for (const opsi of pilihan.options) {
            if (!opsi.value) continue;
            opsi.disabled = !tersedia.includes(opsi.value);
            opsi.text = opsi.value + ' WIB' + (opsi.disabled ? ' (tidak tersedia)' : '');
        }
        if (pilihan.selectedOptions[0].disabled) pilihan.value = '';
        updateSummary();
    }

    function renderServices() {
        step1Container.innerHTML = services.map(s => `
            <div class="service-card cursor-pointer border rounded-lg p-6 hover:shadow-md transition-all ${selectedServiceId === s.id ? 'ring-2 ring-blue-600 bg-blue-50' : 'border-slate-200'}"
                 onclick="selectService('${s.id}')">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-semibold text-lg text-slate-900">${s.name}</h3>
                        <p class="text-slate-500 text-sm mt-1">${s.description}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xl font-bold text-blue-600">Rp ${s.price}</div>
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-slate-100 text-slate-600 mt-1">
                            <i data-lucide="clock" class="mr-1 h-3 w-3"></i> ${s.duration}
                        </span>
                    </div>
                </div>
            </div>
        `).join('');
        lucide.createIcons();
    }

    function renderPaymentMethods() {
        paymentContainer.innerHTML = paymentMethods.map(p => `
            <div class="payment-card cursor-pointer border rounded-lg p-4 flex items-center space-x-3 hover:shadow-md transition-all"
                 onclick="selectPayment('${p.id}', this)">
                <i data-lucide="${p.icon}" class="h-5 w-5 ${p.color}"></i>
                <span class="font-medium text-slate-900">${p.name}</span>
            </div>
        `).join('');
        lucide.createIcons();
    }

    window.selectService = (id) => {
        selectedServiceId = id;
        renderServices();
        updateSummary();
    };

    window.selectPayment = (id, el) => {
        paymentInput.value = id;
        document.querySelectorAll('.payment-card').forEach(c => {
            c.classList.remove('ring-2', 'ring-blue-600', 'bg-blue-50');
            c.classList.add('border-slate-200');
        });
        el.classList.remove('border-slate-200');
        el.classList.add('ring-2', 'ring-blue-600', 'bg-blue-50');
        updateSummary();
    };

    function updateUI() {
        // Steps Visual
        const steps = [
            { num: 1, title: "Pilih Service" },
            { num: 2, title: "Data Kendaraan" },
            { num: 3, title: "Jadwal & Pembayaran" }
        ];
        
        document.getElementById('progress-steps').innerHTML = steps.map((s, i) => `
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full flex items-center justify-center font-semibold text-sm ${currentStep >= s.num ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500'}">
                    ${s.num}
                </div>
                <span class="ml-2 font-medium text-sm hidden sm:block ${currentStep >= s.num ? 'text-slate-900' : 'text-slate-500'}">
                    ${s.title}
                </span>
                ${i < 2 ? `<div class="w-12 h-0.5 mx-2 ${currentStep > s.num ? 'bg-blue-600' : 'bg-slate-200'}"></div>` : ''}
            </div>
        `).join('');

        // Step Content Visibility
        document.querySelectorAll('.step-content').forEach((el, idx) => {
            if (idx + 1 === currentStep) el.classList.remove('hidden');
            else el.classList.add('hidden');
        });

        // Headers
        const titles = ["Pilih Jenis Service", "Informasi Kendaraan", "Jadwal & Pembayaran"];
        const descs = ["Pilih jenis layanan service yang Anda butuhkan", "Masukkan detail kendaraan dan informasi kontak", "Tentukan jadwal dan pilih metode pembayaran"];
        document.getElementById('step-title').innerText = titles[currentStep-1];
        document.getElementById('step-desc').innerText = descs[currentStep-1];

        // Buttons
        btnBack.innerText = currentStep === 1 ? "Batal" : "Sebelumnya";
        btnNext.innerText = currentStep === 3 ? "Konfirmasi Reservasi" : "Selanjutnya";
        
        // Validation for Next Button opacity/disabled state is tricky without full validation logic, 
        // but we'll handle validation in handleNext
    }

    function updateSummary() {
        const service = services.find(s => s.id === selectedServiceId);
        if (service) {
            document.getElementById('summary-service').innerText = service.name;
            document.getElementById('summary-price').innerText = "Rp " + service.price;
        }
        
        const fd = new FormData(form);
        const car = `${fd.get('carBrand') || ''} ${fd.get('carModel') || ''} ${fd.get('carYear') ? '('+fd.get('carYear')+')' : ''}`;
        document.getElementById('summary-vehicle').innerText = car.trim() || '-';
        
        const date = fd.get('date');
        const time = fd.get('time');
        document.getElementById('summary-schedule').innerText = date && time ? `${date}, ${time}` : '-';
    }

    function validateStep() {
        if (currentStep === 1) {
            if (!selectedServiceId) {
                alert("Silakan pilih jenis service terlebih dahulu.");
                return false;
            }
        } else if (currentStep === 2) {
            const required = ['name', 'phone', 'carBrand', 'carModel', 'carYear', 'licensePlate'];
            const fd = new FormData(form);
            for (let f of required) {
                if (!fd.get(f)) {
                    alert("Mohon lengkapi semua data wajib.");
                    return false;
                }
            }
        } else if (currentStep === 3) {
            const fd = new FormData(form);
            if (!fd.get('date') || !fd.get('time') || !fd.get('paymentMethod')) {
                alert("Mohon lengkapi jadwal dan metode pembayaran.");
                return false;
            }
        }
        return true;
    }

    async function handleNext() {
        if (!validateStep()) return;

        if (currentStep < 3) {
            currentStep++;
            updateUI();
            window.scrollTo(0, 0);
        } else {
            // Submit
            const fd = new FormData(form);
            fd.append('serviceId', selectedServiceId);
            const data = Object.fromEntries(fd.entries());
            
            btnNext.innerText = "Memproses...";
            btnNext.disabled = true;

            try {
                const response = await fetch('submit_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    alert(`Reservasi Berhasil! ID Reservasi Anda: ${result.reservationId}`);
                    window.location.href = `payment.php?id=${result.reservationId}`;
                } else {
                    alert("Gagal membuat reservasi: " + result.message);
                    perbaruiJam();
                    btnNext.innerText = "Konfirmasi Reservasi";
                    btnNext.disabled = false;
                }
            } catch (e) {
                console.error(e);
                alert("Terjadi kesalahan sistem.");
                btnNext.innerText = "Konfirmasi Reservasi";
                btnNext.disabled = false;
            }
        }
    }

    function handleBack() {
        if (currentStep > 1) {
            currentStep--;
            updateUI();
        } else {
            window.location.href = 'index.php';
        }
    }

    init();
</script>

<?php include 'includes/footer.php'; ?>
