<?php 
require 'includes/auth_check.php';
require_once 'includes/csrf.php';
require_once 'config/database.php';
require_once 'config/layanan.php';

$db = (new Database())->getConnection();

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status' && in_array($_POST['status'] ?? '', STATUS_RESERVASI, true)) {
        $stmt = $db->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $id]);
    } elseif ($action === 'delete') {
        $stmt = $db->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Pindah halaman supaya refresh tidak mengirim ulang form
    header('Location: admin.php');
    exit;
}

include 'includes/header.php'; 

// Fetch Reservations
$query = "SELECT * FROM reservations ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate Stats
$totalReservations = count($reservations);
$todayCount = 0;
$todayDate = date('Y-m-d');
$activeCustomers = 0; // Simplified for array counting
$customerList = [];

foreach ($reservations as $r) {
    if (substr($r['created_at'], 0, 10) === $todayDate) {
        $todayCount++;
    }
    $customerList[] = $r['customer_name'];
}
$activeCustomers = count(array_unique($customerList));
?>

<div class="min-h-screen bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-4">
                <a href="index.php" class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-md text-slate-700 hover:bg-slate-50 transition-colors">
                    <i data-lucide="arrow-left" class="mr-2 h-4 w-4"></i>
                    Back
                </a>
                <div>
                    <h1 class="text-4xl font-bold text-slate-900">Admin Dashboard</h1>
                    <p class="text-slate-500 text-lg">Welcome back, <span class="text-blue-600 font-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></span></p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="logout.php" class="px-4 py-2 bg-red-50 text-red-600 border border-red-100 rounded-md hover:bg-red-100 flex items-center">
                    <i data-lucide="log-out" class="mr-2 h-4 w-4"></i> Logout
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 mb-1">Total Reservasi</p>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $totalReservations; ?></p>
                        <p class="text-xs text-slate-400 mt-1">Sejak awal</p>
                    </div>
                    <div class="p-3 rounded-full bg-blue-50 text-blue-600">
                        <i data-lucide="calendar" class="h-4 w-4"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 mb-1">Reservasi Hari Ini</p>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $todayCount; ?></p>
                        <p class="text-xs text-green-600 mt-1">Live update</p>
                    </div>
                    <div class="p-3 rounded-full bg-green-50 text-green-600">
                        <i data-lucide="trending-up" class="h-4 w-4"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 mb-1">Pelanggan Unik</p>
                        <p class="text-2xl font-bold text-slate-900"><?php echo $activeCustomers; ?></p>
                        <p class="text-xs text-slate-400 mt-1">Terdaftar</p>
                    </div>
                    <div class="p-3 rounded-full bg-purple-50 text-purple-600">
                        <i data-lucide="users" class="h-4 w-4"></i>
                    </div>
                </div>
            </div>
             <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500 mb-1">Metode Crypto</p>
                        <p class="text-sm font-bold text-slate-900">Simulasi</p>
                        <p class="text-xs text-slate-400 mt-1">BTC, ETH, BNB</p>
                    </div>
                    <div class="p-3 rounded-full bg-amber-50 text-amber-600">
                        <i data-lucide="bitcoin" class="h-4 w-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (Tabs) -->
        <div class="space-y-6">
            <!-- Tabs Header -->
            <div class="border-b border-slate-200">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button onclick="switchTab('reservations')" id="tab-reservations" class="tab-btn border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-blue-500 text-blue-600">
                        Reservasi
                    </button>
                    <button onclick="switchTab('payments')" id="tab-payments" class="tab-btn border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Pembayaran Crypto
                    </button>
                </nav>
            </div>

            <!-- Tab: Reservations -->
            <div id="content-reservations" class="tab-content block">
                <div class="bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i data-lucide="car" class="h-5 w-5 text-slate-500"></i>
                            <h2 class="text-lg font-medium text-slate-900">Daftar Reservasi Terbaru</h2>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">ID Reservasi</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Pelanggan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kendaraan</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Service</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Jadwal</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                <?php if (empty($reservations)): ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-sm text-slate-500">Belum ada data reservasi.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reservations as $r): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900"><?php echo htmlspecialchars($r['reservation_code']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                            <div class="font-medium"><?php echo htmlspecialchars($r['customer_name']); ?></div>
                                            <div class="text-xs"><?php echo htmlspecialchars($r['customer_phone']); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                            <?php echo htmlspecialchars($r['vehicle_brand'] . ' ' . $r['vehicle_model']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                            <?php echo htmlspecialchars($r['service_type']); ?>
                                            <div class="text-xs text-blue-600">Rp <?php echo number_format($r['service_price'], 0, ',', '.'); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                            <?php echo htmlspecialchars($r['schedule_date']); ?><br>
                                            <?php echo htmlspecialchars(substr($r['schedule_time'], 0, 5)); ?> WIB
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php 
                                            $statusClass = 'bg-slate-100 text-slate-800';
                                            if ($r['status'] === 'confirmed') $statusClass = 'bg-green-100 text-green-800';
                                            if ($r['status'] === 'pending') $statusClass = 'bg-yellow-100 text-yellow-800';
                                            if ($r['status'] === 'cancelled') $statusClass = 'bg-red-100 text-red-800';
                                            ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusClass; ?>">
                                                <?php echo ucfirst($r['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form method="POST" class="inline-block" onsubmit="return confirm('Ubah status reservasi ini?') || (this.reset(), false);">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                                <select name="status" onchange="this.form.requestSubmit()" class="text-xs border rounded p-1">
                                                    <option value="pending" <?php echo $r['status']=='pending'?'selected':''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $r['status']=='confirmed'?'selected':''; ?>>Confirm</option>
                                                    <option value="completed" <?php echo $r['status']=='completed'?'selected':''; ?>>Complete</option>
                                                    <option value="cancelled" <?php echo $r['status']=='cancelled'?'selected':''; ?>>Cancel</option>
                                                </select>
                                            </form>
                                            <form method="POST" class="inline-block ml-2" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?');">
                                                <?php echo csrfField(); ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab: Payments -->
            <div id="content-payments" class="tab-content hidden">
                 <div class="bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i data-lucide="credit-card" class="h-5 w-5 text-slate-500"></i>
                            <h2 class="text-lg font-medium text-slate-900">Riwayat Transaksi Crypto</h2>
                        </div>
                    </div>
                     <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">ID Reservasi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Method</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Amount (IDR)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Amount (Crypto)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Wallet Address</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                <?php 
                                $hasCrypto = false;
                                foreach ($reservations as $r) {
                                    if (isset(KRIPTO[$r['payment_method']])) {
                                        $hasCrypto = true;
                                        ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900"><?php echo htmlspecialchars($r['reservation_code']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 capitalize"><?php echo htmlspecialchars($r['payment_method']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">Rp <?php echo number_format($r['service_price'], 0, ',', '.'); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono"><?php echo htmlspecialchars($r['crypto_amount']); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-slate-500 max-w-xs truncate" title="<?php echo htmlspecialchars($r['wallet_address']); ?>">
                                                <?php echo htmlspecialchars($r['wallet_address']); ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                if (!$hasCrypto) {
                                    echo '<tr><td colspan="5" class="px-6 py-4 text-center text-sm text-slate-500">Belum ada transaksi crypto.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                     </div>
                 </div>
            </div>

        </div>
    </div>
</div>

<script>
    function switchTab(tabName) {
        // Build IDs
        const tabContentId = 'content-' + tabName;
        const tabBtnId = 'tab-' + tabName;

        // Hide all contents
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('block'));

        // Show selected content
        document.getElementById(tabContentId).classList.remove('hidden');
        document.getElementById(tabContentId).classList.add('block');

        // Reset all buttons
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('border-blue-500', 'text-blue-600');
            el.classList.add('border-transparent', 'text-slate-500');
        });

        // Highlight selected button
        document.getElementById(tabBtnId).classList.remove('border-transparent', 'text-slate-500');
        document.getElementById(tabBtnId).classList.add('border-blue-500', 'text-blue-600');
    }
</script>

<?php include 'includes/footer.php'; ?>
