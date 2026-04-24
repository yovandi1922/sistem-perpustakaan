# Sistem Perpustakaan Sederhana (Laravel)

Project ini adalah aplikasi web perpustakaan sederhana berbasis Laravel (MVC) dengan Blade + Bootstrap.

## Fitur Utama
- Login sederhana (Admin & User)
- Sign up / registrasi user baru
- Approval akun user oleh admin
- CRUD data buku (Admin)
- CRUD data anggota (Admin)
- Approval pengajuan pinjam user oleh admin
- Transaksi peminjaman buku (Admin)
- Input alamat dan nomor telepon wajib saat registrasi user
- Tenggat waktu peminjaman (due date) + indikator keterlambatan
- Notifikasi sederhana untuk status approval dan keterlambatan
- Pengembalian buku dengan update stok otomatis (Admin)
- Validasi input form
- Notifikasi success/error

## Struktur Data
- users: id, name, email, password, role
- books: id, title, author, publisher, year, stock
- members: id, name, address, phone
- loans: id, member_id, book_id, loan_date, return_date, status

## Struktur Folder Penting
- `app/Models` model + relasi
- `app/Http/Controllers` controller per fitur
- `resources/views` blade (auth, dashboard, buku, anggota, transaksi)
- `routes/web.php` route aplikasi
- `database/migrations` skema database
- `database/seeders` data dummy

## Instalasi (Windows - XAMPP/Laragon)
1. Masuk ke folder project.
2. Install dependency:

```bash
composer install
npm install
npm run build
```

3. Buat file environment dan app key:

```bash
copy .env.example .env
php artisan key:generate
```

4. Atur koneksi database pada file `.env`:
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=db_perpus`
- `DB_USERNAME=root`
- `DB_PASSWORD=`

5. Buat database (contoh: `db_perpus`) di MySQL.
6. Jalankan migration + seeder:

```bash
php artisan migrate --seed
```

7. Jalankan aplikasi:

```bash
php artisan serve
```

8. Buka di browser: `http://localhost:8000`

## Akun Dummy
- Admin: admin@perpus.test / admin123
- User: user@perpus.test / user123

## Hak Akses
- Admin: akses penuh ke semua menu manajemen (buku, anggota, transaksi).
- User: sign up, login setelah akun di-approve admin, melihat katalog buku (read-only), mengajukan pinjam buku, dan melihat riwayat pinjaman pribadi.

## Alur Approval
- User sign up: akun dibuat dengan status nonaktif (pending approval admin).
- Admin approve akun melalui menu Approval User.
- User dapat login setelah akun aktif.
- User mengajukan pinjam buku dari katalog.
- Admin approve atau tolak pengajuan pinjaman di menu Transaksi.
- Stok buku berkurang hanya saat pengajuan disetujui.
- Saat disetujui, sistem memberi tenggat peminjaman default 7 hari.

## Catatan
- Tidak perlu install Laravel UI/Breeze karena auth sudah dibuat custom.
- Jika tabel sudah pernah dibuat sebelumnya, gunakan:

```bash
php artisan migrate:fresh --seed
```
