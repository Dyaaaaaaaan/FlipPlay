<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * GET /api/media?search=one&type=manga
     */
    public function index(Request $request)
    {
        $media = Media::query()
            ->searchTitle($request->query('search'))
            ->when(
                $request->query('type'),
                fn ($q, $type) => $q->where('type', $type)
            )
            ->withCount('users')
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    /**
     * GET /api/media/{medium}
     */
    public function show(Media $medium)
    {
        $medium->load('users');

        return new MediaResource($medium);
    }

    /**
     * POST /api/media
     */
    public function store(StoreMediaRequest $request)
    {
        $medium = Media::create($request->validated());

        return (new MediaResource($medium))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PUT/PATCH /api/media/{medium}
     */
    public function update(StoreMediaRequest $request, Media $medium)
    {
        $medium->update($request->validated());

        return new MediaResource($medium->fresh());
    }

    /**
     * DELETE /api/media/{medium}
     */
    public function destroy(Media $medium): JsonResponse
    {
        $medium->delete();

        return response()->json([
            'message' => 'Title deleted successfully'
        ]);
    }
}
