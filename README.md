# Sistem Informasi Kepegawaian & Penggajian (Laravel)

Aplikasi web manajemen kepegawaian, penggajian, dan pelaporan berbasis Laravel (PHP).

## Fitur Utama

1. **Autentikasi (Login & Logout)**
   - Login berbasis session menggunakan Laravel Auth (`/login`, `/logout`).
   - Proteksi seluruh halaman manajemen dengan middleware `auth`.
   - Akun demo bawaan seeder:
     - **Admin**: `admin@kepegawaian.test` / `password`
     - **Staff HR**: `hr@kepegawaian.test` / `password`

2. **Dashboard Ringkasan**
   - Total pegawai & jumlah pegawai aktif.
   - Total pengeluaran gaji bulan berjalan, jumlah slip lunas, dan jumlah slip menunggu pembayaran.
   - Grafik distribusi pegawai per departemen dan transaksi gaji terbaru.

3. **Data Pegawai (CRUD)**
   - Pencarian berdasarkan nama, NIP, jabatan, atau email.
   - Filter berdasarkan departemen, status kepegawaian (`Tetap`, `Kontrak`, `Magang`), dan keaktifan.
   - Detail profil pegawai lengkap beserta riwayat penggajiannya.

4. **Penggajian (Payroll & Slip Gaji)**
   - Input gaji manual dengan pengisian otomatis gaji pokok & tunjangan acuan pegawai serta pratinjau total gaji bersih secara langsung.
   - **Generate Gaji Massal** otomatis untuk seluruh pegawai aktif pada periode bulan & tahun tertentu.
   - Pencegahan duplikasi slip gaji untuk pegawai dan periode yang sama.
   - Halaman **Slip Gaji** siap cetak / simpan sebagai PDF (`/payrolls/{id}/slip`).

5. **Laporan Penggajian & Kepegawaian**
   - Filter laporan per bulan/semua bulan, tahun, departemen, dan status pembayaran.
   - Ringkasan total gaji pokok, tunjangan/bonus/lembur, potongan, dan total gaji bersih (Lunas vs Belum Dibayar).
   - Tabel rekapitulasi gaji per departemen dan tabel rincian slip gaji.
   - **Cetak / Simpan PDF** format laporan resmi (`/reports/print`).
   - **Export CSV** laporan gaji (`/reports/export-csv`) dan laporan data pegawai (`/reports/export-employees-csv`).

## Menjalankan Aplikasi Secara Lokal

Pastikan PHP (>= 8.3) memiliki ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, dan `fileinfo` aktif di `php.ini`.

```bash
cd sistem-kepegawaian
php artisan migrate --seed
php artisan serve
```

Lalu buka browser ke `http://127.0.0.1:8000` (atau gunakan akun demo pada halaman login).

## Menjalankan Pengujian

```bash
php artisan test
```
