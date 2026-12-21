# FlipPlay API dan Demo Module 6

Frontend statis FlipPlay berada di folder `../src`; API Laravel berada di folder `api`. Module 6 melanjutkan project Module 5 dengan JWT, role `user`/`creator`, Creator Studio, upload cover, katalog berbasis API, dan role `admin` untuk menghapus katalog global.

## Menjalankan di Windows

Gunakan PHP 8.2 atau lebih baru. Jika memakai Laragon, buka Laragon Terminal atau panggil `php.exe` versi terpilih secara langsung.

Terminal API:

```powershell
cd "D:\PRAKTIKUM WEB\M5\FlipPlay\api"
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Jika `.env` belum ada, salin `.env.example`, lalu buat `APP_KEY` dan `JWT_SECRET` sebelum menjalankan migrasi. Jangan jalankan `migrate:fresh` pada project yang sudah memiliki data.

Terminal frontend:

```powershell
cd "D:\PRAKTIKUM WEB\M5\FlipPlay\src"
php -S localhost:5500
```

Buka `http://localhost:5500`. Frontend memakai API `http://127.0.0.1:8000/api` secara default. Konfigurasi API terpusat ada di `../src/api-client.js`.

## Akun demo

| Role | Email | Password |
|---|---|---|
| User | `diandra@flipplay.test` | `password` |
| Creator | `creator@flipplay.test` | `password` |
| Admin | `admin@flipplay.test` | `password` |

Register publik hanya membuat akun ber-role `user`. Akun creator dan admin disediakan oleh seeder.

## Fitur

- User dapat melihat katalog dan menambah atau menghapus media dari koleksi pribadinya.
- Creator dapat membuat, mengubah, dan menghapus konten miliknya, termasuk mengunggah cover.
- Admin dapat melihat ringkasan katalog dan menghapus seluruh media, relasi koleksi, serta cover tersimpan. Aksi global ini memerlukan konfirmasi di halaman Admin.
- CORS lokal dan deployment dikonfigurasi lewat `CORS_ALLOWED_ORIGINS` di `.env`.

Instruksi demo dan endpoint lengkap ada di [`README-MODUL6.md`](README-MODUL6.md). Koleksi Postman ada di [`postman/FlipPlay-Modul6.postman_collection.json`](postman/FlipPlay-Modul6.postman_collection.json).
