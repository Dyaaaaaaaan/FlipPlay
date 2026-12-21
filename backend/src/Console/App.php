<?php

declare(strict_types=1);

namespace FlipPlay\Console;

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\LightNovel;
use FlipPlay\Models\Manga;
use FlipPlay\Models\Media;
use FlipPlay\Models\User;
use FlipPlay\Services\Library;
use FlipPlay\Services\SeedData;

/** Antarmuka terminal FlipPlay: menu interaktif atau simulasi otomatis (--demo). */
class App
{
    private Library $library;
    private User $user;

    public function __construct()
    {
        $this->library = new Library();
        $this->user = new User('Diandra');
    }

    public function run(bool $isDemo): int
    {
        $this->seedData();

        return $isDemo ? $this->runDemo() : $this->runMenu();
    }

    // ================= MODE SIMULASI OTOMATIS =================

    private function runDemo(): int
    {
        $this->printHeader('SIMULASI FLIPPLAY');

        // 1. Menambahkan media ke dalam library
        $this->printSection('1. Menambahkan media ke dalam library');
        $new = new Anime('Frieren: Beyond Journey\'s End', 2023, ['Adventure', 'Fantasy'], 28, 9.3);
        $this->library->add($new);
        echo "Media ditambahkan: {$new->getTitle()} (total: {$this->library->count()})" . PHP_EOL;

        // 2. Menampilkan daftar media yang tersedia
        $this->printSection('2. Daftar media yang tersedia');
        $this->printList($this->library->all());

        // 3. Mencari media berdasarkan judul
        $this->printSection('3. Mencari media berdasarkan judul ("one")');
        $this->printList($this->library->searchByTitle('one'));

        // 4. Menampilkan informasi detail suatu media
        $this->printSection('4. Detail media (ID 3)');
        $detail = $this->library->findById(3);
        echo $detail !== null ? $detail->getDetail() . PHP_EOL : 'Media tidak ditemukan.' . PHP_EOL;

        // 5. Menampilkan koleksi milik pengguna
        $this->printSection('5. Koleksi milik ' . $this->user->getName());
        $this->user->addToCollection($this->library->findById(1));
        $this->user->addToCollection($this->library->findById(4));
        $this->user->addToCollection($new);
        $this->printList($this->user->getCollection());

        echo PHP_EOL . 'Simulasi selesai.' . PHP_EOL;
        return 0;
    }

    // ================= MODE MENU INTERAKTIF =================

    private function runMenu(): int
    {
        while (true) {
            $this->printHeader('FLIPPLAY - Menu Utama');
            echo "1. Tambah media ke library" . PHP_EOL;
            echo "2. Tampilkan daftar media" . PHP_EOL;
            echo "3. Cari media berdasarkan judul" . PHP_EOL;
            echo "4. Detail media" . PHP_EOL;
            echo "5. Koleksi saya" . PHP_EOL;
            echo "6. Tambah media ke koleksi saya" . PHP_EOL;
            echo "0. Keluar" . PHP_EOL;

            $choice = $this->ask('Pilih menu');

            try {
                match ($choice) {
                    '1' => $this->menuAddMedia(),
                    '2' => $this->printList($this->library->all()),
                    '3' => $this->menuSearch(),
                    '4' => $this->menuDetail(),
                    '5' => $this->printList($this->user->getCollection()),
                    '6' => $this->menuAddToCollection(),
                    '0' => $this->exitMenu(),
                    default => print("Pilihan tidak valid." . PHP_EOL),
                };
            } catch (\InvalidArgumentException $e) {
                echo 'Gagal: ' . $e->getMessage() . PHP_EOL;
            }

            if ($choice === '0') {
                return 0;
            }
            $this->ask('Tekan ENTER untuk melanjutkan');
        }
    }

    private function exitMenu(): void
    {
        echo 'Sampai jumpa!' . PHP_EOL;
    }

    private function menuAddMedia(): void
    {
        $type = $this->ask('Tipe (1=Anime, 2=Drama, 3=Manga, 4=Light Novel)');
        $title = $this->ask('Judul');
        $year = (int) $this->ask('Tahun rilis');
        $genres = array_map('trim', explode(',', $this->ask('Genre (pisahkan dengan koma)')));
        $units = (int) $this->ask('Jumlah episode/chapter/volume');
        $rating = (float) $this->ask('Rating (0-10)');

        $media = match ($type) {
            '1' => new Anime($title, $year, $genres, $units, $rating),
            '2' => new Drama($title, $year, $genres, $units, $rating),
            '3' => new Manga($title, $year, $genres, $units, $rating),
            '4' => new LightNovel($title, $year, $genres, $units, $rating),
            default => throw new \InvalidArgumentException('Tipe media tidak dikenal.'),
        };

        $this->library->add($media);
        echo "Berhasil ditambahkan dengan ID {$media->getId()}." . PHP_EOL;
    }

    private function menuSearch(): void
    {
        $keyword = $this->ask('Kata kunci judul');
        $results = $this->library->searchByTitle($keyword);
        echo 'Ditemukan ' . count($results) . ' media.' . PHP_EOL;
        $this->printList($results);
    }

    private function menuDetail(): void
    {
        $id = (int) $this->ask('ID media');
        $media = $this->library->findById($id);
        if ($media === null) {
            throw new \InvalidArgumentException("Media dengan ID {$id} tidak ditemukan.");
        }
        echo $media->getDetail() . PHP_EOL;
    }

    private function menuAddToCollection(): void
    {
        $id = (int) $this->ask('ID media yang ingin dikoleksi');
        $media = $this->library->findById($id);
        if ($media === null) {
            throw new \InvalidArgumentException("Media dengan ID {$id} tidak ditemukan.");
        }
        if ($this->user->hasInCollection($id)) {
            echo 'Media ini sudah ada di koleksi.' . PHP_EOL;
            return;
        }
        $this->user->addToCollection($media);
        echo "\"{$media->getTitle()}\" ditambahkan ke koleksi." . PHP_EOL;
    }

    // ================= DATA AWAL & HELPER TAMPILAN =================

    private function seedData(): void
    {
        $this->library = SeedData::library();
    }

    /** @param Media[] $items */
    private function printList(array $items): void
    {
        if ($items === []) {
            echo '(Tidak ada data)' . PHP_EOL;
            return;
        }
        foreach ($items as $item) {
            echo '  ' . $item->getSummary() . PHP_EOL;
        }
    }

    private function printHeader(string $title): void
    {
        echo PHP_EOL . str_repeat('=', 60) . PHP_EOL;
        echo ' ' . $title . PHP_EOL;
        echo str_repeat('=', 60) . PHP_EOL;
    }

    private function printSection(string $title): void
    {
        echo PHP_EOL . '--- ' . $title . ' ---' . PHP_EOL;
    }

    private function ask(string $prompt): string
    {
        echo $prompt . ': ';
        $line = fgets(STDIN);
        return $line === false ? '0' : trim($line);
    }
}
