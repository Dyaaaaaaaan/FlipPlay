# FlipPlay API - Modul 5

## Fitur

- JWT register, login, logout, dan profil aktif (`/api/auth/me`).
- Dua role: `user` dan `creator`. Registrasi publik selalu membuat role `user`.
- Katalog media dapat dibaca publik. Perubahan konten hanya bisa dilakukan creator melalui Creator Studio.
- Creator hanya dapat membaca, mengubah, atau menghapus konten miliknya.
- Upload gambar cover disimpan pada disk `public`; validasi menerima JPG, JPEG, PNG, atau WEBP hingga 2 MB.
- File dapat diakses melalui URL `/storage/...` setelah storage link dibuat.

## Instalasi setelah perubahan Modul 5

Jalankan dari folder `api` menggunakan PHP 8.2 atau lebih baru:

```bash
composer require tymon/jwt-auth:^2.3
php artisan vendor:publish --provider="Tymon\\JWTAuth\\Providers\\LaravelServiceProvider"
php artisan jwt:secret
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan config:clear
```

Jangan gunakan `migrate:fresh`; migrasi Modul 5 menambahkan kolom secara aman dan mempertahankan data Modul 4.

## Akun demo lokal

- User: `diandra@flipplay.test` / `password`
- Creator: `creator@flipplay.test` / `password`

Akun creator dibuat/ditetapkan oleh seeder. Endpoint register publik tidak menerima field role agar pengguna baru tidak dapat mengangkat dirinya sendiri menjadi creator.

## Endpoint utama

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/auth/register` | Publik |
| POST | `/api/auth/login` | Publik |
| POST | `/api/auth/logout` | Bearer token |
| GET | `/api/auth/me` | Bearer token |
| GET | `/api/me` | Bearer token |
| GET | `/api/media`, `/api/media/{id}` | Publik |
| GET | `/api/users`, `/api/users/{id}` | Publik |
| GET | `/api/users/{id}/collection` | Publik |
| POST/DELETE | `/api/users/{id}/collection...` | Pemilik akun, Bearer token |
| GET/POST | `/api/creator/media` | Creator |
| GET/PATCH/DELETE | `/api/creator/media/{id}` | Creator pemilik konten |

## Postman

Collection Postman untuk alur terintegrasi Module 6 tersedia di `postman/FlipPlay-Modul6.postman_collection.json`. Panduan menjalankan frontend dan API ada di `README-MODUL6.md`.

