# FlipPlay

FlipPlay adalah demo katalog anime, drama, manga, dan light novel. Project ini melanjutkan Modul 5 dengan menghubungkan frontend ke API Laravel memakai JWT, role, koleksi user, Creator Studio, upload cover, serta dashboard admin.

## Teknologi

- Frontend: HTML, JavaScript, Tailwind CSS
- API: Laravel 12 dan PHP 8.2+
- Autentikasi: JWT (`tymon/jwt-auth`)
- Database lokal: SQLite

## Menjalankan secara lokal

Pastikan PHP 8.2 atau lebih baru dan Composer tersedia. Node.js/npm hanya diperlukan jika ingin membangun ulang CSS. API dan frontend dijalankan pada dua terminal terpisah.

### 1. Jalankan API

Di PowerShell, dari folder project:

```powershell
cd api
```

Jalankan setup awal berikut satu kali. Perintah pertama hanya membuat `.env` jika belum ada, jadi konfigurasi lokal yang sudah dibuat tidak tertimpa:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
php artisan key:generate
php artisan jwt:secret
```

Lalu siapkan database dan jalankan API:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Jika `storage:link` memberi tahu bahwa link sudah ada, lanjutkan saja. Jangan gunakan `migrate:fresh` pada database yang berisi data.

### 2. Jalankan frontend

Buka terminal kedua dari folder project:

```powershell
cd src
php -S localhost:5500
```

Buka [http://localhost:5500](http://localhost:5500). Biarkan kedua server tetap berjalan.

Frontend memakai `http://127.0.0.1:8000/api` sebagai API base URL. Pengaturan terpusat berada di [`src/api-client.js`](src/api-client.js). Origin frontend lokal diizinkan oleh konfigurasi CORS API.

### Laragon dan versi PHP

Gunakan PHP 8.2 atau lebih baru. Jika PowerShell masih menemukan versi PHP lama, buka Laragon Terminal atau jalankan `php.exe` versi Laragon dengan path lengkap. Pastikan `php -v` menunjukkan PHP 8.2+ sebelum menjalankan Artisan.

## Akun demo

Seeder membuat akun berikut dengan password `password`:

| Role | Email | Akses utama |
|---|---|---|
| User | `diandra@flipplay.test` | Melihat katalog dan mengelola koleksi pribadi |
| Creator | `creator@flipplay.test` | Mengelola konten miliknya di Creator Studio |
| Admin | `admin@flipplay.test` | Melihat ringkasan dan menghapus katalog global |

Pendaftaran publik hanya membuat akun dengan role `user`.

## Fitur utama

- Katalog publik dengan pencarian, filter kategori, dan cover dari URL API.
- User dapat menambahkan atau menghapus media dari koleksi pribadinya.
- User dapat memberi status koleksi: ingin ditonton, sedang diikuti, atau selesai.
- Creator dapat membuat, mengedit, dan menghapus kontennya, serta mengunggah cover JPG, PNG, atau WEBP hingga 2 MB.
- Konten terbaru yang dibuat creator tampil di beranda.
- Admin dapat menghapus semua media katalog, relasi koleksi, dan cover tersimpan. Aksi ini memerlukan frasa konfirmasi `HAPUS SEMUA` dan dialog browser.
- Logout mencabut token JWT aktif.

## Dokumentasi dan pengujian API

- Panduan lengkap dan daftar endpoint: [`api/README-MODUL6.md`](api/README-MODUL6.md)
- Dokumentasi API: [`api/README.md`](api/README.md)
- Postman Collection: [`api/postman/FlipPlay-Modul6.postman_collection.json`](api/postman/FlipPlay-Modul6.postman_collection.json)

Import Postman Collection, lalu jalankan request login untuk menyimpan token. Akun demo dan `baseUrl` lokal sudah tersedia sebagai collection variables.

## Catatan

Deployment bersifat opsional. Untuk deployment, set `APP_URL`, `CORS_ALLOWED_ORIGINS`, API base URL frontend, dan pastikan storage publik persisten. Jangan gunakan wildcard CORS untuk API yang memakai JWT.
