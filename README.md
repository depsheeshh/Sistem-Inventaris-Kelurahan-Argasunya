# Sistem Inventaris Kelurahan Argasunya (Aplikasi SARPRAS)

Aplikasi web berbasis **Laravel** untuk membantu pengelolaan sarana dan prasarana (inventaris) di **Kelurahan Argasunya, Kecamatan Harjamukti, Kota Cirebon**. Sistem ini memudahkan pendataan barang inventaris kelurahan, pengelolaan peminjaman **ruangan kantor** maupun **perorangan** (pegawai internal & masyarakat umum), serta menyediakan **Portal Publik** agar warga dapat mengecek ketersediaan barang dan mengajukan peminjaman secara online.

---

## Fitur Utama

### 1. Portal Publik Warga (Tanpa Login)
- **Katalog Inventaris Real-Time (`/`)**: Masyarakat dapat melihat daftar barang yang tersedia di Kelurahan Argasunya lengkap dengan foto, kode barang, kategori, kondisi, dan sisa stok, disertai pencarian & filter kategori.
- **Pengajuan Peminjaman Online (`/ajukan-peminjaman`)**: Warga maupun pegawai dapat mengajukan peminjaman langsung dengan mengisi identitas, kategori peminjam, nomor HP/WA, alamat/RT-RW, keperluan, dan rencana tanggal kembali — otomatis mendapatkan **Kode Booking** (`PJM-YYYYMMDD-XXX`).
- **Lacak Status Peminjaman (`/cek-status`)**: Peminjam dapat mengecek status pengajuan (*Menunggu Persetujuan*, *Disetujui*, *Ditolak*, *Dikembalikan*) menggunakan Kode Booking atau Nomor HP, serta mengunduh **Surat Bukti Peminjaman (PDF)**.

### 2. Dashboard Informatif & Visualisasi Data
- Ringkasan statistik real-time: **Inventaris Gudang**, **Total Ruangan**, **Total Peminjaman** (gabungan ruangan & perorangan), **Peminjaman Aktif**, **Barang Tersedia**, **Barang Habis**, **Menunggu Persetujuan**, dan **Terlambat Kembali**.
- **Banner Peringatan Otomatis** apabila terdapat pengajuan pending atau peminjaman yang melewati rencana tanggal kembali.
- **Grafik Chart.js** (Bar Chart peminjaman per ruangan & Doughnut Chart perbandingan ruangan vs perorangan), panel **Pengajuan Pending Terbaru**, dan **Aktivitas Terbaru**.

### 3. Manajemen Inventaris Kelurahan
- Pendataan barang lengkap dengan **kode barang** (otomatis `INV-XXXX` jika dikosongkan), **kategori**, **deskripsi/spesifikasi**, **stok**, **kondisi** (`Baik`, `Rusak`, `Hilang`), **status**, dan **foto barang**.
- **Pencarian & Filter** berdasarkan kata kunci, kategori, kondisi, dan status.
- **Export PDF Daftar Inventaris** berkop surat resmi Kelurahan Argasunya (menghormati filter aktif).

### 4. Peminjaman Ruangan & Peminjaman Perorangan
- **Peminjaman Ruangan (`/peminjaman`)**: Untuk kebutuhan ruangan kantor kelurahan, dilengkapi **rencana tanggal kembali**, **keperluan**, **alasan penolakan**, pencarian & filter periode/status, serta deteksi keterlambatan otomatis.
- **Peminjaman Perorangan (`/peminjaman-person`)**: Untuk pegawai perorangan maupun warga luar kantor, dilengkapi **Kode Booking**, **kategori peminjam**, **alamat**, **keperluan**, **tombol WhatsApp 1-klik** untuk menghubungi peminjam, dan **Cetak Surat Bukti Peminjaman (PDF)** per transaksi.
- **Transaksi Stok Aman**: Menggunakan `DB::transaction()` + `lockForUpdate()` saat persetujuan dan pengembalian agar stok selalu akurat.
- **Badge Notifikasi Pending** di sidebar agar petugas langsung mengetahui jumlah pengajuan yang perlu diproses.

### 5. Export Laporan PDF Resmi
- Cetak laporan otomatis dalam format **PDF** (`barryvdh/laravel-dompdf`) lengkap dengan **Kop Surat Pemerintah Kota Cirebon – Kelurahan Argasunya**, rekapitulasi status, dan kolom tanda tangan:
  - Laporan Data Inventaris
  - Laporan Peminjaman Ruangan (mendukung filter status/ruangan/periode)
  - Laporan Peminjaman Perorangan (mendukung filter kategori/status/periode)
  - Laporan Peminjaman per Ruangan
  - Surat Bukti Peminjaman Barang (per transaksi)

### 6. Manajemen Ruangan, Riwayat Aktivitas & Hak Akses (RBAC)
- **Manajemen Ruangan (Admin)**: Tambah, edit, dan hapus daftar ruangan kantor secara dinamis.
- **Riwayat Aktivitas / Audit Log (Admin & Lurah)**: Mencatat otomatis setiap penambahan/perubahan/penghapusan barang, persetujuan/penolakan peminjaman, dan pengajuan warga.
- **RBAC (Spatie Laravel Permission)**:
  - **Admin**: Akses penuh + Manajemen Ruangan, User, Role, Permission, dan Riwayat Aktivitas.
  - **Petugas**: Mengelola Inventaris, memproses Peminjaman Ruangan & Perorangan, dan Export PDF.
  - **Lurah**: Mode pemantauan (*view-only*), Riwayat Aktivitas, dan Export PDF.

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
| `inventaris` | Data barang inventaris (kode_barang, nama, kategori, deskripsi, jumlah, kondisi, status, foto) |
| `peminjaman` | Transaksi peminjaman ruangan (rencana_kembali, keperluan, catatan, status) |
| `peminjaman_person` | Transaksi peminjaman perorangan/warga (kode_booking, kategori_peminjam, alamat, keperluan, rencana_kembali, catatan, status) |
| `activity_logs` | Riwayat aktivitas sistem (aktor, aksi, modul, deskripsi) |

---

## Panduan Instalasi Lokal

1. **Clone repository & masuk ke folder proyek**
   ```bash
   git clone <url-repository-anda>
   cd Inventaris
   ```
2. **Install dependency PHP**
   ```bash
   composer install
   ```
3. **Salin `.env` & generate app key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Konfigurasi database di `.env`** (`DB_CONNECTION`, `DB_DATABASE`, dll.) serta `APP_LOCALE=id`.
5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```
6. **Buat symbolic link storage**
   ```bash
   php artisan storage:link
   ```
7. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Akses **Portal Publik** di `http://127.0.0.1:8000` dan **Login Petugas** di `http://127.0.0.1:8000/login`.

---

## Akun Default (Hasil Seeder)

| Role | Username | Password | Hak Akses |
|---|---|---|---|
| **Admin** | `Admin` | `Admin12345` | Akses penuh + Manajemen Ruangan, User, Role, Permission, Audit Log |
| **Petugas** | `Petugas` | `Petugas12345` | Kelola Inventaris, Peminjaman Ruangan & Perorangan, Export PDF |
| **Lurah** | `Lurah` | `Lurah12345` | Pemantauan (*View-Only*), Audit Log, & Export PDF |

> **Catatan Keamanan:** Segera ganti password akun default melalui menu **Edit Profil** sebelum aplikasi digunakan di lingkungan produksi.
