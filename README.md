# 🚗 CoinCarFlow

> **Sistem Booking Service Mobil Modern & Terpercaya**
>
> Dibangun dengan **PHP Native**, **MySQL**, dan **Tailwind CSS**.

---

## ✨ Fitur Unggulan

Aplikasi ini dirancang untuk memberikan pengalaman terbaik bagi pelanggan dan kemudahan pengelolaan bagi admin:

- 📅 **Booking Mudah**: Wizard reservasi 3 langkah yang interaktif.
- 💳 **Pembayaran Crypto**: Integrasi simulasi pembayaran dengan Bitcoin, Ethereum, & BNB (+ QR Code).
- 📱 **Responsive**: Tampilan cantik di Desktop & Mobile (Tailwind CSS).
- 🔐 **Admin Dashboard**: Panel khusus untuk mengelola reservasi dengan aman.
- 🗄️ **Database MySQL**: Penyimpanan data yang aman dan terstruktur.

---

## 🛠️ Teknologi

- **Backend**: PHP 7.4+ (Native PDO)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, Vanilla JS
- **Styling**: Tailwind CSS (via CDN)
- **Icons**: Lucide Icons

---

## 🚀 Panduan Instalasi

Ikuti langkah mudah ini untuk menjalankan aplikasi di komputer Anda (Localhost):

### 1. Persiapan

Pastikan Anda sudah menginstall:

- [Laragon](https://laragon.org/download/) (Rekomendasi) atau XAMPP.
- Web Browser terbaru (Chrome/Edge).

### 2. Instalasi Database

1. Buka **phpMyAdmin** (biasanya `http://localhost/phpmyadmin`).
2. Buat database baru dengan nama: `car_care`.
3. Klik tab **Import**.
4. Pilih file `car_care.sql` yang ada di folder project ini.
5. Klik **Go** / **Kirim**.

### 3. Konfigurasi (Opsional)

Jika Anda menggunakan password database yang berbeda (default Laragon kosong), edit file:
`config/database.php`

### 4. Jalankan!

Buka browser dan akses:
`http://localhost/car-care-coin-flow-main/`

---

## 🔑 Akun Admin

Untuk masuk ke halaman **Admin Dashboard**, gunakan akun berikut:

| Role              | Username | Password      |
| :---------------- | :------- | :------------ |
| **Administrator** | `admin`  | `password123` |

> ⚠️ **Catatan**: Segera ganti password jika digunakan untuk production.

---

## 📂 Struktur Folder

```text
📦 car-care-coin-flow-main
 ┣ 📂 config            # Koneksi Database
 ┣ 📂 includes          # Header, Footer, Auth
 ┣ 📂 assets            # Gambar & Favicon
 ┣ 📜 index.php         # Halaman Utama (Home)
 ┣ 📜 booking.php       # Halaman Booking
 ┣ 📜 payment.php       # Halaman Cek Status
 ┣ 📜 admin.php         # Dashboard Admin (Login Required)
 ┣ 📜 login.php         # Halaman Login
 ┗ 📜 car_care.sql      # File Import Database
```

---

<p align="center">
  Dibuat dengan ❤️ untuk kemudahan manajemen bengkel Anda.
</p>
