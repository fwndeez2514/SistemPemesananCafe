# JakBar Cafe Hub ☕

**Sistem Pemesanan Cafe & Reservasi Modern**

Aplikasi web komprehensif yang dirancang untuk memudahkan warga Jakarta Barat menemukan cafe terbaik, melihat menu, dan melakukan reservasi tempat secara online. Project ini dibangun menggunakan kerangka kerja **Laravel 11** dengan tampilan *frontend* khusus yang elegan dan responsif (mengusung sistem desain "Kosmos").

---

## 🌟 Fitur Utama

Aplikasi ini menggunakan sistem **Role-Based Access Control (RBAC)** dengan 3 jenis pengguna (role):

### 1. Customer (Pelanggan)
- Mencari dan menjelajahi daftar cafe yang tersedia.
- Melihat detail cafe (alamat, deskripsi, jam operasional, fasilitas, dan galeri foto).
- Melihat daftar menu beserta status ketersediaan.
- Melakukan pemesanan/reservasi tempat (Booking).
- Memantau status pesanan pada panel riwayat pesanan.

### 2. Vendor (Pemilik Cafe)
- *Dashboard* khusus untuk mengelola cafe miliknya.
- **Kelola Profil Cafe:** Memperbarui informasi, foto profil, fasilitas, dan status buka/tutup.
- **Kelola Menu:** Menambahkan, mengedit, atau menghapus menu beserta harganya.
- **Kelola Galeri:** Mengunggah foto-foto suasana cafe.
- **Kelola Reservasi:** Mengonfirmasi atau menolak permintaan booking dari pelanggan.

### 3. Admin (Administrator Sistem)
- *Dashboard* analitik dengan ringkasan metrik secara *real-time*.
- **Kelola User & Cafe:** Menyetujui pendaftaran cafe baru dan mengawasi vendor.
- **Laporan & Transaksi:** Memantau semua transaksi booking yang terjadi di dalam platform.
- **Manajemen Komplain:** Mengelola laporan atau komplain dari pengguna.

## 🎨 Antarmuka (UI/UX)
Project ini telah dirombak penuh (redesign) menggunakan **Tailwind CSS** (via CDN) dipadukan dengan Vanilla CSS/JS untuk performa yang ringan. 
- Desain mengusung tema **"Kosmos"** (Aksen *Terracotta/Orange*, hijau *Sage*, latar *Cream/Beige*, dan teks *Dark Brown*).
- 📱 **100% Mobile Responsive:** Semua panel (Public, Vendor, dan Admin) memiliki navigasi hamburger dan tata letak yang menyesuaikan dengan mulus di layar *smartphone*.
- ✨ **Mikro-Interaksi Premium:** Dilengkapi dengan fitur seperti visibilitas password, status loading tombol (mencegah *spam-click*), animasi *scroll-reveal*, dan *scroll-to-top*.

---

## 🛠️ Teknologi yang Digunakan
- **Backend:** PHP 8.x, Laravel 11
- **Frontend:** HTML5, Blade Templates, Tailwind CSS, Vanilla JS
- **Database:** MySQL
- **Iconography:** FontAwesome 6

---

## 🚀 Cara Instalasi (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di komputer lokal Anda:

1. **Clone Repository ini**
   ```bash
   git clone https://github.com/USERNAME-ANDA/sistem-pemesanan-cafe.git
   cd sistem-pemesanan-cafe/laravel-11
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Pengaturan Environment**
   Salin file konfigurasi *environment* bawaan Laravel:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur kredensial database Anda, contoh:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistem_pemesanan_cafe
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeder (Jika Ada)**
   ```bash
   php artisan migrate
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi Anda kini bisa diakses melalui browser di alamat: `http://localhost:8000`

---

## 📄 Lisensi
Sistem Pemesanan Cafe ini dibuat untuk tujuan Tugas sekaligus portofolio dan menggunakan kerangka kerja Laravel yang bersifat *open-sourced* di bawah [Lisensi MIT](https://opensource.org/licenses/MIT).
