<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTheoryQuestionRequest;
use App\Models\TheoryQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TheoryQuestionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
            'type' => ['nullable', 'in:choice,matching,sequence'],
        ]);

        $questions = TheoryQuestion::query()
            ->withCount('options')
            ->when($filters['q'] ?? null, function ($query, string $search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('prompt', 'like', '%'.$search.'%')
                        ->orWhere('official_number', $search);
                });
            })
            ->when($filters['type'] ?? null, fn ($query, string $type) => $query->where('type', $type))
            ->orderBy('official_number')
            ->paginate(20)
            ->withQueryString();

        return view('admin.questions.index', [
            'questions' => $questions,
            'total' => TheoryQuestion::query()->count(),
        ]);
    }

    public function edit(TheoryQuestion $theoryQuestion): View
    {
        $theoryQuestion->load('options');

        return view('admin.questions.edit', [
            'question' => $theoryQuestion,
        ]);
    }

    public function update(UpdateTheoryQuestionRequest $request, TheoryQuestion $theoryQuestion): RedirectResponse
    {
        $data = $request->validated();
        $tags = array_values(array_filter(array_map('trim', explode(',', $data['category_tags']))));

        $theoryQuestion->forceFill([
            'prompt' => $data['prompt'],
            'points' => $data['points'],
            'is_active' => $request->boolean('is_active'),
            'allows_multiple' => $request->boolean('allows_multiple'),
            'correct_text' => $data['correct_text'] ?? $theoryQuestion->correct_text,
            'category_tags' => $tags,
        ])->save();

        foreach ($data['options'] ?? [] as $optionId => $optionData) {
            $option = $theoryQuestion->options()->whereKey($optionId)->first();

            if ($option === null) {
                continue;
            }

            $option->forceFill([
                'label' => $optionData['label'] ?? $option->label,
                'is_correct' => (bool) ($optionData['is_correct'] ?? false),
                'correct_match_official_id' => $optionData['correct_match_official_id'] ?? $option->correct_match_official_id,
            ])->save();
        }

        if ($theoryQuestion->type === TheoryQuestion::TYPE_CHOICE) {
            $correctCount = $theoryQuestion->options()->where('is_correct', true)->count();
            $theoryQuestion->forceFill(['allows_multiple' => $correctCount > 1])->save();
        }

        return redirect()
            ->route('admin.questions.edit', $theoryQuestion)
            ->with('status', 'Прашањето е зачувано.');
    }
}
