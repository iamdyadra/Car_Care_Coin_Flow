<?php
// Daftar jam yang masih bisa dipilih pada satu tanggal, dipakai form reservasi.
header('Content-Type: application/json');
require_once 'config/database.php';
require_once 'config/layanan.php';
require_once 'includes/jadwal.php';

$tanggal = $_GET['date'] ?? '';
$cek = is_string($tanggal) ? DateTime::createFromFormat('!Y-m-d', $tanggal) : false;
if (!$cek || $cek->format('Y-m-d') !== $tanggal) {
    http_response_code(422);
    echo json_encode(['message' => 'Tanggal tidak valid.']);
    exit;
}

$penuh = jamPenuh((new Database())->getConnection(), $tanggal);
$sekarang = date('Y-m-d H:i');
$tersedia = array_values(array_filter(JAM_SERVIS, function ($jam) use ($penuh, $tanggal, $sekarang) {
    return !in_array($jam, $penuh, true) && "$tanggal $jam" > $sekarang;
}));
echo json_encode(['tersedia' => $tersedia]);
