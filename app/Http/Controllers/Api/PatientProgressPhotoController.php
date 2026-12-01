<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientProgressPhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PatientProgressPhotoController extends Controller
{
    /**
     * Display the authenticated patient's own progress photos.
     */
    public function index(Request $request): JsonResponse
    {
        $photos = PatientProgressPhoto::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function (PatientProgressPhoto $photo) {
                return [
                    'id' => $photo->id,
                    'original_name' => $photo->original_name,
                    'caption' => $photo->caption,
                    'taken_at' => $photo->taken_at?->format('Y-m-d'),
                    'created_at' => $photo->created_at?->toIso8601String(),
                    'image_url' => url(
                        '/api/patient/progress-photos/' . $photo->id . '/image'
                    ),
                ];
            });

        return response()->json([
            'message' => 'Progress photos retrieved successfully.',
            'data' => $photos,
        ]);
    }

    /**
     * Upload a progress photo for the authenticated patient.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'caption' => [
                'nullable',
                'string',
                'max:255',
            ],
            'taken_at' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
        ]);

        $file = $request->file('photo');

        $path = Storage::disk('local')->putFile(
            'patient-progress-photos',
            $file
        );

        if (!$path) {
            return response()->json([
                'message' => 'The photo could not be saved. Please try again.',
            ], 500);
        }

        $photo = PatientProgressPhoto::create([
            'user_id' => $request->user()->id,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'caption' => $validated['caption'] ?? null,
            'taken_at' => $validated['taken_at'] ?? null,
        ]);

        return response()->json([
            'message' => 'Progress photo uploaded successfully.',
            'data' => [
                'id' => $photo->id,
            ],
        ], 201);
    }

    /**
     * Display a private photo belonging to the authenticated patient.
     */
    public function image(Request $request, int $id): BinaryFileResponse|JsonResponse
    {
        $photo = PatientProgressPhoto::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        if (!Storage::disk('local')->exists($photo->file_path)) {
            return response()->json([
                'message' => 'Photo file not found.',
            ], 404);
        }

        return response()->file(
            Storage::disk('local')->path($photo->file_path),
            [
                'Content-Type' => $photo->mime_type,
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Delete one of the authenticated patient's own photos.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $photo = PatientProgressPhoto::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        Storage::disk('local')->delete($photo->file_path);

        $photo->delete();

        return response()->json([
            'message' => 'Progress photo deleted successfully.',
        ]);
    }
}
