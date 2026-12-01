<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\PatientTreatmentPlan;

class PatientTreatmentPlanController extends Controller
{
    /**
     * Return the authenticated patient's treatment plan.
     */
    public function show(Request $request): JsonResponse
    {
        $patient = $request->user();

        $treatmentPlan = PatientTreatmentPlan::query()
            ->where('user_id', $patient->id)
            ->with('doctor:id,name')
            ->latest()
            ->first();

        if (!$treatmentPlan) {
            return response()->json([
                'message' => 'No treatment plan has been created yet.',
                'data' => null,
            ]);
        }

        return response()->json([
            'message' => 'Treatment plan retrieved successfully.',
            'data' => $treatmentPlan,
        ]);
    }
}
