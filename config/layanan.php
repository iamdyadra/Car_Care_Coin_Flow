<?php
// Daftar layanan dan metode pembayaran. Harga selalu diambil dari sini, bukan dari browser.

const LAYANAN = [
    'routine' => ['nama' => 'Perawatan Rutin', 'harga' => 150000, 'durasi' => '1-2 jam', 'keterangan' => 'Ganti oli, filter udara, filter oli, cek tekanan ban'],
    'periodic' => ['nama' => 'Service Berkala', 'harga' => 350000, 'durasi' => '2-4 jam', 'keterangan' => 'Pemeriksaan komprehensif sistem mesin, rem, transmisi'],
    'emergency' => ['nama' => 'Perbaikan Darurat', 'harga' => 200000, 'durasi' => '1-3 jam', 'keterangan' => 'Diagnosa dan perbaikan masalah mendadak'],
];

// Simulasi: kurs tetap dan alamat palsu, tidak ada uang yang berpindah.
const KRIPTO = [
    'bitcoin' => ['kode' => 'BTC', 'kurs' => 1500000000, 'desimal' => 8, 'alamat' => 'DEMO-BTC-JANGAN-DIKIRIM'],
    'ethereum' => ['kode' => 'ETH', 'kurs' => 35000000, 'desimal' => 6, 'alamat' => 'DEMO-ETH-JANGAN-DIKIRIM'],
    'binance' => ['kode' => 'BNB', 'kurs' => 5000000, 'desimal' => 4, 'alamat' => 'DEMO-BNB-JANGAN-DIKIRIM'],
];

const STATUS_RESERVASI = ['pending', 'confirmed', 'completed', 'cancelled'];
