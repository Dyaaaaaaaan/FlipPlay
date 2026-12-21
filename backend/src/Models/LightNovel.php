<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/** Light Novel: media berbasis volume. */
final class LightNovel extends Media
{
    private int $volumes;

    /**
     * @param string[] $genres
     */
    public function __construct(string $title, int $year, array $genres, int $volumes, float $rating = 0.0)
    {
        parent::__construct($title, $year, $genres, $rating);
        $this->volumes = max(0, $volumes);
    }

    public function getType(): string
    {
        return 'Light Novel';
    }

    protected function getUnitLabel(): string
    {
        return 'volume';
    }

    public function getUnitCount(): int
    {
        return $this->volumes;
    }
}
