<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreatorMediaController extends Controller
{
    public function index(Request $request)
    {
        return MediaResource::collection(
            $request->user('api')->createdMedia()->withCount('users')->orderBy('title')->paginate(10)
        );
    }

    public function show(Request $request, int $media): MediaResource
    {
        return new MediaResource($this->ownedMedia($request->user('api'), $media)->load('users'));
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $file = $data['file'] ?? null;
        unset($data['file']);

        if ($file) {
            $data['file_path'] = $file->store('media', 'public');
        }

        $media = $request->user('api')->createdMedia()->create($data);

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    public function update(StoreMediaRequest $request, int $media): MediaResource
    {
        $media = $this->ownedMedia($request->user('api'), $media);
        $data = $request->validated();
        $file = $data['file'] ?? null;
        unset($data['file']);

        if ($file) {
            $newPath = $file->store('media', 'public');
            if ($media->file_path) {
                Storage::disk('public')->delete($media->file_path);
            }
            $data['file_path'] = $newPath;
        }

        $media->update($data);

        return new MediaResource($media->fresh());
    }

    public function destroy(Request $request, int $media): JsonResponse
    {
        $media = $this->ownedMedia($request->user('api'), $media);

        if ($media->file_path) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return response()->json(['message' => 'Title deleted successfully']);
    }

    private function ownedMedia(User $creator, int $mediaId): Media
    {
        return $creator->createdMedia()->findOrFail($mediaId);
    }
}
