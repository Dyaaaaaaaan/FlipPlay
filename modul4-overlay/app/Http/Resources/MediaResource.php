<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'type'        => $this->type,
            'year'        => $this->year,
            'genres'      => $this->genres,
            'rating'      => $this->rating,
            'units'       => $this->units,
            // Hanya muncul jika relasi sudah di-load (eager loading)
            'users'       => UserResource::collection($this->whenLoaded('users')),
            'users_count' => $this->whenCounted('users'),
        ];
    }
}
