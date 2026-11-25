# Ma Chung Press

Platform e-commerce dan penerbitan buku digital resmi Ma Chung Press berbasis PHP MVC native. Website ini menyediakan fitur lengkap mulai dari katalog buku, pemesanan dan checkout dengan kalkulasi ongkos kirim, pengajuan manuskrip/naskah buku, sistem reviewer, program afiliasi dan royalti penulis, hingga dashboard panel admin.

---

## 🚀 Fitur Utama

### 🛒 Pengunjung & Pembaca
- **Katalog & Detail Buku:** Pencarian, filter kategori, detail informasi buku, sinopsis, ulasan pembaca, dan preview baca buku.
- **Paket / Bundle Buku:** Pembelian beberapa buku dalam satu paket promo khusus.
- **Keranjang Belanja & Checkout:** Pengelolaan item keranjang, integrasi ongkir (RajaOngkir), dan pemilihan kurir ekspedisi.
- **Riwayat Transaksi & Invoice:** Pelacakan status pemesanan, konfirmasi pembayaran, serta cetak invoice.
- **Wishlist & Ulasan:** Simpan buku favorit dan berikan rating serta review untuk buku yang dibeli.

### ✍️ Penulis & Reviewer
- **Kirim Manuskrip:** Penulis dapat mengunggah draf/naskah buku untuk ditinjau oleh pihak penerbit.
- **Reviewer Workflow:** Panel khusus bagi reviewer naskah untuk memberikan catatan dan persetujuan penerbitan.
- **Royalti Penulis:** Laporan transparansi penjualan buku dan estimasi royalti penulis.
- **Program Afiliasi:** Kode referensi afiliasi untuk pembagian komisi penjualan.

### 🔴 Event & Live Streaming
- **Live Stream & Event:** Halaman interaktif untuk peluncuran buku, bedah buku, dan event penerbitan.

### 🛠️ Panel Administrator
- **Dashboard Ringkasan:** Statistik penjualan, pesanan baru, pengguna aktif, dan manuskrip masuk.
- **Manajemen Katalog:** Pengelolaan data buku, kategori, banner promosi, dan bundle buku.
- **Manajemen Pesanan:** Verifikasi bukti pembayaran, update nomor resi pengiriman, dan status order.
- **Manajemen Manuskrip & Editorial:** Penugasan naskah ke reviewer serta penetapan status naskah.
- **Pengaturan & Laporan:** Pengaturan website, voucher diskon, integrasi ekspedisi, dan laporan keuangan/penjualan.

---

## 💻 Teknologi yang Digunakan

- **Backend:** PHP (Arsitektur MVC Native / Model-View-Controller)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap, FontAwesome
- **Library Tambahan:** SweetAlert2, DataTables
- **Web Server:** Apache (didukung modul `mod_rewrite` via `.htaccess`)

---

## 📂 Struktur Direktori

```text
machungpress/
├── app/
│   ├── controllers/      # Logika controller (Admin, Buku, Keranjang, Manuskrip, dll.)
│   ├── core/             # Core MVC framework (App, Controller, Database, Flasher, Csrf)
│   ├── models/           # Data access layer & model database
│   └── views/            # Tampilan antarmuka pengguna & template admin
├── config/
│   └── database.php      # Konfigurasi database & BASEURL
├── public/
│   ├── uploads/          # File unggahan (sampul buku, PDF naskah, banner)
│   ├── robots.txt
│   └── manifest.json
├── db_machungpress.sql   # Dump struktur dan data awal database MySQL
├── index.php             # Front controller / entry point aplikasi
├── .htaccess             # Konfigurasi URL rewriting Apache
└── README.md
```

---

## ⚙️ Panduan Instalasi Lokal

### 1. Prasyarat
- Pastikan telah menginstal [XAMPP](https://www.apachefriends.org/) (PHP 7.4 - 8.x dan MySQL).

### 2. Clone Repository
Clone repository ini ke folder `htdocs` XAMPP Anda:
```bash
cd C:/xampp/htdocs
git clone https://github.com/mnurwegiono/machungpress.git
```

### 3. Import Database
1. Buka browser dan akses **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Buat database baru bernama `db_machungpress`.
3. Klik tab **Import** dan pilih file [`db_machungpress.sql`](file:///c:/xampp/htdocs/machungpress/db_machungpress.sql).
4. Klik tombol **Import** di bagian bawah.

### 4. Konfigurasi Database
Buka file [`config/database.php`](file:///c:/xampp/htdocs/machungpress/config/database.php) dan sesuaikan konfigurasi sesuai lingkungan lokal Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_machungpress');

// URL dasar website
define('BASEURL', 'http://localhost/machungpress');

// Konfigurasi RajaOngkir (Opsional)
define('RAJAONGKIR_API_KEY', 'YOUR_RAJAONGKIR_API_KEY_HERE');
define('RAJAONGKIR_ORIGIN_CITY', 256); // 256 = Kota Malang
```

### 5. Jalankan Aplikasi
1. Buka **XAMPP Control Panel** dan nyalakan modul **Apache** serta **MySQL**.
2. Akses aplikasi melalui browser di alamat:
   ```text
   http://localhost/machungpress
   ```

---

## 📄 Lisensi
Hak Cipta &copy; Ma Chung Press. Seluruh hak cipta dilindungi undang-undang.
