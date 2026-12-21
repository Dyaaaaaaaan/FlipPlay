<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminCatalogController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'data' => [
                'total_media' => Media::count(),
                'media_with_files' => Media::whereNotNull('file_path')->count(),
            ],
        ]);
    }

    public function destroy(): JsonResponse
    {
        $media = Media::query()->get(['id', 'file_path']);
        $filePaths = $media->pluck('file_path')->filter()->values()->all();
        $deletedCount = $media->count();

        DB::transaction(function () {
            DB::table('media_user')->delete();
            Media::query()->delete();
        });

        if ($filePaths !== []) {
            Storage::disk('public')->delete($filePaths);
        }

        return response()->json([
            'message' => 'Seluruh katalog berhasil dihapus.',
            'deleted_count' => $deletedCount,
            'deleted_files' => count($filePaths),
        ]);
    }
}
