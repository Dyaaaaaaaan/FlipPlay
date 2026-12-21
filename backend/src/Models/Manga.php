<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/** Manga: media berbasis chapter. */
final class Manga extends Media
{
    private int $chapters;

    /**
     * @param string[] $genres
     */
    public function __construct(string $title, int $year, array $genres, int $chapters, float $rating = 0.0)
    {
        parent::__construct($title, $year, $genres, $rating);
        $this->chapters = max(0, $chapters);
    }

    public function getType(): string
    {
        return 'Manga';
    }

    protected function getUnitLabel(): string
    {
        return 'chapter';
    }

    public function getUnitCount(): int
    {
        return $this->chapters;
    }
}
