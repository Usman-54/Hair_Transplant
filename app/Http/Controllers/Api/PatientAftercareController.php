<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientAftercareInstruction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientAftercareController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $instructions = PatientAftercareInstruction::query()
            ->where('user_id', $request->user()->id)
            ->where('is_published', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->orderBy('sort_order')
            ->orderBy('day_number')
            ->orderBy('id')
            ->get([
                'id',
                'title',
                'category',
                'instructions',
                'day_number',
                'created_at',
                'published_at',
            ]);

        return response()->json([
            'message' => 'Aftercare instructions retrieved successfully.',
            'data' => $instructions,
        ]);
    }
}
