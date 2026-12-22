<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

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
            $data['file_hash'] = $this->assertUniqueCover($file);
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
            $data['file_hash'] = $this->assertUniqueCover($file, $media->id);
            if ($data['file_hash'] !== $media->file_hash) {
                $newPath = $file->store('media', 'public');
                if ($media->file_path) {
                    Storage::disk('public')->delete($media->file_path);
                }
                $data['file_path'] = $newPath;
            }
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

    private function assertUniqueCover(UploadedFile $file, ?int $exceptMediaId = null): string
    {
        $hash = hash_file('sha256', $file->getRealPath());

        // Backfill hashes for existing covers so old uploads are checked too.
        foreach (Media::query()->whereNotNull('file_path')->whereNull('file_hash')->cursor() as $media) {
            $existingHash = $this->storedFileHash($media->file_path);
            if ($existingHash) {
                $media->forceFill(['file_hash' => $existingHash])->save();
            }
        }

        $duplicate = Media::query()
            ->where('file_hash', $hash)
            ->when($exceptMediaId, fn ($query) => $query->where('id', '<>', $exceptMediaId))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'file' => ['This exact cover image has already been uploaded. Choose a different image.'],
            ]);
        }

        return $hash;
    }

    private function storedFileHash(string $path): ?string
    {
        $stream = null;
        try {
            $stream = Storage::disk('public')->readStream($path);
            if (! is_resource($stream)) {
                return null;
            }

            $context = hash_init('sha256');
            hash_update_stream($context, $stream);

            return hash_final($context);
        } catch (\Throwable) {
            return null;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    private function ownedMedia(User $creator, int $mediaId): Media
    {
        return $creator->createdMedia()->findOrFail($mediaId);
    }
}
