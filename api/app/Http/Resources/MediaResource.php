<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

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
            'creator_id'  => $this->created_by,
            'file_path'   => $this->file_path,
            'file_url'    => $this->file_path ? url('storage/' . ltrim($this->file_path, '/')) : null,
            'collection_status' => $this->whenPivotLoaded('media_user', fn () => $this->pivot->status),
            // Hanya muncul jika relasi sudah di-load (eager loading)
            'users'       => UserResource::collection($this->whenLoaded('users')),
            'users_count' => $this->whenCounted('users'),
        ];
    }
}
