<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\HairAnalysisRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class AdminHairAnalysisController extends Controller
{
    /**
     * Get all hair analysis requests.
     */
    public function index(Request $request): JsonResponse
    {
        $query = HairAnalysisRequest::with('photos')->latest();

        // Search by patient name, email or phone.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter requests by status.
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $requests = $query->paginate(15);

        // Dashboard statistics.
        $statistics = [
            'total' => HairAnalysisRequest::count(),

            'pending' => HairAnalysisRequest::where(
                'status',
                'pending'
            )->count(),

            'reviewing' => HairAnalysisRequest::where(
                'status',
                'reviewing'
            )->count(),

            'contacted' => HairAnalysisRequest::where(
                'status',
                'contacted'
            )->count(),

            'completed' => HairAnalysisRequest::where(
                'status',
                'completed'
            )->count(),

            'rejected' => HairAnalysisRequest::where(
                'status',
                'rejected'
            )->count(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
            'requests' => $requests,
        ]);
    }

    /**
     * Get one request with patient details.
     */
    public function show(string $id): JsonResponse
    {
        $analysis = HairAnalysisRequest::with([
            'photos',
            'appointments',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'request' => $analysis,
        ]);
    }

    /**
     * Update request status and admin notes.
     */
    public function update(
        Request $request,
        string $id
    ): JsonResponse {
        $validated = $request->validate([
            'status' => [
                'sometimes',
                'required',
                'string',
                Rule::in([
                    'pending',
                    'reviewing',
                    'contacted',
                    'completed',
                    'rejected',
                ]),
            ],

            'admin_notes' => [
                'sometimes',
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        $analysis = HairAnalysisRequest::findOrFail($id);

        $analysis->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Hair analysis request updated successfully.',
            'request' => $analysis->fresh()->load('photos'),
        ]);
    }
}
