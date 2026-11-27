# 🛒 Aplikasi Penjualan Online (PHP & MySQL)

Aplikasi web toko online sederhana dengan **dua peran: Admin dan User (pembeli)**.
Admin mengelola data toko, sedangkan user bisa melihat produk, memasukkan ke keranjang, checkout, dan memantau status pesanannya.

Dibuat sebagai project portofolio menggunakan **PHP native (MySQLi), MySQL, Bootstrap 5, dan JavaScript**.

---

## 🎯 Tujuan Program

Mensimulasikan alur jual-beli online dari awal sampai akhir:
pengelolaan produk oleh admin → belanja oleh user → pemrosesan pesanan oleh admin.

## ✨ Fitur

**Umum**
- Register & login dengan password ter-hash (`password_hash`)
- Hak akses berdasarkan role (admin / user)

**Admin**
- Dashboard ringkasan: total kategori, produk, user, transaksi, dan pendapatan
- CRUD Kategori, Produk (dengan upload gambar), dan User
- Melihat semua transaksi, detail pesanan, filter status, dan mengubah status
  (`pending` → `diproses` → `selesai` / `dibatalkan`)

**User**
- Melihat & mencari produk
- Keranjang belanja (tambah, ubah jumlah, hapus)
- Checkout dan riwayat transaksi beserta detailnya

## 🔄 Alur Kerja

```
Admin                                   User
  │                                      │
  ├─ Tambah kategori                     ├─ Register / Login
  ├─ Tambah produk (+ gambar, stok)      ├─ Lihat & cari produk
  │                                      ├─ Tambah ke keranjang
  │                                      ├─ Checkout
  │            ┌─────────────────────────┤   (stok otomatis berkurang,
  │            ▼                         │    keranjang dikosongkan)
  ├─ Lihat transaksi masuk (pending)     │
  ├─ Ubah status: diproses → selesai     ├─ Pantau status di riwayat transaksi
```

Proses checkout memakai **database transaction** (`begin` / `commit` / `rollback`),
jadi jika stok tidak cukup atau terjadi error, tidak ada data yang tersimpan setengah-setengah.

## 🧰 Teknologi

- PHP 8+ (MySQLi, prepared statement)
- MySQL / MariaDB
- Bootstrap 5.3 & Bootstrap Icons (via CDN, **butuh internet** agar tampilan muncul)
- Google Fonts (Plus Jakarta Sans), JavaScript

## 📁 Struktur Folder

```
├── admin/          # Halaman admin (dashboard, kategori, produk, users, transaksi)
├── user/           # Halaman user (produk, keranjang, checkout, transaksi)
├── config/         # koneksi.php (database) & session.php
├── functions/      # Logika program (auth, produk, keranjang, transaksi, validasi, upload)
├── assets/         # CSS & JS
├── uploads/produk/ # Gambar produk hasil upload
├── login.php  register.php  logout.php
├── database.sql    # Skema database
└── tambah_status_transaksi.sql   # Update kolom status transaksi
```

---

## 🚀 Cara Menjalankan

### 1. Persiapan
Install **XAMPP** (atau Laragon/WAMP) lalu nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.

### 2. Taruh file project
Salin isi project ke folder `htdocs`.

> ⚠️ **Penting:** project ini memakai redirect path absolut (`/login.php`, `/admin/dashboard.php`).
> Karena itu **isi folder project harus diletakkan langsung di root `htdocs`**
> (sehingga bisa dibuka di `http://localhost/login.php`).
> Jika ditaruh di subfolder (misalnya `htdocs/toko/`), pengguna yang belum login bisa
> salah diarahkan. Solusinya, ubah path di `functions/auth.php` menjadi path subfolder tersebut.

### 3. Siapkan database (SQL)
1. Buka **http://localhost/phpmyadmin**
2. Klik tab **Import**, pilih file **`database.sql`**, lalu klik **Go**
   (atau salin isinya ke tab **SQL** dan jalankan).
   Ini akan membuat database `db_penjualan_online` beserta semua tabelnya.
3. Pastikan nama database sama dengan di `config/koneksi.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penjualan_online";
```
Sesuaikan jika username/password MySQL kamu berbeda.

> File `tambah_status_transaksi.sql` hanya perlu dijalankan jika tabel `transaksi`
> kamu dibuat dengan kolom `status` versi lama. Jika memakai `database.sql`, tidak perlu.

### 4. Buat akun Admin
Halaman register hanya membuat akun dengan role `user`, jadi admin dibuat dengan cara:
1. Buka `http://localhost/register.php` dan daftar akun baru.
2. Di phpMyAdmin, jalankan query ini (ganti emailnya):

```sql
UPDATE users SET role = 'admin' WHERE email = 'email_kamu@example.com';
```

### 5. Jalankan aplikasi
Buka **http://localhost/login.php** lalu login.
- Login sebagai **admin** → masuk ke dashboard admin.
- Login sebagai **user** → masuk ke dashboard pembeli.

### 6. Coba alur lengkapnya
1. Login admin → tambah **Kategori**, lalu tambah **Produk** (isi stok & gambar).
2. Logout, daftar akun user baru → lihat produk → masukkan ke keranjang → **Checkout**.
3. Login admin lagi → buka menu **Transaksi** → ubah status pesanan.
4. Login user lagi → cek status di **Riwayat Transaksi**.

## 🛠️ Troubleshooting

| Masalah | Solusi |
|---|---|
| `Koneksi gagal` | MySQL belum nyala, atau isi `config/koneksi.php` tidak sesuai |
| Tabel tidak ditemukan | `database.sql` belum di-import |
| Gambar produk gagal di-upload | Pastikan folder `uploads/produk/` bisa ditulis; format JPG/PNG, maks 2 MB |
| Tampilan berantakan | Tidak ada internet (Bootstrap dimuat via CDN) |
| Redirect ke halaman 404 | Project tidak di root `htdocs` (lihat langkah 2) |

## 👤 Author

**Gerald Raja** — Project portofolio.
