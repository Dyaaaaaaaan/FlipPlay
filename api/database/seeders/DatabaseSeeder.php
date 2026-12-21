<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data awal diambil dari SeedData.php (FlipPlay Modul 3)
        $items = [
            ['Attack on Titan',      'anime',       2013, ['Action', 'Drama'],          87,   9.0],
            ['Crash Landing on You', 'drama',       2019, ['Romance', 'Drama'],         16,   8.9],
            ['One Piece',            'manga',       1997, ['Action', 'Adventure'],      1100, 9.2],
            ['Re:Zero',              'light_novel', 2016, ['Fantasy', 'Psychological'], 33,   8.7],
            ['Fullmetal Alchemist',  'anime',       2009, ['Action', 'Fantasy'],        64,   9.1],
            ['Vagabond',             'manga',       1998, ['Action', 'Historical'],     327,  9.3],
        ];

        foreach ($items as [$title, $type, $year, $genres, $units, $rating]) {
            Media::firstOrCreate(
                ['title' => $title],
                compact('type', 'year', 'genres', 'units', 'rating')
            );
        }

        $diandra = User::firstOrCreate(
            ['email' => 'diandra@flipplay.test'],
            ['name' => 'Diandra', 'password' => 'password']
        );
        User::firstOrCreate(
            ['email' => 'budi@flipplay.test'],
            ['name' => 'Budi', 'password' => 'password']
        );
        $creator = User::firstOrCreate(
            ['email' => 'creator@flipplay.test'],
            ['name' => 'Creator Demo', 'password' => 'password', 'role' => 'creator']
        );
        if ($creator->role !== 'creator') {
            $creator->forceFill(['role' => 'creator'])->save();
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@flipplay.test'],
            ['name' => 'FlipPlay Admin', 'password' => 'password', 'role' => 'admin']
        );
        if ($admin->role !== 'admin') {
            $admin->forceFill(['role' => 'admin'])->save();
        }

        // Koleksi awal Diandra sama seperti SeedData::user() di Modul 3
        $diandra->media()->syncWithoutDetaching(
            Media::whereIn('title', ['Attack on Titan', 'Re:Zero'])->pluck('id')
        );
    }
}
