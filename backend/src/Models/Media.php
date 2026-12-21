<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * Base class untuk semua jenis media FlipPlay (Anime, Drama, Manga, Light Novel).
 * Property dibuat private/protected agar data hanya bisa diakses lewat method.
 */
abstract class Media
{
    private static int $nextId = 1;

    private int $id;
    private string $title;
    private int $year;
    /** @var string[] */
    private array $genres;
    private float $rating;

    /**
     * @param string[] $genres
     */
    public function __construct(string $title, int $year, array $genres, float $rating = 0.0)
    {
        if (trim($title) === '') {
            throw new \InvalidArgumentException('Judul media tidak boleh kosong.');
        }
        if ($rating < 0 || $rating > 10) {
            throw new \InvalidArgumentException('Rating harus di antara 0 dan 10.');
        }

        $this->id = self::$nextId++;
        $this->title = trim($title);
        $this->year = $year;
        $this->genres = array_values($genres);
        $this->rating = $rating;
    }

    // ----- Getter (public) -----

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    /** @return string[] */
    public function getGenres(): array
    {
        return $this->genres;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    // ----- Method yang wajib diisi subclass -----

    /** Nama kategori media, misalnya "Anime" atau "Manga". */
    abstract public function getType(): string;

    /** Satuan isi media, misalnya "episode" atau "chapter". */
    abstract protected function getUnitLabel(): string;

    /** Jumlah unit (episode/chapter/volume). */
    abstract public function getUnitCount(): int;

    // ----- Method umum -----

    /** Ringkasan satu baris untuk daftar. */
    public function getSummary(): string
    {
        return sprintf(
            '[%d] %s (%s, %d) - %s | %s %s | Rating %.1f',
            $this->id,
            $this->title,
            $this->getType(),
            $this->year,
            implode(', ', $this->genres),
            $this->getUnitCount(),
            $this->getUnitLabel(),
            $this->rating
        );
    }

    /** Detail lengkap, dipakai pada menu "detail media". */
    public function getDetail(): string
    {
        return implode(PHP_EOL, [
            "Judul   : {$this->title}",
            "Tipe    : {$this->getType()}",
            "Tahun   : {$this->year}",
            "Genre   : " . implode(', ', $this->genres),
            "Isi     : {$this->getUnitCount()} {$this->getUnitLabel()}",
            "Rating  : " . number_format($this->rating, 1),
        ]);
    }

    /** Dipakai untuk pencarian judul (case-insensitive). */
    public function matchesTitle(string $keyword): bool
    {
        return str_contains(mb_strtolower($this->title), mb_strtolower(trim($keyword)));
    }

    /** Representasi array untuk dikirim sebagai JSON ke front-end. */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->getType(),
            'year' => $this->year,
            'genres' => $this->genres,
            'rating' => $this->rating,
            'units' => $this->getUnitCount(),
            'unitLabel' => $this->getUnitLabel(),
        ];
    }
}
