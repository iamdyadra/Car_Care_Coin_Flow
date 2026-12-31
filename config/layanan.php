<?php
date_default_timezone_set('Asia/Jakarta');

// Daftar layanan dan metode pembayaran. Harga selalu diambil dari sini, bukan dari browser.

const LAYANAN = [
    'routine' => ['nama' => 'Perawatan Rutin', 'harga' => 150000, 'durasi' => '1-2 jam', 'keterangan' => 'Ganti oli, filter udara, filter oli, cek tekanan ban'],
    'periodic' => ['nama' => 'Service Berkala', 'harga' => 350000, 'durasi' => '2-4 jam', 'keterangan' => 'Pemeriksaan komprehensif sistem mesin, rem, transmisi'],
    'emergency' => ['nama' => 'Perbaikan Darurat', 'harga' => 200000, 'durasi' => '1-3 jam', 'keterangan' => 'Diagnosa dan perbaikan masalah mendadak'],
];

// Jam servis yang bisa dipilih, dan berapa mobil yang bisa dikerjakan di jam yang sama.
const JAM_SERVIS = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];
const KUOTA_PER_JAM = 2;

// Simulasi: kurs tetap dan alamat palsu, tidak ada uang yang berpindah.
const KRIPTO = [
    'bitcoin' => ['kode' => 'BTC', 'kurs' => 1500000000, 'desimal' => 8, 'alamat' => 'DEMO-BTC-JANGAN-DIKIRIM'],
    'ethereum' => ['kode' => 'ETH', 'kurs' => 35000000, 'desimal' => 6, 'alamat' => 'DEMO-ETH-JANGAN-DIKIRIM'],
    'binance' => ['kode' => 'BNB', 'kurs' => 5000000, 'desimal' => 4, 'alamat' => 'DEMO-BNB-JANGAN-DIKIRIM'],
];

const STATUS_RESERVASI = ['pending', 'confirmed', 'completed', 'cancelled'];
