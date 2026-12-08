# SIPEMAS DESA — Aplikasi Pengaduan Masyarakat Desa

**SIPEMAS DESA (Sistem Informasi Pengaduan Masyarakat Desa)** adalah aplikasi web berbasis Laravel untuk mengelola laporan dan aspirasi warga desa kepada pemerintah desa secara terstruktur, transparan, dan terdokumentasi.

Proyek ini dibuat untuk memenuhi **Tugas Projek Akhir Pemrograman Web 2 (22TIF0433)** — Program Studi S1 Teknik Informatika, Universitas Pamulang (Pilihan Judul No. 3: *Aplikasi Pengaduan Masyarakat/Mahasiswa*).

---

## Identitas Mahasiswa & Mata Kuliah

| Keterangan | Informasi |
| :--- | :--- |
| **Nama** | Perdian Agustaf |
| **NIM** | 231011403435 |
| **Program Studi** | S1 Teknik Informatika, Universitas Pamulang |
| **Mata Kuliah** | Pemrograman Web 2 (22TIF0433), 3 SKS |
| **Semester / Kelas** | 7 / 07TPLP... |
| **Dosen Pengampu** | Jaka Sutresna, S.Kom., M.Kom. |
| **Judul Proyek** | Aplikasi Pengaduan Masyarakat/Mahasiswa (SIPEMAS DESA) |

---

## Fitur Utama

1. **Autentikasi & Multi-Role (`admin`, `petugas`, `pelapor`)**
   - Registrasi akun pelapor, login, logout, dan pembatasan hak akses berbasis middleware role.
2. **Manajemen Aduan (CRUD) & Lampiran**
   - Pelapor dapat mengirim aduan lengkap dengan kategori, lokasi, deskripsi, dan unggah lampiran bukti (`JPG`, `PNG`, `PDF`).
   - Nomor tiket otomatis (`ADU-YYYYMMDD-XXXX`).
   - Aduan berstatus `Menunggu` masih dapat diubah atau dihapus oleh pelapor.
3. **Pelacakan Status Tiket Publik (`/cek-tiket`)**
   - Pengguna dapat melacak progres aduan berdasarkan nomor tiket.
4. **Tanggapan & Pembaruan Status**
   - Admin dan Petugas dapat memberikan tanggapan tindak lanjut serta mengubah status tiket (`Menunggu`, `Diproses`, `Selesai`, `Ditolak`).
5. **Manajemen Master Data (Khusus Admin)**
   - Kelola Kategori Aduan dan Kelola Pengguna (Admin, Petugas, Pelapor).
6. **Rekapitulasi & Cetak Laporan PDF**
   - Filter laporan berdasarkan rentang tanggal, kategori, dan status, lalu ekspor langsung ke dokumen PDF menggunakan `barryvdh/laravel-dompdf`.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 11
- **Database:** MySQL / MariaDB (tersedia juga dukungan SQLite untuk pengujian cepat)
- **Frontend:** Laravel Blade + Bootstrap 5.3 + Bootstrap Icons
- **PDF Generator:** `barryvdh/laravel-dompdf`

---

## Langkah Instalasi

1. **Clone repositori & masuk ke folder proyek**
   ```bash
   git clone https://github.com/agustafperdian14-rgb/SIPEMAS.git
   cd SIPEMAS
   ```

2. **Instal dependensi Composer**
   ```bash
   composer install
   ```

3. **Salin file `.env.example` menjadi `.env`**
   ```bash
   cp .env.example .env
   ```
   *(Di Windows PowerShell: `copy .env.example .env`)*

4. **Konfigurasi database MySQL di file `.env`**
   Buat database baru di MySQL/phpMyAdmin bernama `db_pengaduan`, lalu sesuaikan `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_pengaduan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate key, symlink storage, migrasi & seeder**
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Login Contoh (Hasil Seeder)

Semua akun demo di bawah ini menggunakan password: **`password123`**

| Role | Email | Hak Akses |
| :--- | :--- | :--- |
| **Admin** | `admin@sipemas.test` | Kelola semua aduan, tanggapan, laporan PDF, kategori, & pengguna |
| **Petugas** | `petugas@sipemas.test` | Lihat semua aduan, beri tanggapan & ubah status, lihat & cetak laporan PDF |
| **Pelapor** | `pelapor@sipemas.test` | Kirim aduan baru, unggah lampiran, lihat status & tanggapan aduan sendiri |
| **Pelapor 2** | `ahmad@sipemas.test` | Akun pelapor tambahan untuk pengujian isolasi data |
