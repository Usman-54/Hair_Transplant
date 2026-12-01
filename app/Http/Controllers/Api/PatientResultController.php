<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PatientResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PatientResultController extends Controller
{
    private function formatResult(PatientResult $patient): array
    {
        return [
            'id' => $patient->id,
            'slug' => $patient->slug,
            'patient_code' => $patient->patient_code,
            'title' => $patient->title,
            'treatment' => $patient->treatment,
            'graft_count' => $patient->graft_count,
            'follow_up_months' => $patient->follow_up_months,
            'before_image' => $patient->before_image
                ? asset('storage/' . $patient->before_image)
                : null,
            'after_image' => $patient->after_image
                ? asset('storage/' . $patient->after_image)
                : null,
            'summary' => $patient->summary,
            'consent_given' => $patient->consent_given,
            'clinically_reviewed' => $patient->clinically_reviewed,
            'is_published' => $patient->is_published,
            'created_at' => $patient->created_at,
        ];
    }

    // Public: show only approved and published results
    public function index(): JsonResponse
    {
        $patients = PatientResult::query()
            ->where('is_published', true)
            ->where('consent_given', true)
            ->where('clinically_reviewed', true)
            ->latest()
            ->get()
            ->map(fn (PatientResult $patient) => $this->formatResult($patient));

        return response()->json(['data' => $patients]);
    }

    // Public: show one approved result
    public function show(string $slug): JsonResponse
    {
        $patient = PatientResult::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->where('consent_given', true)
            ->where('clinically_reviewed', true)
            ->firstOrFail();

        return response()->json([
            'data' => $this->formatResult($patient),
        ]);
    }

    // Admin: list all patient results
    public function adminIndex(): JsonResponse
    {
        $patients = PatientResult::latest()
            ->get()
            ->map(fn (PatientResult $patient) => $this->formatResult($patient));

        return response()->json(['data' => $patients]);
    }

    // Admin: create patient result
    public function adminStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_code' => ['required', 'string', 'max:255', 'unique:patient_results,patient_code'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:patient_results,slug'],
            'treatment' => ['required', 'string', 'max:255'],
            'graft_count' => ['nullable', 'integer', 'min:0'],
            'follow_up_months' => ['nullable', 'integer', 'min:0'],
            'before_image' => ['required', 'image', 'max:5120'],
            'after_image' => ['required', 'image', 'max:5120'],
            'summary' => ['required', 'string'],
            'consent_given' => ['required', 'boolean'],
            'clinically_reviewed' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['title']
        );

        if (PatientResult::where('slug', $validated['slug'])->exists()) {
            return response()->json([
                'message' => 'This result URL already exists. Please use another URL.',
            ], 422);
        }

        $validated['before_image'] = $request->file('before_image')
            ->store('patient-results', 'public');

        $validated['after_image'] = $request->file('after_image')
            ->store('patient-results', 'public');

        $validated['consent_given'] = $request->boolean('consent_given');
        $validated['clinically_reviewed'] = $request->boolean('clinically_reviewed');
        $validated['is_published'] = $request->boolean('is_published');

        // Never publish without consent and clinical review.
        if (
            !$validated['consent_given'] ||
            !$validated['clinically_reviewed']
        ) {
            $validated['is_published'] = false;
        }

        $patient = PatientResult::create($validated);

        return response()->json([
            'message' => 'Patient result created successfully.',
            'data' => $this->formatResult($patient),
        ], 201);
    }

    // Admin: update patient result
    public function adminUpdate(Request $request, int $id): JsonResponse
    {
        $patient = PatientResult::findOrFail($id);

        $validated = $request->validate([
            'patient_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('patient_results', 'patient_code')->ignore($patient->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('patient_results', 'slug')->ignore($patient->id),
            ],
            'treatment' => ['required', 'string', 'max:255'],
            'graft_count' => ['nullable', 'integer', 'min:0'],
            'follow_up_months' => ['nullable', 'integer', 'min:0'],
            'before_image' => ['nullable', 'image', 'max:5120'],
            'after_image' => ['nullable', 'image', 'max:5120'],
            'summary' => ['required', 'string'],
            'consent_given' => ['required', 'boolean'],
            'clinically_reviewed' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['title']
        );

        if ($request->hasFile('before_image')) {
            Storage::disk('public')->delete($patient->before_image);

            $validated['before_image'] = $request->file('before_image')
                ->store('patient-results', 'public');
        }

        if ($request->hasFile('after_image')) {
            Storage::disk('public')->delete($patient->after_image);

            $validated['after_image'] = $request->file('after_image')
                ->store('patient-results', 'public');
        }

        $validated['consent_given'] = $request->boolean('consent_given');
        $validated['clinically_reviewed'] = $request->boolean('clinically_reviewed');
        $validated['is_published'] = $request->boolean('is_published');

        if (
            !$validated['consent_given'] ||
            !$validated['clinically_reviewed']
        ) {
            $validated['is_published'] = false;
        }

        $patient->update($validated);

        return response()->json([
            'message' => 'Patient result updated successfully.',
            'data' => $this->formatResult($patient->fresh()),
        ]);
    }

    // Admin: delete patient result
    public function adminDestroy(int $id): JsonResponse
    {
        $patient = PatientResult::findOrFail($id);

        Storage::disk('public')->delete([
            $patient->before_image,
            $patient->after_image,
        ]);

        $patient->delete();

        return response()->json([
            'message' => 'Patient result deleted successfully.',
        ]);
    }
}
