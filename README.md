# Sistem Inventaris Kelurahan Argasunya (Aplikasi SARPRAS)

Aplikasi web berbasis **Laravel** untuk membantu pengelolaan sarana dan prasarana (inventaris) di **Kelurahan Argasunya, Kecamatan Harjamukti, Kota Cirebon**. Sistem ini dirancang untuk mempermudah pendataan barang inventaris kelurahan serta pencatatan peminjaman barang, baik untuk keperluan **ruangan kantor** maupun **perorangan** (pegawai internal maupun warga/pihak luar kantor).

---

## Fitur Utama

### 1. Dashboard & Visualisasi Data
- Ringkasan statistik real-time: **Total Inventaris Gudang**, **Total Ruangan**, **Total Peminjaman** (gabungan ruangan & perorangan), **Peminjaman Aktif**, **Barang Tersedia**, dan **Barang Habis**.
- Grafik interaktif menggunakan **Chart.js**:
  - **Bar Chart**: Distribusi jumlah peminjaman barang per ruangan.
  - **Doughnut Chart**: Perbandingan transaksi peminjaman ruangan vs perorangan.

### 2. Manajemen Inventaris Kelurahan
- Pendataan barang inventaris lengkap dengan **nama barang**, **jumlah stok**, **kondisi** (`Baik`, `Rusak`, `Hilang`), **status ketersediaan** (`Tersedia`, `Habis`), dan **upload foto barang** (dengan pratinjau modal).
- Proteksi penghapusan barang yang masih memiliki transaksi peminjaman aktif atau riwayat terkait.

### 3. Peminjaman Ruangan (Internal Kantor)
- Pencatatan peminjaman barang untuk kebutuhan operasional ruangan di Kelurahan Argasunya (Ruang Pelayanan, Ruang Sekretariat, Ruang Aula, Ruang Lurah, Ruang Sekretaris, Ruang Pemberdayaan, Ruang Trantib).
- Alur status transaksi yang aman menggunakan transaksi database: `Pending` → `Disetujui` (stok otomatis berkurang) → `Dikembalikan` (stok otomatis kembali) atau `Ditolak`.
- Halaman monitoring khusus per ruangan melalui menu **Ruangan** di sidebar.

### 4. Peminjaman Perorangan (Internal & Luar Kantor)
- Pencatatan peminjaman barang oleh perorangan (baik pegawai kantor maupun masyarakat/pihak luar) lengkap dengan **nama peminjam**, **kontak/no. HP**, **foto peminjam**, **jumlah pinjam**, serta tanggal pinjam & kembali.
- Alur verifikasi status dan sinkronisasi stok otomatis yang sama dengan peminjaman ruangan.

### 5. Export Laporan PDF Resmi
- Cetak laporan otomatis dalam format **PDF** (`barryvdh/laravel-dompdf`) lengkap dengan **Kop Surat Pemerintah Kota Cirebon – Kelurahan Argasunya**, nomor surat, rekapitulasi status, dan kolom tanda tangan Kepala Kelurahan:
  - Laporan Peminjaman Barang (Ruangan)
  - Laporan Peminjaman Perorangan
  - Laporan Peminjaman per Ruangan

### 6. Manajemen Pengguna & Hak Akses (RBAC)
- Menggunakan **Spatie Laravel Permission** dengan 3 peran utama:
  - **Admin**: Akses penuh ke seluruh fitur, termasuk manajemen User, Role, dan Permission.
  - **Petugas**: Mengelola data inventaris, membuat/memverifikasi peminjaman ruangan & perorangan, serta export laporan PDF.
  - **Lurah**: Mode pemantauan (*view-only*) untuk melihat dashboard, data inventaris, daftar peminjaman, dan mengunduh laporan PDF tanpa dapat mengubah data.
- Dilengkapi **Edit Profil** (nama, username, password, foto profil) dan **Rate Limiting** pada halaman login.

---

## Teknologi yang Digunakan

- **Backend**: PHP ^8.3, Laravel ^13.8
- **RBAC**: `spatie/laravel-permission` ^8.0
- **Export PDF**: `barryvdh/laravel-dompdf` ^3.1
- **Frontend**: Blade Template, Bootstrap 5.3, Bootstrap Icons, Chart.js 4.4
- **Database**: MySQL / SQLite

---

## Struktur Database Utama

| Tabel | Deskripsi |
|---|---|
| `users` | Data akun pengguna (username, nama, password, foto) |
| `roles`, `permissions`, dll. | Tabel manajemen hak akses dari Spatie Permission |
| `ruangan` | Daftar ruangan di kantor Kelurahan Argasunya |
| `inventaris` | Data barang inventaris (nama, jumlah, kondisi, status, foto) |
| `peminjaman` | Transaksi peminjaman barang untuk ruangan kantor |
| `peminjaman_person` | Transaksi peminjaman barang oleh perorangan (internal/luar) |

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.3 (disarankan menggunakan **Laragon** atau XAMPP)
- Composer
- MySQL / MariaDB (atau SQLite)

### Langkah-Langkah
1. **Clone repository**
   ```bash
   git clone <url-repository-anda>
   cd Inventaris
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` dan generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database di `.env`**
   Sesuaikan pengaturan database (MySQL atau SQLite) dan pastikan locale diatur ke Indonesia:
   ```env
   APP_NAME="Inventaris Kelurahan Argasunya"
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventaris_argasunya
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage (agar foto barang, peminjam, dan profil tampil)**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000` (atau melalui virtual host Laragon seperti `http://inventaris.test`).

---

## Akun Default (Hasil Seeder)

Setelah menjalankan `php artisan migrate --seed`, akun berikut siap digunakan:

| Role | Username | Password | Hak Akses |
|---|---|---|---|
| **Admin** | `Admin` | `Admin12345` | Akses penuh + Manajemen User, Role, Permission |
| **Petugas** | `Petugas` | `Petugas12345` | Kelola Inventaris, Peminjaman, Export PDF |
| **Lurah** | `Lurah` | `Lurah12345` | Pemantauan (*View-Only*) & Export PDF |

> **Catatan Keamanan:** Segera ganti password akun default melalui menu **Edit Profil** sebelum aplikasi digunakan di lingkungan produksi.

---

## Lisensi

Proyek ini dikembangkan untuk mendukung digitalisasi layanan sarana dan prasarana **Kelurahan Argasunya, Kota Cirebon**.
