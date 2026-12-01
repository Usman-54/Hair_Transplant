<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PatientProfileController extends Controller
{
    /**
     * Display the authenticated patient's profile.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'patient') {
            return response()->json([
                'message' => 'Only patient accounts can access this profile.',
            ], 403);
        }

        $profile = $user->patientProfile()->firstOrCreate([]);

        return response()->json([
            'message' => 'Patient profile retrieved successfully.',
            'profile' => [
                'id' => $profile->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $profile->phone,
                'country' => $profile->country,
                'preferred_language' => $profile->preferred_language,
                'date_of_birth' => $profile->date_of_birth?->format('Y-m-d'),
                'address' => $profile->address,
            ],
        ]);
    }

    /**
     * Update the authenticated patient's own profile.
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'patient') {
            return response()->json([
                'message' => 'Only patient accounts can update this profile.',
            ], 403);
        }

        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
            'preferred_language' => ['nullable', 'string', 'max:50'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:2000'],
        ]);

        $profile = $user->patientProfile()->firstOrCreate([]);

        $profile->update($validated);

        return response()->json([
            'message' => 'Patient profile updated successfully.',
            'profile' => [
                'id' => $profile->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $profile->phone,
                'country' => $profile->country,
                'preferred_language' => $profile->preferred_language,
                'date_of_birth' => $profile->date_of_birth?->format('Y-m-d'),
                'address' => $profile->address,
            ],
        ]);
    }
}
