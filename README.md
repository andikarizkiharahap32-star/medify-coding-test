# Medify Coding Test - Master Items & Kategori Items

Aplikasi manajemen **Master Items** dan **Kategori Items** berbasis **Laravel 9 (PHP 8.2+)** dan **MySQL** untuk kebutuhan Coding Test Medify.

## Fitur yang Diimplementasikan

1. **Upload Foto pada CRUD Master Items**
   - Penambahan kolom `foto` (nullable) pada tabel `master_items`.
   - Upload & update gambar menggunakan Laravel Storage (`public/master_items`) beserta preview thumbnail pada halaman index, form edit, dan detail item.
2. **Perbaikan Bug Filter Harga Min & Harga Max (`MasterItemsController@search`)**
   - Memisahkan kondisi filter `hargamin` dan `hargamax` secara independen menggunakan `$request->filled(...)` sehingga pencarian tetap akurat saat hanya mengisi batas bawah, batas atas, atau keduanya.
   - Menghapus delay `sleep(3)` dan memperbaiki generate `kode` menggunakan `withTrashed()->max('id') + 1` untuk mencegah duplikasi kode setelah soft delete.
3. **CRUD Kategori Items (Relasi Many-to-Many dengan Master Items)**
   - Tabel `kategori_items` (`kode`, `nama`, `softDeletes`) dan tabel pivot `kategori_item_master_item`.
   - Halaman index dengan filter `kode` dan `nama`, form create/edit, serta halaman detail kategori yang menampilkan informasi kategori beserta daftar Master Items terkait.
   - Pemilihan multi-kategori pada form CRUD Master Items (Eloquent `belongsToMany` + `sync()` + Eager Loading `with()`).
   - Navigasi **Master Items** dan **Kategori Items** pada navbar.
4. **Export PDF Detail Kategori (`barryvdh/laravel-dompdf`)**
   - Tombol **Download PDF** pada halaman detail kategori (`/kategori-items/export-pdf/{id}`).
   - Menampilkan nama kategori, kode kategori, tabel daftar item yang berelasi, serta tanggal & waktu cetak pada footer PDF.
5. **Export Excel (`.xlsx`) Data Master Items**
   - Tombol **Download Excel** pada halaman Master Items (`/master-items/export-excel`).
   - Menghasilkan file `.xlsx` dengan kolom: `No`, `Nama kategori` (dipisahkan koma), `Nama items`, `Nama supplier`, `Harga`, `Laba`, dan `Harga jual`.

## Struktur Folder Utama

```text
app/
├── Http/Controllers/
│   ├── MasterItemsController.php
│   └── KategoriItemsController.php
├── Models/
│   ├── MasterItem.php
│   └── KategoriItem.php
└── Services/
    └── SimpleXlsxExporter.php
database/
└── migrations/
    └── 2026_12_16_000001_add_foto_and_kategori_items_tables.php
resources/views/
├── layouts/app.blade.php
├── master_items/
│   ├── index/ (index, filter, table, js)
│   ├── form/  (index, form)
│   └── single/ (index)
└── kategori_items/
    ├── index/ (index, filter, table, js)
    ├── form/  (index, form)
    ├── single/ (index)
    └── pdf/   (single)
routes/
└── web.php
```

## Cara Menjalankan Secara Lokal

### Prasyarat
- PHP 8.2 / 8.3 (ekstensi `pdo_mysql`, `mbstring`, `gd`, `zip`)
- Composer
- MySQL 8.x
- Node.js & NPM

### Langkah Setup
```bash
# 1. Clone repository (branch development)
git clone -b development https://github.com/andikarizkiharahap32-star/medify-coding-test.git
cd medify-coding-test

# 2. Install dependencies
composer install
npm install && npm run build

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate
# Sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD di file .env

# 4. Jalankan migrasi & storage link
php artisan migrate
php artisan storage:link

# 5. Jalankan server lokal
php artisan serve
```

Akses aplikasi melalui browser:
- **Master Items:** `http://127.0.0.1:8000/master-items`
- **Kategori Items:** `http://127.0.0.1:8000/kategori-items`

## Dokumentasi & Preview Aplikasi

### 1. Detail Master Item (Relasi Kategori, Foto, & Navbar)
![Detail Master Item](docs/screenshots/master-item-detail.png)

### 2. Daftar & Filter Kategori Items
![Daftar Kategori Items](docs/screenshots/kategori-items-index.jpg)

### 3. Hasil CRUD Kategori Items
![CRUD Kategori Items](docs/screenshots/kategori-items-crud.png)

### 4. Struktur Folder Proyek
![Struktur Folder Proyek](docs/screenshots/project-structure.png)
