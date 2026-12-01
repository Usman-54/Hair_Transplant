<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HairAnalysisRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HairAnalysisController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'treatment_interest' => [
                'required',
                'string',
                Rule::in([
                    'Hair Transplant',
                    'Beard Transplant',
                    "Women's Hair Restoration",
                    'Hair Transplant Repair',
                    'Not Sure',
                ]),
            ],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $analysis = HairAnalysisRequest::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'treatment_interest' => $validated['treatment_interest'],
            'message' => $validated['message'] ?? null,
            'email' => null,
            'country' => null,
            'gender' => null,
            'hair_loss_duration' => null,
            'hair_loss_areas' => null,
            'previous_transplant' => null,
            'contact_method' => null,
            'consent_given' => false,
            'consented_at' => null,
            'consent_version' => null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your request has been submitted successfully. Our team will contact you soon.',
            'reference' => 'HA-' . str_pad(
                (string) $analysis->id,
                6,
                '0',
                STR_PAD_LEFT
            ),
        ], 201);
    }
}
