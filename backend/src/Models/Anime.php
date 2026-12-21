<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/** Anime: media berbasis episode. Mewarisi seluruh perilaku dari Media. */
final class Anime extends Media
{
    private int $episodes;

    /**
     * @param string[] $genres
     */
    public function __construct(string $title, int $year, array $genres, int $episodes, float $rating = 0.0)
    {
        parent::__construct($title, $year, $genres, $rating);
        $this->episodes = max(0, $episodes);
    }

    public function getType(): string
    {
        return 'Anime';
    }

    protected function getUnitLabel(): string
    {
        return 'episode';
    }

    public function getUnitCount(): int
    {
        return $this->episodes;
    }
}
