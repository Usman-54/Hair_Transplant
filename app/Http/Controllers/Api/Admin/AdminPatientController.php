<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPatientController extends Controller
{
    /**
     * Display registered patients with optional search and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = User::query()
            ->where('role', 'patient')
            ->with('patientProfile:id,user_id,phone,country')
            ->select([
                'id',
                'name',
                'email',
                'created_at',
            ]);

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('patientProfile', function ($profileQuery) use ($search) {
                        $profileQuery->where('phone', 'like', "%{$search}%")
                            ->orWhere('country', 'like', "%{$search}%");
                    });
            });
        }

        $patients = $query
            ->latest('id')
            ->paginate($validated['per_page'] ?? 10);

        return response()->json([
            'message' => 'Patients retrieved successfully.',
            'data' => $patients->getCollection()->map(function (User $patient) {
                return [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'email' => $patient->email,
                    'phone' => $patient->patientProfile?->phone,
                    'country' => $patient->patientProfile?->country,
                    'registered_at' => $patient->created_at?->toISOString(),
                ];
            })->values(),

            'pagination' => [
                'current_page' => $patients->currentPage(),
                'last_page' => $patients->lastPage(),
                'per_page' => $patients->perPage(),
                'total' => $patients->total(),
            ],
        ]);
    }
}