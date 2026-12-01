<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $statistics = [
            'total_patients' => $this->countRecords('users', function ($query) {
                $query->where('role', 'patient');
            }),

            'total_appointments' => $this->countRecords('patient_appointments'),
            'pending_appointments' => $this->countByStatus(
                'patient_appointments',
                'scheduled'
            ),

            'total_hair_analysis' => $this->countRecords('hair_analysis_requests'),
            'pending_hair_analysis' => $this->countByStatus(
                'hair_analysis_requests',
                'pending'
            ),

            'total_messages' => $this->countRecords('contact_messages'),

            'total_treatment_plans' => $this->countRecords('patient_treatment_plans'),
            'total_aftercare_instructions' => $this->countRecords(
                'patient_aftercare_instructions'
            ),
            'total_progress_photos' => $this->countRecords(
                'patient_progress_photos'
            ),
            'total_patient_documents' => $this->countRecords(
                'patient_documents'
            ),

            'total_blog_posts' => $this->countRecords('blog_posts'),
            'total_faqs' => $this->countRecords('frequently_asked_questions'),
            'total_patient_results' => $this->countRecords('patient_results'),
            'total_patient_reviews' => $this->countRecords('patient_reviews'),
            'total_travel_information' => $this->countRecords('travel_information'),
        ];

        return response()->json([
            'message' => 'Dashboard data retrieved successfully.',
            'statistics' => $statistics,
            'recent_activity' => $this->recentActivity(),
        ]);
    }

    private function countRecords(string $table, ?callable $filter = null): int
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        if ($filter !== null) {
            $filter($query);
        }

        return $query->count();
    }

    private function countByStatus(string $table, string $status): int
    {
        if (
            !Schema::hasTable($table) ||
            !Schema::hasColumn($table, 'status')
        ) {
            return 0;
        }

        return DB::table($table)
            ->where('status', $status)
            ->count();
    }

    private function recentActivity(): array
    {
        $tables = [
            'users' => 'Patient registration',
            'patient_appointments' => 'Appointment created',
            'hair_analysis_requests' => 'Hair analysis received',
            'contact_messages' => 'Message received',
            'patient_treatment_plans' => 'Treatment plan created',
            'patient_progress_photos' => 'Progress photo uploaded',
            'patient_documents' => 'Patient document added',
            'blog_posts' => 'Blog content created',
            'patient_results' => 'Patient result created',
            'patient_reviews' => 'Patient review received',
        ];

        $activities = collect();

        foreach ($tables as $table => $description) {
            if (
                !Schema::hasTable($table) ||
                !Schema::hasColumn($table, 'created_at')
            ) {
                continue;
            }

            $records = DB::table($table)
                ->select(['id', 'created_at'])
                ->whereNotNull('created_at')
                ->latest('created_at')
                ->limit(5)
                ->get();

            foreach ($records as $record) {
                $activities->push([
                    'id' => $table . '-' . $record->id,
                    'type' => $table,
                    'description' => $description,
                    'created_at' => $record->created_at,
                ]);
            }
        }

        return $activities
            ->sortByDesc('created_at')
            ->take(10)
            ->values()
            ->all();
    }
}
