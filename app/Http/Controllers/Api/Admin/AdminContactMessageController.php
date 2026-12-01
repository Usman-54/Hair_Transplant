<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Mail\ContactMessageReply;
use Illuminate\Support\Facades\Mail;

class AdminContactMessageController extends Controller
{
    // List all contact and patient messages.
    public function index(Request $request): JsonResponse
    {
        $query = ContactMessage::query()
            ->with('patient:id,name,email');

        // Search by name, email, phone, subject or message.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        // Filter by message status.
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $messages = $query
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    // Display one complete message.
    public function show(string $id): JsonResponse
    {
        $contactMessage = ContactMessage::with(
            'patient:id,name,email'
        )->findOrFail($id);

        // Mark a new message as read when admin opens it.
        if ($contactMessage->status === 'new') {
            $contactMessage->update([
                'status' => 'read',
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $contactMessage->fresh()->load(
                'patient:id,name,email'
            ),
        ]);
    }

    // Save an admin reply and update message status.
   
public function reply(Request $request, string $id): JsonResponse
{
    // Validate reply
    $validated = $request->validate([
        'admin_reply' => 'required|string|max:5000',
    ]);

    // Find contact message
    $contactMessage = ContactMessage::findOrFail($id);

    // Save reply in database
    $contactMessage->update([
        'admin_reply' => $validated['admin_reply'],
        'replied_at' => now(),
        'status' => 'replied',
    ]);

    $contactMessage->refresh();

    // Send reply email
    try {
        Mail::to($contactMessage->email)
            ->send(new ContactMessageReply($contactMessage));

        return response()->json([
            'success' => true,
            'email_sent' => true,
            'message' => 'Reply saved and email sent successfully.',
            'data' => $contactMessage,
        ]);

    } catch (\Throwable $e) {

        \Illuminate\Support\Facades\Log::error(
            'Contact reply email failed: ' . $e->getMessage()
        );

        return response()->json([
            'success' => true,
            'email_sent' => false,
            'message' => 'Reply saved, but email sending failed. Check Laravel logs.',
            'data' => $contactMessage,
        ]);
    }
}


    // Change message status.
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                'in:new,read,replied,closed',
            ],
        ]);

        $contactMessage = ContactMessage::findOrFail($id);

        $contactMessage->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message status updated successfully.',
            'data' => $contactMessage,
        ]);
    }

    // Delete a message.
    public function destroy(string $id): JsonResponse
    {
        $contactMessage = ContactMessage::findOrFail($id);

        $contactMessage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully.',
        ]);
    }
}
