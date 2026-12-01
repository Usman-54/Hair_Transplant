<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PatientContactController extends Controller
{
    /**
     * Display messages belonging to the logged-in patient.
     */
    public function index(Request $request)
    {
        $messages = ContactMessage::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get([
                'id',
                'subject',
                'message',
                'status',
                'admin_reply',
                'replied_at',
                'created_at',
            ]);

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    /**
     * Save a new private message from the logged-in patient.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $patient = $request->user();

        $contactMessage = ContactMessage::create([
            'user_id' => $patient->id,
            'name' => $patient->name,
            'email' => $patient->email,
            'phone' => null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'consent_given' => false,
            'status' => 'new',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent successfully.',
            'data' => $contactMessage,
        ], 201);
    }
}
