<?php

declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Media;

/** Perpustakaan media FlipPlay: menyimpan, mencari, dan menampilkan media. */
class Library
{
    /** @var Media[] */
    private array $items = [];

    public function add(Media $media): void
    {
        $this->items[$media->getId()] = $media;
    }

    public function findById(int $id): ?Media
    {
        return $this->items[$id] ?? null;
    }

    /** @return Media[] */
    public function all(): array
    {
        return array_values($this->items);
    }

    /** @return Media[] */
    public function searchByTitle(string $keyword): array
    {
        if (trim($keyword) === '') {
            return [];
        }
        return array_values(array_filter(
            $this->items,
            fn (Media $media): bool => $media->matchesTitle($keyword)
        ));
    }

    public function count(): int
    {
        return count($this->items);
    }
}
