<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FrequentlyAskedQuestion;
use Illuminate\Http\Request;

class FrequentlyAskedQuestionController extends Controller
{
    // Public: show published FAQs
    public function index()
    {
        $questions = FrequentlyAskedQuestion::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json($questions);
    }

    // Public: show one published FAQ
    public function show(int $id)
    {
        $question = FrequentlyAskedQuestion::where('is_published', true)
            ->findOrFail($id);

        return response()->json($question);
    }

    // Admin: list all FAQs
    public function adminIndex()
    {
        return response()->json(
            FrequentlyAskedQuestion::orderBy('sort_order')
                ->orderBy('id')
                ->get()
        );
    }

    // Admin: create FAQ
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:255'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        $question = FrequentlyAskedQuestion::create($validated);

        return response()->json([
            'message' => 'FAQ created successfully.',
            'data' => $question,
        ], 201);
    }

    // Admin: update FAQ
    public function adminUpdate(Request $request, int $id)
    {
        $question = FrequentlyAskedQuestion::findOrFail($id);

        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:255'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        $question->update($validated);

        return response()->json([
            'message' => 'FAQ updated successfully.',
            'data' => $question->fresh(),
        ]);
    }

    // Admin: delete FAQ
    public function adminDestroy(int $id)
    {
        $question = FrequentlyAskedQuestion::findOrFail($id);
        $question->delete();

        return response()->json([
            'message' => 'FAQ deleted successfully.',
        ]);
    }
}
