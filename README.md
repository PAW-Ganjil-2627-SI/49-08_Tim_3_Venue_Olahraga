# Venue Olahraga - Modul Pelanggan & Member

Aplikasi web venue lapangan olahraga (Laravel) dengan login, register,
peran admin dan user, middleware role, dan CRUD pelanggan.

## Cara menjalankan

1. Buat database kosong bernama `venue_olahraga` di MySQL.
2. Jalankan perintah berikut di folder project:

    composer install
    copy .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve

3. Buka http://127.0.0.1:8000

## Akun uji

| Role  | Email            | Password   |
|-------|------------------|------------|
| Admin | admin@venue.test | admin12345 |
| User  | user@venue.test  | user12345  |

## Fitur

- Login dan register (akun baru otomatis berperan user)
- Middleware `role` untuk membatasi halaman admin
- CRUD pelanggan (khusus admin): tambah, lihat, ubah, hapus, cari, filter level
- Profil: user bisa mengubah data dirinya sendiri
Anggota: Cantika