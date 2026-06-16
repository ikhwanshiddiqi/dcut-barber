# DCUT - Restaurant & Barber Management System

Platform manajemen terpadu untuk restoran dan jasa barbershop dengan fitur pemesanan online, manajemen pesanan, dan galeri.

## 🌟 Fitur Utama

### Untuk Customer

- **Pemesanan Online** - Pesan makanan atau layanan barbershop secara mudah
- **Akun Pengguna** - Daftar, login, dan kelola profil personal
- **Riwayat Pesanan** - Lihat semua pesanan yang telah dibuat
- **Menu & Galeri** - Jelajahi menu restoran dan galeri layanan
- **Lokasi** - Temukan lokasi kami dan informasi kontak
- **Blog & FAQ** - Baca artikel dan jawaban pertanyaan umum

### Untuk Barber/Penyedia Jasa

- **Dashboard Barber** - Kelola profil dan layanan Anda
- **Pesanan Masuk** - Terima dan kelola pesanan yang masuk
- **Status Pesanan** - Update status pekerjaan secara real-time
- **Riwayat Kerja** - Lihat semua pekerjaan yang telah diselesaikan
- **Pengaturan Layanan** - Tambah, edit, atau hapus layanan

## 📂 Struktur Folder

```
dcut/
├── index.html              # Halaman utama
├── about.html              # Tentang kami
├── menu.html               # Menu restoran
├── gallery.html            # Galeri
├── blog.html               # Blog
├── faq.html                # Pertanyaan Umum
├── location.html           # Lokasi
├── onlineorder.php         # Proses pemesanan online
├── send-contact.php        # Proses kontak
├── account/                # Module akun pengguna
│   ├── login.php
│   ├── register.php
│   ├── login_process.php
│   ├── order.php
│   ├── history.php
│   └── barber/             # Module barber/penyedia jasa
│       ├── job.php
│       ├── incoming_orders.php
│       ├── edit_job.php
│       └── delete_job.php
├── css/                    # Stylesheet
├── js/                     # JavaScript
├── images/                 # Aset gambar
└── fonts/                  # Font files
```

## 🚀 Persyaratan Sistem

- **PHP** >= 7.0
- **MySQL** >= 5.7 atau **MariaDB**
- **Apache** dengan modul rewrite aktif
- **XAMPP** atau webserver lokal lainnya

## 📋 Instalasi

### 1. Clone atau Download Repository

```bash
git clone <repository-url>
cd dcut
```

### 2. Siapkan Database

- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Buat database baru dengan nama `dcut`
- Import file database (jika ada file `.sql`)

### 3. Konfigurasi Koneksi Database

Edit file koneksi database di:

- `account/connect.php`
- `account/barber/connect.php`

Sesuaikan parameter:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "dcut";
```

### 4. Setup di XAMPP

- Copy folder `dcut` ke `C:\xampp\htdocs\`
- Buka browser: `http://localhost/dcut`

### 5. Buat Folder Upload

Pastikan folder ini ada dan dapat ditulis:

```bash
mkdir account/uploads
mkdir account/barber/uploads
chmod 755 account/uploads
chmod 755 account/barber/uploads
```

## 🛠️ Teknologi yang Digunakan

### Frontend

- HTML5
- CSS3
- JavaScript (jQuery)
- Bootstrap
- Materialize CSS
- Owl Carousel
- jQuery Fancybox

### Backend

- PHP
- MySQL/MariaDB

### Libraries

- jQuery
- Bootstrap
- Font Awesome
- WOW.js
- jQuery Mixitup

## 🔐 Fitur Keamanan

- Input validation dan sanitization
- Password security
- Session management
- SQL injection prevention
- CSRF protection (recommended untuk production)
- HTTPS recommended untuk production

## 📱 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## 📞 Kontak & Support

Untuk pertanyaan atau bug report, silakan hubungi melalui halaman kontak di website.

## 📄 Lisensi

Lihat file [LICENSE](LICENSE) untuk detail.

## 🤝 Kontribusi

Kami menerima kontribusi! Silakan baca [CONTRIBUTING.md](CONTRIBUTING.md) untuk panduan.

---

**Status**: Dalam pengembangan  
**Last Updated**: Juni 2026
