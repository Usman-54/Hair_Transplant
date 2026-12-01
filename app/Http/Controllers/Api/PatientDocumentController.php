<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientDocumentController extends Controller
{
    /**
     * Show only published documents belonging to the logged-in patient.
     */
    public function index(Request $request): JsonResponse
    {
        $documents = PatientDocument::query()
            ->where('user_id', $request->user()->id)
            ->where('is_published', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->latest()
            ->get([
                'id',
                'title',
                'category',
                'description',
                'original_name',
                'file_size',
                'created_at',
            ])
            ->map(function ($document) {
                return [
                    'id' => $document->id,
                    'title' => $document->title,
                    'category' => $document->category,
                    'description' => $document->description,
                    'original_name' => $document->original_name,
                    'file_size' => $document->file_size,
                    'uploaded_at' => $document->created_at,
                ];
            });

        return response()->json([
            'message' => 'Documents retrieved successfully.',
            'data' => $documents,
        ]);
    }

    /**
     * Download a document belonging to the logged-in patient.
     */
    
public function download(Request $request, int $id)
{
    $document = PatientDocument::query()
        ->where('id', $id)
        ->where('user_id', $request->user()->id)
        ->where('is_published', true)
        ->where(function ($query) {
            $query->whereNull('published_at')
                ->orWhere('published_at', '<=', now());
        })
        ->firstOrFail();

    $filePath = Storage::disk('local')->path($document->file_path);

    if (!file_exists($filePath)) {
        abort(404, 'Document file not found.');
    }

    return response()->download(
        $filePath,
        $document->original_name
    );
}

}
