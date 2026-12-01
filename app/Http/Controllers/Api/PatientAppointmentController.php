<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientAppointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientAppointmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $appointments = PatientAppointment::query()
            ->where('user_id', $request->user()->id)
            ->with('doctor:id,name')
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->get()
            ->map(function (PatientAppointment $appointment) {
                return [
                    'id' => $appointment->id,
                    'appointment_type' => $appointment->appointment_type,
                    'appointment_date' => $appointment->appointment_date?->format('Y-m-d'),
                    'appointment_time' => $appointment->appointment_time,
                    'location' => $appointment->location,
                    'notes' => $appointment->notes,
                    'status' => $appointment->status,
                    'doctor' => $appointment->doctor
                        ? [
                            'id' => $appointment->doctor->id,
                            'name' => $appointment->doctor->name,
                        ]
                        : null,
                ];
            });

        return response()->json([
            'message' => 'Appointments retrieved successfully.',
            'data' => $appointments,
        ]);
    }
}