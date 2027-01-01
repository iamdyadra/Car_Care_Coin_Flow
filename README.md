# CoinCarFlow

Aplikasi web reservasi servis mobil. Pelanggan memilih layanan dan jadwal, admin mengelola reservasi yang masuk. Pembayaran kripto di sini hanya simulasi: alamat dompet dan kursnya contoh, tidak ada uang yang berpindah.

![Beranda](docs/beranda.png)

## Fitur

- Reservasi bertahap: layanan, data kendaraan, lalu jadwal dan metode pembayaran.
- Halaman status berdasarkan kode reservasi, lengkap dengan QR simulasi untuk BTC, ETH, dan BNB.
- Halaman admin untuk mengubah status dan menghapus reservasi.
- Harga selalu diambil dari server, jadi tidak bisa diubah dari browser.
- Form admin dilindungi token CSRF, password disimpan sebagai hash, dan login dikunci 15 menit setelah 5 kali gagal.

## Teknologi

PHP (PDO), MySQL atau MariaDB, JavaScript, Tailwind CSS dan Lucide lewat CDN.

## Menjalankan di komputer sendiri

1. Buat database bernama `car_care`, lalu impor `car_care.sql`.
2. Dari folder proyek, jalankan `php -S localhost:8000`.
3. Buka `http://localhost:8000`.

Bawaannya memakai `root` tanpa password di `localhost`, seperti Laragon dan XAMPP. Kalau berbeda, atur variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.

### Akun demo

Pelanggan tidak perlu login. Halaman admin ada di `http://localhost:8000/login.php`.

| Username | Password |
| --- | --- |
| `admin` | `password123` |

Akun ini cuma ada di data contoh `car_care.sql`. Ganti sebelum dipakai di luar komputer sendiri.

## Struktur

| Lokasi | Isi |
| --- | --- |
| `booking.php`, `submit_booking.php` | Form reservasi dan penyimpanannya |
| `jadwal.php` | Jam yang masih tersedia pada satu tanggal |
| `payment.php` | Status reservasi dan simulasi pembayaran |
| `admin.php`, `login.php` | Halaman admin |
| `config/layanan.php` | Daftar layanan, harga, dan alamat contoh |

## Aturan jadwal

- Satu jam servis menerima paling banyak 2 mobil. Angkanya ada di `KUOTA_PER_JAM` dalam `config/layanan.php`.
- Jam yang penuh atau sudah lewat tidak bisa dipilih, dan server memeriksanya lagi saat reservasi dikirim.
- Reservasi yang dibatalkan admin membuka kembali tempatnya.

## Batasan

- Status pembayaran diubah manual oleh admin.
- Pelanggan belum bisa mengubah atau membatalkan reservasinya sendiri.
