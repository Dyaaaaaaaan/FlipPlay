<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    // Nama tabel ditulis eksplisit agar tidak bergantung pada pluralisasi otomatis ("media")
    protected $table = 'media';

    protected $fillable = ['title', 'type', 'year', 'genres', 'rating', 'units'];

    protected $casts = [
        'genres' => 'array',
        'year'   => 'integer',
        'rating' => 'float',
        'units'  => 'integer',
    ];

    /** Relasi many-to-many: satu media bisa dikoleksi banyak pengguna. */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }

    /** Query scope: filter judul (dipakai di endpoint index). */
    public function scopeSearchTitle(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn ($q) => $q->where('title', 'like', '%' . $keyword . '%'));
    }
}
