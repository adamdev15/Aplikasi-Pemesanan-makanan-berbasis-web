# 🍰 Ghezka Kue (E-Commerce Makanan & Kue Basah Nusantara)

Aplikasi E-Commerce modern berbasis **Laravel 12** yang dirancang khusus untuk pemesanan kue basah dan makanan tradisional Nusantara. Dilengkapi dengan antarmuka yang bersih, estetik, dan interaktif menggunakan *Tailwind CSS* serta terintegrasi dengan Payment Gateway (Tripay).

---

## 🌟 Fitur Utama

### 🛍️ Halaman Pelanggan (User/Customer)
* **Autentikasi Aman**: Login, Register, Lupa Password, dan Reset Password dengan validasi bahasa Indonesia.
* **Katalog Interaktif**: Menampilkan produk, kategori, dan detail kue basah dengan pencarian responsif.
* **Keranjang Belanja (*Cart*) Pintar**: Menambahkan produk ke keranjang tanpa *refresh* halaman (AJAX) dengan **animasi terbang** (terlempar langsung ke ikon *cart*).
* **Fitur Beli Sekarang**: Langsung menuju halaman *checkout*.
* **Rekomendasi Produk**: Menampilkan rekomendasi produk acak yang belum ada di dalam keranjang pelanggan.
* **Manajemen Stok Real-time**: Memeriksa ketersediaan stok saat *checkout* dan memvalidasi stok. Otomatis mengurangi stok saat pesanan dibuat dan mengembalikan stok jika pesanan dibatalkan.
* **Checkout & Payment Gateway**: Terintegrasi penuh dengan metode pembayaran otomatis dari Tripay (Virtual Account, E-Wallet, Retail/Minimarket).
* **Lacak & Batal Pesanan**: Melihat riwayat pesanan (Menunggu Pembayaran, Diproses, Dikirim) dan fitur *Batalkan Pesanan* (khusus pesanan yang belum dibayar).
* **Halaman Informasi Statis**: Tersedia panduan lengkap, mulai dari *Cara Pemesanan*, *Kebijakan Pengembalian*, *Syarat & Ketentuan*, hingga *FAQ*.

### ⚙️ Teknologi & Stack
* **Framework**: Laravel 12.0 (PHP 8.2+)
* **Frontend/Styling**: Tailwind CSS, Alpine.js (opsional untuk interaksi UI), Blade Templating
* **Database**: MySQL/MariaDB (atau SQLite untuk lokal)
* **Autentikasi**: Laravel Breeze
* **Role & Permission**: Spatie Laravel Permission
* **Ikon**: Phosphor Icons
* **Notifikasi UI**: SweetAlert2 (Toast & Alert interaktif)
* **Lokalisasi**: Bahasa Indonesia (untuk *error validation* dan tampilan *alert*).

---

## 🚀 Panduan Instalasi (Lokal)

Ikuti langkah-langkah di bawah ini untuk menjalankan *Ghezka Kue* di komputer lokal Anda:

### 1. Kloning Repositori
```bash
git clone https://github.com/username-anda/pemesanan.git
cd pemesanan
```

### 2. Install Dependensi PHP & Node.js
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan atur koneksi *Database* serta kredensial *Payment Gateway* Anda:
```env
APP_NAME="Ghezka Kue"
APP_URL=http://localhost:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_ghezka_kue
DB_USERNAME=root
DB_PASSWORD=

# Tripay API Configuration
TRIPAY_API_KEY=your_tripay_api_key
TRIPAY_PRIVATE_KEY=your_tripay_private_key
TRIPAY_MERCHANT_CODE=your_merchant_code
TRIPAY_MODE=sandbox
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Migrasi Database (dan Seeder)
Pastikan Anda sudah membuat *database* (misalnya: `db_ghezka_kue`) di MySQL/PhpMyAdmin Anda. Lalu jalankan:
```bash
php artisan migrate --seed
```
*(Seeder akan membuat role Admin, User, kategori default, dan beberapa data sampel jika sudah diatur dalam DatabaseSeeder).*

### 6. Compile Aset Frontend (Tailwind)
```bash
npm run build
# Atau untuk proses development:
# npm run dev
```

### 7. Jalankan Server
```bash
php artisan serve
```
Akses aplikasi melalui browser di: `http://localhost:8000`

---

## 🎨 Struktur Halaman & Navigasi

Aplikasi ini menggunakan tata letak *layouting* modern yang dipisah per-komponen:
- **Hero Section**: Ilustrasi *floating* tanpa batas *frame* dengan warna yang menyatu dengan latar `#FFF8F2`.
- **Produk Unggulan**: Card UI dengan label status, rating, dan *badge* harga. Menghadirkan tombol aksi ganda (Beli Sekarang & + Keranjang AJAX).
- **Banner Promo**: Menyesuaikan gaya *Dark Photography* dengan efek perpaduan warna (mix-blend-luminosity).
- **Footer**: Link terarah ke halaman *Customer Service* dan kontak sosial.

---

## 📝 Lisensi
Proyek ini bersifat *open-source* dan dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT). Silakan digunakan, dipelajari, dan dikembangkan sesuai kebutuhan Anda.

---

> Dibuat dengan 💻 & ☕ untuk pengalaman pemesanan makanan Nusantara yang modern dan elegan.
