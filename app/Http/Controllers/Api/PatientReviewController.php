<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientReviewController extends Controller
{
    // Public: show approved reviews only
    public function index(): JsonResponse
    {
        $reviews = PatientReview::query()
            ->where('status', 'approved')
            ->where('consent_to_publish', true)
            ->whereNotNull('approved_at')
            ->latest('approved_at')
            ->paginate(12);

        return response()->json($reviews);
    }

    // Public: submit a review
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:80'],
            'country' => ['required', 'string', 'max:100'],
            'treatment' => [
                'required',
                'string',
                'in:Sapphire FUE,DHI Hair Transplant,Beard Transplant,Women Hair Transplant,Hair Transplant Repair,Other',
            ],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string', 'min:20', 'max:2000'],
            'consent_to_publish' => ['required', 'accepted'],
        ]);

        $review = PatientReview::create([
            'display_name' => $validated['display_name'],
            'country' => $validated['country'],
            'treatment' => $validated['treatment'],
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'consent_to_publish' => true,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Thank you. Your review has been submitted for approval.',
            'review_id' => $review->id,
            'status' => 'pending',
        ], 201);
    }

    // Admin: list all reviews
    public function adminIndex(): JsonResponse
    {
        return response()->json(
            PatientReview::latest()->get()
        );
    }

    // Admin: update review details or moderation status
    public function adminUpdate(Request $request, int $id): JsonResponse
    {
        $review = PatientReview::findOrFail($id);

        $validated = $request->validate([
            'display_name' => ['sometimes', 'required', 'string', 'max:80'],
            'country' => ['sometimes', 'required', 'string', 'max:100'],
            'treatment' => ['sometimes', 'required', 'string', 'max:100'],
            'rating' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['sometimes', 'required', 'string', 'min:20', 'max:2000'],
            'consent_to_publish' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        if (isset($validated['status'])) {
            if (
                $validated['status'] === 'approved' &&
                !$request->boolean('consent_to_publish', $review->consent_to_publish)
            ) {
                return response()->json([
                    'message' => 'This review cannot be approved without the patient’s publishing consent.',
                ], 422);
            }

            $validated['approved_at'] =
                $validated['status'] === 'approved' ? now() : null;
        }

        $review->update($validated);

        return response()->json([
            'message' => 'Review updated successfully.',
            'data' => $review->fresh(),
        ]);
    }

    // Admin: delete review
    public function adminDestroy(int $id): JsonResponse
    {
        $review = PatientReview::findOrFail($id);
        $review->delete();

        return response()->json([
            'message' => 'Review deleted successfully.',
        ]);
    }
}
