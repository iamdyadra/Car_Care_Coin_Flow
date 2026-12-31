<?php
header('Content-Type: application/json');
require_once 'config/database.php';
require_once 'config/layanan.php';
require_once 'includes/jadwal.php';

function balas($kode, $isi) {
    http_response_code($kode);
    echo json_encode($isi);
    exit;
}

/** Kembalikan pesan kesalahan isian, atau null kalau semua benar. */
function periksaIsian($data) {
    $wajib = ['name' => 100, 'phone' => 20, 'carBrand' => 50, 'carModel' => 50, 'licensePlate' => 20];
    foreach ($wajib as $kolom => $maks) {
        $isi = $data[$kolom] ?? '';
        if (!is_string($isi) || trim($isi) === '' || strlen($isi) > $maks) {
            return 'Mohon lengkapi semua data wajib.';
        }
    }
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return 'Alamat email tidak valid.';
    }
    $tahun = filter_var($data['carYear'] ?? null, FILTER_VALIDATE_INT);
    if (!$tahun || $tahun < 1950 || $tahun > (int) date('Y') + 1) {
        return 'Tahun kendaraan tidak valid.';
    }
    if (!isset(LAYANAN[$data['serviceId'] ?? ''])) {
        return 'Layanan tidak dikenal.';
    }
    $metode = $data['paymentMethod'] ?? '';
    if ($metode !== 'bank' && !isset(KRIPTO[$metode])) {
        return 'Metode pembayaran tidak dikenal.';
    }
    $jadwal = DateTime::createFromFormat('!Y-m-d H:i', ($data['date'] ?? '') . ' ' . ($data['time'] ?? ''));
    if (!$jadwal || $jadwal->format('Y-m-d') !== $data['date']) {
        return 'Jadwal tidak valid.';
    }
    if (!in_array($data['time'], JAM_SERVIS, true)) {
        return 'Jam servis tidak tersedia.';
    }
    if ($jadwal <= new DateTime()) {
        return 'Jadwal sudah lewat. Pilih waktu lain.';
    }
    return null;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    balas(400, ['success' => false, 'message' => 'Data tidak terbaca.']);
}
if ($kesalahan = periksaIsian($data)) {
    balas(422, ['success' => false, 'message' => $kesalahan]);
}

$layanan = LAYANAN[$data['serviceId']];
$kripto = KRIPTO[$data['paymentMethod']] ?? null;
$jumlahKripto = $kripto
    ? number_format($layanan['harga'] / $kripto['kurs'], $kripto['desimal'], '.', '') . ' ' . $kripto['kode']
    : null;

// Kode acak, karena siapa pun yang tahu kodenya bisa melihat reservasi itu.
$kode = 'RSV-' . strtoupper(bin2hex(random_bytes(5)));

try {
    $db = (new Database())->getConnection();

    // Satu jadwal diproses bergantian, supaya dua pemesan tidak merebut tempat terakhir bersamaan.
    $kunci = 'jadwal_' . $data['date'] . '_' . $data['time'];
    $stmt = $db->prepare("SELECT GET_LOCK(?, 5)");
    $stmt->execute([$kunci]);
    if ((int) $stmt->fetchColumn() !== 1) {
        balas(503, ['success' => false, 'message' => 'Server sedang sibuk. Coba lagi sebentar.']);
    }
    if (in_array($data['time'], jamPenuh($db, $data['date']), true)) {
        balas(409, ['success' => false, 'message' => 'Jam ini sudah penuh. Pilih jam lain.']);
    }

    $stmt = $db->prepare("INSERT INTO reservations (
            reservation_code, customer_name, customer_phone, customer_email,
            vehicle_brand, vehicle_model, vehicle_year, license_plate,
            service_type, service_price, schedule_date, schedule_time,
            payment_method, crypto_amount, wallet_address, notes
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $kode, trim($data['name']), trim($data['phone']), $data['email'] ?? null,
        trim($data['carBrand']), trim($data['carModel']), (int) $data['carYear'], trim($data['licensePlate']),
        $layanan['nama'], $layanan['harga'], $data['date'], $data['time'],
        $data['paymentMethod'], $jumlahKripto, $kripto['alamat'] ?? null, $data['notes'] ?? null,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    balas(500, ['success' => false, 'message' => 'Reservasi gagal disimpan. Coba lagi nanti.']);
}

balas(201, ['success' => true, 'reservationId' => $kode]);
