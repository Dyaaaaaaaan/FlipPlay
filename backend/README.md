# FlipPlay - Prototype Backend Engine (PHP OOP, CLI)

Demo Praktikum Pemrograman Web Modul 3 - PHP Prosedural & PHP OOP.
Prototipe berbasis terminal untuk studi kasus **FlipPlay** (katalog Anime, Drama, Manga, dan Light Novel).

## Cara menjalankan

```bash
php index.php            # menu interaktif
php index.php --demo     # simulasi otomatis 5 langkah (untuk presentasi)
```

Membutuhkan PHP 8.1 atau lebih baru (diuji dengan PHP 8.3).

## Struktur folder

```
flipplay-demo/
├── index.php                  # entry point + autoloader (namespace -> path)
└── src/
    ├── Models/
    │   ├── Media.php          # abstract class (base class semua media)
    │   ├── Anime.php          # extends Media  (unit: episode)
    │   ├── Drama.php          # extends Media  (unit: episode)
    │   ├── Manga.php          # extends Media  (unit: chapter)
    │   ├── LightNovel.php     # extends Media  (unit: volume)
    │   └── User.php           # pengguna + koleksi media
    ├── Services/
    │   └── Library.php        # simpan, cari, dan tampilkan media
    └── Console/
        └── App.php            # antarmuka terminal (menu & simulasi)
```

## Pemenuhan ketentuan demo

| Ketentuan | Implementasi |
|---|---|
| Minimal tiga class | `Media`, `Anime`, `Drama`, `Manga`, `LightNovel`, `User`, `Library`, `App` |
| Constructor `__construct` | `Media::__construct()` (validasi judul & rating), `User`, `Anime` dst. |
| Property dan method | Property `title`, `genres`, `rating`, dst.; method `searchByTitle()`, `getDetail()`, dst. |
| Access modifier tepat | `private` untuk data internal, `protected` untuk `getUnitLabel()`, `public` untuk API |
| Inheritance | `Anime`, `Drama`, `Manga`, `LightNovel` mewarisi `Media`; `getType()` & `getUnitCount()` di-override |
| Type hinting & return type | Semua parameter dan method memakai type hint serta return type |
| Namespace | `FlipPlay\Models`, `FlipPlay\Services`, `FlipPlay\Console` |
| File utama `index.php` | Entry point; autoloader memuat class sesuai namespace |

## Simulasi yang dijalankan (`--demo`)

1. Menambahkan media ke library (`Library::add()`)
2. Menampilkan daftar media yang tersedia (`Library::all()`)
3. Mencari media berdasarkan judul (`Library::searchByTitle()`)
4. Menampilkan detail media (`Media::getDetail()`)
5. Menampilkan koleksi milik pengguna (`User::getCollection()`)

## Konsep OOP yang digunakan (untuk bahan penjelasan)

- **Encapsulation**: data dilindungi dengan `private`; akses hanya lewat getter dan method.
- **Inheritance & polymorphism**: `Media::getType()` dan `getUnitCount()` berbeda di tiap subclass, tetapi `getSummary()` dan `getDetail()` cukup ditulis sekali di base class.
- **Abstract class**: `Media` tidak bisa dibuat langsung; subclass wajib mengisi method abstrak.
- **Autoloading**: class dimuat otomatis dari namespace tanpa `require` manual.
