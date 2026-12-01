<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    // Public: get active clinic contact details
    public function settings(): JsonResponse
    {
        $settings = ContactSetting::where('is_active', true)
            ->latest('id')
            ->first();

        return response()->json($settings);
    }

    // Public: submit a patient enquiry
    public function store(Request $request): JsonResponse
    {
        $key = 'contact-form:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'message' => 'Too many enquiries. Please try again later.',
            ], 429);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
            'consent_given' => ['accepted'],
        ]);

        RateLimiter::hit($key, 600);

        $contactMessage = ContactMessage::create($validated);

        return response()->json([
            'message' => 'Your enquiry has been received successfully.',
            'id' => $contactMessage->id,
        ], 201);
    }

    // Admin: get current contact settings
    public function adminSettings(): JsonResponse
    {
        $settings = ContactSetting::where('is_active', true)
            ->latest('id')
            ->first();

        return response()->json($settings);
    }

    // Admin: create or update contact settings
    public function adminUpdateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'clinic_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'opening_hours' => ['nullable', 'array'],
            'map_embed_url' => ['nullable', 'url', 'max:2000'],
        ]);

        $settings = ContactSetting::where('is_active', true)
            ->latest('id')
            ->first();

        if (!$settings) {
            $settings = ContactSetting::create([
                ...$validated,
                'is_active' => true,
            ]);
        } else {
            $settings->update($validated);
        }

        return response()->json([
            'message' => 'Contact settings saved successfully.',
            'data' => $settings->fresh(),
        ]);
    }
}
