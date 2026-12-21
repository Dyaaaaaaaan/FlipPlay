<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/** Pengguna FlipPlay beserta koleksi media miliknya. */
class User
{
    private string $name;

    /** @var array<int, Media> Koleksi dengan key berupa id media. */
    private array $collection = [];

    public function __construct(string $name)
    {
        $this->name = trim($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addToCollection(Media $media): void
    {
        $this->collection[$media->getId()] = $media;
    }

    public function hasInCollection(int $mediaId): bool
    {
        return isset($this->collection[$mediaId]);
    }

    /** @return Media[] */
    public function getCollection(): array
    {
        return array_values($this->collection);
    }

    public function countCollection(): int
    {
        return count($this->collection);
    }
}
