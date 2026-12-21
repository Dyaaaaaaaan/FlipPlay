<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /** GET /api/media?search=one&type=manga */
    public function index(Request $request)
    {
        $media = Media::query()
            ->searchTitle($request->query('search'))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->withCount('users')
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    /** GET /api/media/{media} - detail + pengguna yang mengoleksi (eager loading) */
    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    /** POST /api/media */
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /** PATCH /api/media/{media} */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return new MediaResource($media->fresh());
    }

    /** DELETE /api/media/{media} - baris pivot ikut terhapus (cascadeOnDelete) */
    public function destroy(Media $media): JsonResponse
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
