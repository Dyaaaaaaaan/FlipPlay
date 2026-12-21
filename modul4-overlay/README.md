# FlipPlay REST API (Laravel 12) - Demo Modul 4

File di folder ini adalah "overlay": salin ke dalam project Laravel 12 baru (struktur folder sama).

## Setup (urut)

```bash
composer create-project laravel/laravel flipplay-api
cd flipplay-api
php artisan install:api          # wajib di Laravel 12, membuat routes/api.php
```

1. Buat database kosong (mis. `flipplay`) di HeidiSQL/phpMyAdmin, lalu isi `.env`:
   `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=flipplay`, `DB_USERNAME=root`, `DB_PASSWORD=`
2. Salin isi folder ini ke project (timpa `app/Models/User.php`, `routes/api.php`, `database/seeders/DatabaseSeeder.php`).
3. Buka `bootstrap/app.php`, ganti blok `withExceptions` agar error API selalu JSON:

```php
use Illuminate\Http\Request;
// ...
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request, \Throwable $e) => $request->is('api/*') || $request->expectsJson()
    );
})
```

4. Jalankan:

```bash
php artisan migrate:fresh --seed
php artisan route:list --path=api    # untuk screenshot/verifikasi saat demo
php artisan serve
```

5. Import `postman/FlipPlay.postman_collection.json` ke Postman (variabel `baseUrl` = `http://127.0.0.1:8000`).
6. Buat repositori GitHub, push seluruh project Laravel.

## Endpoint

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /api/media?search=&type= | daftar + cari judul + pagination | 200 |
| GET | /api/media/{media} | detail + pengguna pengoleksi (whenLoaded) | 200 / 404 |
| POST | /api/media | tambah media (Form Request) | 201 / 422 |
| PATCH | /api/media/{media} | ubah sebagian | 200 / 422 / 404 |
| DELETE | /api/media/{media} | hapus | 200 / 404 |
| GET | /api/users, /api/users/{user} | pengguna + koleksi | 200 |
| GET | /api/users/{user}/collection | koleksi pengguna | 200 |
| POST | /api/users/{user}/collection | custom action `attach()` | 201 / 409 / 422 |
| DELETE | /api/users/{user}/collection/{media} | custom action `detach()` | 200 / 404 |

## Pemetaan ke rubrik

| Rubrik | Lokasi |
|---|---|
| CRUD + status code (20) | `MediaController` |
| Relationship, migration, eager loading (20) | `Media::users()`, `User::media()`, migration `media_user`, `with/load/withCount` |
| Form Request & 422 (15) | `StoreMediaRequest` (POST required, PATCH sometimes, unique ignore), `AddToCollectionRequest` |
| API Resource + whenLoaded (10) | `MediaResource`, `UserResource` |
| Custom action (10) | `UserController::addToCollection / removeFromCollection` |
| Pengujian Postman (5) | folder `postman/` (happy path + failure path) |

## Bahan menjawab pertanyaan (nilai Pemahaman 10%)

- Kenapa `->parameters(['media' => 'media'])`? Laravel menyingularkan "media" jadi "medium"; nama parameter route harus sama dengan nama variabel type-hint agar route model binding jalan.
- Kenapa cek 409 di controller padahal ada unique index? Unique index mencegah data ganda, tetapi tanpa cek, client menerima error 500 dari database. Cek 409 memberi respons yang jelas.
- Kenapa `unique(...)->ignore()` saat PATCH? Supaya media tidak dianggap "duplikat" terhadap dirinya sendiri.
- Kenapa `cascadeOnDelete`? Saat media/pengguna dihapus, baris pivotnya ikut terhapus sehingga tidak ada data yatim.
- Perbedaan `with()` dan `load()`: `with()` saat query awal, `load()` pada model yang sudah diambil.
- Kenapa `whenLoaded`? Relasi hanya muncul di JSON bila sudah di-eager load, jadi tidak memicu query N+1 tersembunyi.
