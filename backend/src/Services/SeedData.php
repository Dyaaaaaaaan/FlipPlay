<?php

declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\LightNovel;
use FlipPlay\Models\Manga;
use FlipPlay\Models\User;

/** Data awal katalog FlipPlay, dipakai oleh CLI maupun API. */
final class SeedData
{
    public static function library(): Library
    {
        $library = new Library();
        $library->add(new Anime('Attack on Titan', 2013, ['Action', 'Drama'], 87, 9.0));
        $library->add(new Drama('Crash Landing on You', 2019, ['Romance', 'Drama'], 16, 8.9));
        $library->add(new Manga('One Piece', 1997, ['Action', 'Adventure'], 1100, 9.2));
        $library->add(new LightNovel('Re:Zero', 2016, ['Fantasy', 'Psychological'], 33, 8.7));
        return $library;
    }

    /** Pengguna contoh dengan dua media di koleksinya. */
    public static function user(Library $library): User
    {
        $user = new User('Diandra');
        $user->addToCollection($library->findById(1));
        $user->addToCollection($library->findById(4));
        return $user;
    }
}
