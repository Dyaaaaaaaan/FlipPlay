<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /** GET /api/users */
    public function index()
    {
        return UserResource::collection(User::withCount('media')->paginate(10));
    }

    /** GET /api/users/{user} - detail pengguna beserta koleksinya */
    public function show(User $user)
    {
        return new UserResource($user->load('media'));
    }

    /** GET /api/users/{user}/collection - hanya daftar media milik pengguna */
    public function collection(User $user)
    {
        return MediaResource::collection($user->media()->orderBy('title')->get());
    }

    /** POST /api/users/{user}/collection  body: { "media_id": 1 } */
    public function addToCollection(AddToCollectionRequest $request, User $user): JsonResponse
    {
        if ($request->user('api')->id !== $user->id) {
            return response()->json(['message' => 'Tidak boleh mengubah koleksi pengguna lain'], 403);
        }

        $mediaId = $request->validated()['media_id'];

        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        $user->media()->attach($mediaId, ['status' => 'want']);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi',
            'data'    => new MediaResource(Media::find($mediaId)),
        ], 201);
    }

    /** PATCH /api/users/{user}/collection/{media} */
    public function updateCollectionStatus(\Illuminate\Http\Request $request, User $user, Media $media): JsonResponse
    {
        if ($request->user('api')->id !== $user->id) {
            return response()->json(['message' => 'Tidak boleh mengubah koleksi pengguna lain'], 403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:want,watching,completed'],
        ]);

        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->updateExistingPivot($media->id, ['status' => $data['status']]);

        return response()->json(['message' => 'Status koleksi berhasil diperbarui']);
    }

    /** DELETE /api/users/{user}/collection/{media} */
    public function removeFromCollection(User $user, Media $media): JsonResponse
    {
        if (auth('api')->id() !== $user->id) {
            return response()->json(['message' => 'Tidak boleh mengubah koleksi pengguna lain'], 403);
        }

        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
