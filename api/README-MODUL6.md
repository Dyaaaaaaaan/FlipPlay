# FlipPlay — Demo Module 6

Module 6 menyambungkan frontend FlipPlay pada folder `../src` ke API Laravel Module 5. Backend JWT, role `user`/`creator`, endpoint Creator Studio, dan penyimpanan cover menggunakan backend yang sudah ada. Role `admin` khusus mengelola katalog global.

## Jalankan demo lokal

Pastikan PHP 8.2+ dan Composer tersedia. Di terminal pertama, jalankan API:

```bash
cd api
copy .env.example .env
composer install
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Perintah `copy` ditujukan untuk Windows PowerShell/CMD. Jangan jalankan `migrate:fresh`, karena migrasi Module 5 memperluas database yang sudah ada.

Di terminal kedua, sajikan frontend statis dari folder `src`:

```bash
cd src
php -S localhost:5500
```

Buka `http://localhost:5500`. API base URL dikonfigurasi terpusat di `src/api-client.js`, default `http://127.0.0.1:8000/api`. Untuk override tanpa mengubah file, buka halaman dengan `?api=https://api-domain.example/api` atau set `localStorage.setItem('flipplay_api_base', 'https://api-domain.example/api')` dari console browser.

## Akun demo

Seeder membuat data contoh dan akun lokal untuk role `user`, `creator`, dan `admin`. Kredensial seed tidak dicantumkan di dokumentasi publik. Pendaftaran publik selalu membuat akun dengan role `user`; role creator dan admin hanya diberikan melalui seeder atau perubahan di backend.

Jangan jalankan seeder demo di production. Jika akun demo pernah dibuat di environment publik, ganti atau hapus kredensialnya sebelum membagikan URL aplikasi.

## Alur demo

1. Buka katalog untuk melihat konten publik dari API.
2. Masuk sebagai user untuk menambah atau menghapus media melalui tombol pada kartu katalog. Akun demo `diandra@flipplay.test` sudah memiliki Attack on Titan dan Re:Zero di koleksinya dari data seeder Module 3; akun user yang baru didaftarkan mulai dengan koleksi kosong.
3. Coba membuka `creator.html` saat login sebagai user; halaman menolak akses. Akses langsung ke endpoint creator juga dijaga oleh middleware API.
4. Keluar, lalu masuk sebagai `creator@flipplay.test`.
5. Tambahkan konten dan pilih gambar cover; konten tersimpan ke API dan muncul di katalog.
6. Edit atau hapus konten yang dibuat akun creator tersebut.
7. Logout mengirim `POST /api/auth/logout`, menghapus token di browser, dan request protected selanjutnya ditolak API.
8. Admin dapat melihat ringkasan katalog dan menghapus seluruh media, relasi koleksi, serta cover tersimpan setelah mengetik `DELETE ALL` dan mengonfirmasi dialog.

## Daftar endpoint

Semua endpoint mengembalikan JSON. Endpoint bertanda **Bearer** membutuhkan `Authorization: Bearer <access_token>`. Role dicek server di setiap request.

| Method | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | `/api/auth/register` | Publik | Buat user baru (`name`, `email`, `password`) |
| POST | `/api/auth/login` | Publik | Login dan menerima JWT |
| POST | `/api/auth/logout` | Bearer | Cabut token aktif |
| GET | `/api/auth/me` | Bearer | Profil dan role akun aktif |
| GET | `/api/media?search=&type=` | Publik | Katalog, pencarian, filter, dan pagination |
| GET | `/api/media/{id}` | Publik | Detail media beserta `file_url` |
| GET | `/api/users` | Publik | Daftar user |
| GET | `/api/users/{id}/collection` | Publik | Koleksi user |
| POST | `/api/users/{id}/collection` | Bearer pemilik akun | Tambahkan `media_id` ke koleksi |
| PATCH | `/api/users/{id}/collection/{media}` | Bearer pemilik akun | Ubah status koleksi (`want`, `watching`, `completed`) |
| DELETE | `/api/users/{id}/collection/{media}` | Bearer pemilik akun | Hapus media dari koleksi |
| GET | `/api/creator/media` | Bearer creator | Daftar konten creator aktif |
| POST | `/api/creator/media` | Bearer creator | Buat konten; JSON atau `multipart/form-data` |
| GET | `/api/creator/media/{id}` | Bearer pemilik konten | Detail konten sendiri |
| PUT/PATCH | `/api/creator/media/{id}` | Bearer pemilik konten | Ubah konten. Untuk upload multipart gunakan POST dengan field `_method=PATCH` |
| DELETE | `/api/creator/media/{id}` | Bearer pemilik konten | Hapus konten dan file cover |
| GET | `/api/admin/catalog` | Bearer admin | Ringkasan jumlah media dan file cover |
| DELETE | `/api/admin/catalog` | Bearer admin | Hapus seluruh media katalog, relasi koleksi, dan cover tersimpan |

Field media: `title`, `type` (`anime`, `drama`, `manga`, `light_novel`), `year`, `genres[]`, `rating`, `units`, dan opsional `file`. Cover menerima JPG/JPEG/PNG/WEBP maksimal 2 MB. Gambar cover yang sama persis ditolak meskipun nama filenya berbeda. URL file publik ada di `data.file_url` setelah `php artisan storage:link`.

Penghapusan katalog global hanya bisa dilakukan oleh admin. User dan creator tidak dapat memanggil endpoint ini; tombol UI juga meminta frasa konfirmasi dan dialog sebelum mengirim permintaan DELETE.

## CORS dan deployment (opsional)

`api/config/cors.php` membaca daftar origin dari `CORS_ALLOWED_ORIGINS` di `api/.env`, dipisahkan koma. Untuk deployment, set daftar itu ke origin frontend production yang tepat, set `APP_URL` ke URL backend publik, lalu jalankan `php artisan config:cache`. Jangan masukkan wildcard untuk deployment yang menggunakan JWT. Pastikan folder storage publik persisten dan URL file dapat diakses dari browser.

Deployment bersifat opsional. Untuk nilai tambah, deploy API dan frontend ke URL publik, set `CORS_ALLOWED_ORIGINS` ke origin frontend, dan ubah API base URL frontend ke URL backend production.

## Postman

Import [`postman/FlipPlay-Modul6.postman_collection.json`](postman/FlipPlay-Modul6.postman_collection.json). Collection variables memakai akun demo seed dan login request menyimpan JWT otomatis. Untuk endpoint upload, pilih file lokal pada field `file` bertipe file.
