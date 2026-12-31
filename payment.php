<?php 
include 'includes/header.php'; 
require_once 'config/database.php';
require_once 'config/layanan.php';

// Search Logic
$searchId = is_string($_GET['id'] ?? null) ? trim($_GET['id']) : '';
$reservation = null;

if ($searchId) {
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("SELECT * FROM reservations WHERE reservation_code = ? LIMIT 1");
    $stmt->execute([$searchId]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!-- QR Code Lib -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div class="min-h-screen bg-slate-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center space-x-4 mb-8">
            <a href="index.php" class="inline-flex items-center text-slate-600 hover:text-slate-900 transition-colors">
                <i data-lucide="arrow-left" class="mr-2 h-4 w-4"></i>
                Kembali
            </a>
            <div>
                <h1 class="text-4xl font-bold text-slate-900">Status Pembayaran</h1>
                <p class="text-slate-500 text-lg">Cek status pembayaran dan reservasi Anda</p>
            </div>
        </div>

        <!-- Search Box -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-100 mb-8 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center space-x-2">
                    <i data-lucide="search" class="h-5 w-5 text-blue-600"></i>
                    <h2 class="text-lg font-bold text-slate-900">Cari Reservasi</h2>
                </div>
                <p class="text-slate-500 text-sm">Masukkan ID reservasi untuk melihat status pembayaran</p>
            </div>
            <div class="p-6">
                <form action="payment.php" method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <label for="search" class="sr-only">ID Reservasi</label>
                        <input type="text" name="id" id="search" placeholder="Contoh: RSV-XXXXX" 
                               value="<?php echo htmlspecialchars($searchId); ?>"
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                    <button type="submit" class="px-6 py-2 bg-amber-600 text-white font-medium rounded-lg hover:bg-amber-700 transition-colors shadow-sm flex items-center">
                        <i data-lucide="search" class="mr-2 h-4 w-4"></i>
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <?php if ($searchId && !$reservation): ?>
            <div class="bg-white rounded-xl shadow-lg border border-slate-100 p-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 rounded-full mb-4">
                    <i data-lucide="alert-circle" class="h-8 w-8 text-slate-400"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Reservasi Tidak Ditemukan</h3>
                <p class="text-slate-500 mb-6">ID reservasi "<?php echo htmlspecialchars($searchId); ?>" tidak ditemukan dalam sistem.</p>
                <a href="payment.php" class="text-blue-600 font-medium hover:underline">Coba cari yang lain</a>
            </div>
        <?php elseif ($reservation): ?>
            <!-- Result -->
            <div class="space-y-6">
                <!-- Status Overview -->
                <div class="bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between flex-wrap gap-4">
                        <h2 class="text-xl font-bold text-slate-900">Reservasi <?php echo htmlspecialchars($reservation['reservation_code']); ?></h2>
                        <?php 
                            $badgeClass = 'bg-slate-100 text-slate-800';
                            $statusText = 'Menunggu Pembayaran';
                            $statusIcon = 'clock';
                            if ($reservation['status'] === 'confirmed') {
                                $badgeClass = 'bg-blue-50 text-blue-700 border border-blue-200';
                                $statusText = 'Pembayaran Dikonfirmasi';
                                $statusIcon = 'check-circle';
                            } elseif ($reservation['status'] === 'completed') {
                                $badgeClass = 'bg-green-50 text-green-700 border border-green-200';
                                $statusText = 'Selesai';
                                $statusIcon = 'check-circle';
                            } elseif ($reservation['status'] === 'cancelled') {
                                $badgeClass = 'bg-red-50 text-red-700 border border-red-200';
                                $statusText = 'Dibatalkan';
                                $statusIcon = 'x-circle';
                            }
                        ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $badgeClass; ?>">
                            <i data-lucide="<?php echo $statusIcon; ?>" class="mr-2 h-4 w-4"></i>
                            <?php echo $statusText; ?>
                        </span>
                    </div>
                    
                    <div class="p-6 grid md:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <h3 class="font-bold text-lg text-slate-900">Detail Reservasi</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Pelanggan</span>
                                    <span class="font-medium text-slate-900"><?php echo htmlspecialchars($reservation['customer_name']); ?></span>
                                </div>
                                <div class="flex justify-between border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Kendaraan</span>
                                    <span class="font-medium text-slate-900"><?php echo htmlspecialchars($reservation['vehicle_brand'] . ' ' . $reservation['vehicle_model']); ?></span>
                                </div>
                                <div class="flex justify-between border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Layanan</span>
                                    <span class="font-medium text-slate-900"><?php echo htmlspecialchars($reservation['service_type']); ?></span>
                                </div>
                                <div class="flex justify-between border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Jadwal</span>
                                    <span class="font-medium text-slate-900">
                                        <?php echo htmlspecialchars($reservation['schedule_date'] . ' - ' . substr($reservation['schedule_time'], 0, 5)); ?> WIB
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="font-bold text-lg text-slate-900">Detail Pembayaran</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Total Tagihan</span>
                                    <span class="font-bold text-lg text-blue-600">Rp <?php echo number_format($reservation['service_price'], 0, ',', '.'); ?></span>
                                </div>
                                <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Metode</span>
                                    <span class="font-medium capitalize flex items-center gap-2">
                                        <?php if(isset(KRIPTO[$reservation['payment_method']])): ?>
                                            <i data-lucide="coins" class="h-4 w-4 text-amber-500"></i>
                                        <?php else: ?>
                                            <i data-lucide="credit-card" class="h-4 w-4 text-slate-500"></i>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($reservation['payment_method']); ?>
                                    </span>
                                </div>
                                <?php if($reservation['crypto_amount']): ?>
                                <div class="flex justify-between border-b border-slate-50 pb-2">
                                    <span class="text-slate-500">Jumlah Crypto</span>
                                    <span class="font-mono font-medium text-slate-900 bg-slate-100 px-2 rounded">
                                        <?php echo htmlspecialchars($reservation['crypto_amount']); ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Crypto Payment Detail -->
                <?php if (isset(KRIPTO[$reservation['payment_method']]) && $reservation['status'] === 'pending'): ?>
                <div class="bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900">Instruksi Pembayaran</h2>
                        <p class="text-slate-500 text-sm">Simulasi pembayaran kripto</p>
                    </div>
                    <div class="p-6">
                        <div class="grid md:grid-cols-2 gap-8 items-center">
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-slate-500 mb-1">Wallet Address</label>
                                    <div class="flex gap-2">
                                        <code class="flex-1 p-3 bg-slate-50 text-slate-800 text-sm rounded-lg border border-slate-200 font-mono break-all" id="wallet-address">
                                            <?php echo htmlspecialchars($reservation['wallet_address']); ?>
                                        </code>
                                        <button onclick="copyToClipboard('wallet-address')" class="p-3 border border-slate-200 rounded-lg hover:bg-slate-50 text-slate-600" title="Copy">
                                            <i data-lucide="copy" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="bg-amber-50 border border-amber-100 rounded-lg p-4">
                                    <div class="flex items-start gap-3">
                                        <i data-lucide="alert-triangle" class="h-5 w-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
                                        <ul class="text-sm text-amber-800 space-y-1">
                                            <li>• Ini simulasi. Alamat dan kursnya contoh, jangan kirim aset sungguhan</li>
                                            <li>• Jumlah contoh: <strong><?php echo htmlspecialchars($reservation['crypto_amount']); ?></strong></li>
                                            <li>• Status diubah oleh admin</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-center justify-center p-6 bg-slate-50 rounded-xl border border-slate-200 border-dashed">
                                <div id="qrcode" class="bg-white p-2 rounded-lg shadow-sm"></div>
                                <p class="text-xs text-slate-500 mt-4 text-center">QR contoh, tidak terhubung ke wallet</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <script>
                    // Generate QR
                    const method = <?php echo json_encode($reservation['payment_method'], JSON_HEX_TAG); ?>;
                    const address = <?php echo json_encode($reservation['wallet_address'], JSON_HEX_TAG); ?>;
                    const amountStr = <?php echo json_encode($reservation['crypto_amount'], JSON_HEX_TAG); ?>;
                    // Extract numeric amount
                    const amount = amountStr.split(' ')[0];
                    
                    let qrString = address;
                    if(method === 'bitcoin') qrString = `bitcoin:${address}?amount=${amount}`;
                    if(method === 'ethereum') qrString = `ethereum:${address}?amount=${amount}`; // Standard ETH URI might differ but this is common
                    
                    new QRCode(document.getElementById("qrcode"), {
                        text: qrString,
                        width: 180,
                        height: 180,
                        colorDark : "#000000",
                        colorLight : "#ffffff",
                        correctLevel : QRCode.CorrectLevel.H
                    });

                    function copyToClipboard(id) {
                        const el = document.getElementById(id);
                        const text = el.innerText;
                        navigator.clipboard.writeText(text).then(() => {
                            alert("Alamat disalin");
                        });
                    }
                </script>
                <?php endif; ?>

            </div>
        <?php elseif (!$searchId): ?>
            <!-- Quick Access / Empty State -->
             <div class="col-span-3 text-center py-10 bg-white rounded-xl border border-slate-100 border-dashed">
                <p class="text-slate-500">Mencari riwayat terbaru? Silakan masukkan ID reservasi Anda.</p>
             </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
