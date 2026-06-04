# Sistem Informasi Inventory UD Jaya Lestari

Sistem informasi inventory berbasis web yang dibangun dengan **CodeIgniter 4** dan **MySQL** untuk mengelola persediaan barang di UD Jaya Lestari.

## 🎯 Fitur

### 1. Autentikasi
- ✅ Login Admin
- ✅ Login Admin Gudang
- ✅ Logout
- ✅ Ganti Password

### 2. Dashboard
- ✅ Total Data Barang
- ✅ Total Barang Masuk
- ✅ Total Barang Keluar
- ✅ Total Retur Barang
- ✅ Total Supplier
- ✅ Informasi Stok Barang
- ✅ Grafik Transaksi Barang (Chart.js)

### 3. Manajemen Data Barang (CRUD)
- ✅ Tambah, Edit, Hapus, Cari, Detail
- ✅ Kategori Barang
- ✅ Stok Minimum Barang
- ✅ Data: Kode, Nama, Jenis, Harga, Satuan, Stok

### 4. Manajemen Supplier (CRUD)
- ✅ Tambah, Edit, Hapus, Pencarian
- ✅ Data: Kode, Nama, Alamat, No Telp

### 5. Transaksi Barang Masuk
- ✅ Input Barang Masuk
- ✅ Cetak Faktur Barang Masuk
- ✅ Riwayat & Filter Tanggal
- ✅ Auto-update stok

### 6. Transaksi Barang Keluar
- ✅ Input Barang Keluar
- ✅ Cetak Surat Jalan
- ✅ Riwayat & Pencarian
- ✅ Validasi stok otomatis

### 7. Retur Barang
- ✅ Input, Edit, Hapus Retur
- ✅ Cetak Bukti Retur
- ✅ Jenis: Retur Masuk (stok+) / Retur Keluar (stok-)

### 8. Manajemen Stok
- ✅ Update Stok Otomatis (saat transaksi)
- ✅ Monitoring Stok Real-Time
- ✅ Notifikasi Stok Menipis
- ✅ Stock Opname

### 9. Laporan
- ✅ Laporan Data Barang
- ✅ Laporan Supplier
- ✅ Laporan Barang Masuk
- ✅ Laporan Barang Keluar
- ✅ Laporan Retur Barang
- ✅ Laporan Stok Barang
- ✅ Laporan Transaksi Per Periode
- ✅ Filter Tanggal
- ✅ Cetak PDF
- ✅ Export Excel

### 10. Hak Akses
- **Administrator**: Full akses semua fitur
- **Admin Gudang**: Input barang masuk/keluar/retur, melihat & mencetak laporan

## 🚀 Instalasi

1. **Clone / copy project** ke `d:\laragon\www\web-inventory`
2. **Buat database** MySQL:
   ```sql
   CREATE DATABASE db_inventory_jl CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
3. **Konfigurasi database** di `app/Config/Database.php` (default: user `root`, no password)
4. **Jalankan migrations**:
   ```
   php spark migrate
   ```
5. **Jalankan seeder** untuk data awal:
   ```
   php spark db:seed SeederInitial
   ```
6. **Jalankan server**:
   ```
   php spark serve
   ```
7. **Buka browser**: http://localhost:8080

## 🔑 Akun Default

| Role | Username | Password |
|------|----------|----------|
| Administrator | `admin` | `admin123` |
| Admin Gudang | `gudang` | `gudang123` |

## 📁 Struktur Direktori

```
app/
├── Config/         # Konfigurasi (Database, Routes, Filters)
├── Controllers/    # Controller (Auth, Dashboard, Barang, dll)
├── Database/
│   ├── Migrations/ # Skema database
│   └── Seeds/      # Data awal
├── Filters/        # Auth & Role filter
├── Helpers/        # Helper function (tanggal Indo, rupiah)
├── Models/         # Model database
└── Views/          # Template & halaman
    ├── auth/       # Login, ganti password
    ├── barang/     # CRUD barang
    ├── supplier/   # CRUD supplier
    ├── barang_masuk/
    ├── barang_keluar/
    ├── retur/
    ├── stok/
    ├── laporan/
    ├── users/
    └── layouts/    # header, sidebar, topbar, footer
```

## 🛠️ Tech Stack

- **Framework**: CodeIgniter 4.6
- **Database**: MySQL / MariaDB
- **Frontend**: Bootstrap 5, Font Awesome 6, Chart.js
- **PHP**: 8.1+

## 📝 Lisensi

MIT License - UD Jaya Lestari © 2026
