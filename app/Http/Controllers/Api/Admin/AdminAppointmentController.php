<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\HairAnalysisRequest;
use App\Models\PatientAppointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminAppointmentController extends Controller
{
    // List appointments with search, status and date filters.
    public function index(Request $request): JsonResponse
    {
        $query = PatientAppointment::with([
            'patient:id,name,phone',
            'doctor:id,name',
            'hairAnalysisRequest:id,name,phone,treatment_interest,message',
        ]);

        // Search by patient or enquiry name and phone.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', function ($patient) use ($search) {
                    $patient->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })->orWhereHas('hairAnalysisRequest', function ($enquiry) use ($search) {
                    $enquiry->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            });
        }

        // Filter by appointment status.
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by appointment date.
        if ($request->filled('date')) {
            $query->whereDate(
                'appointment_date',
                $request->input('date')
            );
        }

        $appointments = $query
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->paginate(15);

        return response()->json([
            'message' => 'Appointments retrieved successfully.',
            'data' => $appointments,
        ]);
    }

    // List Hair Analysis enquiries that can become appointments.
    public function enquiries(Request $request): JsonResponse
    {
        $query = HairAnalysisRequest::query()
            ->withCount('appointments');

        // Search enquiries by name or phone.
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $enquiries = $query
            ->latest()
            ->paginate(15);

        return response()->json([
            'message' => 'Hair Analysis enquiries retrieved successfully.',
            'data' => $enquiries,
        ]);
    }

    // Create an appointment from an enquiry or registered patient.
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'hair_analysis_request_id' => [
                'nullable',
                'integer',
                'exists:hair_analysis_requests,id',
            ],

            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'doctor_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'appointment_type' => [
                'nullable',
                'string',
                'max:255',
            ],

            'appointment_date' => [
                'required',
                'date',
            ],

            'appointment_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'scheduled',
                    'confirmed',
                    'completed',
                    'cancelled',
                    'no_show',
                ]),
            ],
        ]);

        // An appointment must belong to an enquiry or a patient.
        if (
            empty($validated['hair_analysis_request_id']) &&
            empty($validated['user_id'])
        ) {
            return response()->json([
                'message' => 'Select a Hair Analysis enquiry or a registered patient.',
            ], 422);
        }

        // Use the enquiry's treatment interest as the appointment type.
        if (!empty($validated['hair_analysis_request_id'])) {
            $enquiry = HairAnalysisRequest::findOrFail(
                $validated['hair_analysis_request_id']
            );

            $validated['appointment_type'] =
                $validated['appointment_type']
                ?? $enquiry->treatment_interest
                ?? 'Consultation';
        }

        // Default appointment status.
        $validated['status'] = $validated['status'] ?? 'scheduled';

        // Save the appointment.
        $appointment = PatientAppointment::create($validated);

        // Load related patient, doctor and enquiry details.
        $appointment->load([
            'patient:id,name,phone',
            'doctor:id,name',
            'hairAnalysisRequest',
        ]);

        // Create a WhatsApp link when the appointment is confirmed.
        $whatsappUrl = null;

        if ($appointment->status === 'confirmed') {
            $whatsappUrl = $this->buildWhatsAppLink($appointment);
        }

        return response()->json([
            'message' => 'Appointment created successfully.',
            'data' => $appointment,
            'whatsapp_url' => $whatsappUrl,
        ], 201);
    }

    // View one appointment with its related information.
    public function show(string $id): JsonResponse
    {
        $appointment = PatientAppointment::with([
            'patient:id,name,phone',
            'doctor:id,name',
            'hairAnalysisRequest',
        ])->findOrFail($id);

        return response()->json([
            'data' => $appointment,
        ]);
    }

    // Update appointment details or status.
    public function update(Request $request, string $id): JsonResponse
    {
        $appointment = PatientAppointment::findOrFail($id);

        $validated = $request->validate([
            'doctor_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'appointment_type' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'appointment_date' => [
                'sometimes',
                'required',
                'date',
            ],

            'appointment_time' => [
                'sometimes',
                'nullable',
                'date_format:H:i',
            ],

            'location' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'status' => [
                'sometimes',
                Rule::in([
                    'scheduled',
                    'confirmed',
                    'completed',
                    'cancelled',
                    'no_show',
                ]),
            ],
        ]);

        // Save the changes.
        $appointment->update($validated);

        // Reload related information.
        $appointment->load([
            'patient:id,name,phone',
            'doctor:id,name',
            'hairAnalysisRequest',
        ]);

        // Generate a WhatsApp link if the appointment is confirmed.
        $whatsappUrl = null;

        if ($appointment->status === 'confirmed') {
            $whatsappUrl = $this->buildWhatsAppLink($appointment);
        }

        return response()->json([
            'message' => 'Appointment updated successfully.',
            'data' => $appointment,
            'whatsapp_url' => $whatsappUrl,
        ]);
    }

    // Delete an appointment without deleting the patient or enquiry.
    public function destroy(string $id): JsonResponse
    {
        $appointment = PatientAppointment::findOrFail($id);

        $appointment->delete();

        return response()->json([
            'message' => 'Appointment deleted successfully.',
        ]);
    }

    // Build a WhatsApp confirmation link using the patient's saved details.
    private function buildWhatsAppLink(
        PatientAppointment $appointment
    ): ?string {

        // Get the phone number from the enquiry first.
        $phone = $appointment->hairAnalysisRequest?->phone;

        // If the enquiry has no phone number, use the patient's phone.
        if (blank($phone)) {
            $phone = $appointment->patient?->phone;
        }

        // Get the patient's name.
        $name = $appointment->hairAnalysisRequest?->name;

        if (blank($name)) {
            $name = $appointment->patient?->name;
        }

        $name = filled($name) ? trim($name) : 'Patient';

        // Stop if no phone number is available.
        if (blank($phone)) {
            return null;
        }

        // Remove spaces, brackets, plus signs and other symbols.
        $phone = preg_replace('/\D+/', '', (string) $phone) ?? '';

        // Remove the international 00 prefix.
        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        }

        // Convert Pakistani local mobile numbers to international format.
        if (str_starts_with($phone, '0')) {
            $phone = '92' . substr($phone, 1);
        } elseif (
            str_starts_with($phone, '3') &&
            strlen($phone) === 10
        ) {
            $phone = '92' . $phone;
        }

        // Do not generate a link with an empty or obviously invalid number.
        if (strlen($phone) < 8 || strlen($phone) > 15) {
            return null;
        }

        // Format the appointment date.
        $date = \Carbon\Carbon::parse(
            $appointment->appointment_date
        )->format('d M Y');

        // Format the appointment time.
        $time = $appointment->appointment_time
            ? date(
                'g:i A',
                strtotime($appointment->appointment_time)
            )
            : 'To be confirmed';

        // Appointment details.
        $type = filled($appointment->appointment_type)
            ? $appointment->appointment_type
            : 'Consultation';

        $location = filled($appointment->location)
            ? $appointment->location
            : 'Clinic';

        // WhatsApp confirmation message.
        $message =
            "Dear {$name},\n\n" .
            "Your appointment at Turkish Hair Restoration Clinic has been confirmed.\n\n" .
            "Appointment: {$type}\n" .
            "Date: {$date}\n" .
            "Time: {$time}\n" .
            "Location: {$location}\n\n" .
            "We look forward to seeing you.\n\n" .
            "Thank you,\n" .
            "Turkish Hair Restoration Clinic";

        // Return the WhatsApp click-to-chat URL.
        return 'https://wa.me/' . $phone .
            '?text=' . rawurlencode($message);
    }
}