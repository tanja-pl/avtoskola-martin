<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\SaveExamAnswerRequest;
use App\Http\Requests\Student\StartExamRequest;
use App\Models\ExamAttempt;
use App\Models\ExamAttemptQuestion;
use App\Models\TheoryQuestion;
use App\Support\Theory\ExamEvaluator;
use App\Support\Theory\ExamStarter;
use App\Support\Theory\TheoryCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class ExamController extends Controller
{
    public function store(StartExamRequest $request, ExamStarter $starter): RedirectResponse
    {
        try {
            $attempt = $starter->start(
                $request->user(),
                $request->validated('category'),
                $request->validated('combination_id') !== null ? (int) $request->validated('combination_id') : null,
            );
        } catch (RuntimeException $exception) {
            return back()->withErrors(['category' => $exception->getMessage()]);
        }

        if ($request->user()->preferred_category !== $attempt->category) {
            $request->user()->forceFill(['preferred_category' => $attempt->category])->save();
        }

        return redirect()->route('student.exam.show', $attempt);
    }

    public function show(Request $request, ExamAttempt $examAttempt, ExamEvaluator $evaluator, TheoryCatalog $catalog): View|RedirectResponse
    {
        Gate::authorize('view', $examAttempt);

        $examAttempt = $evaluator->submitIfExpired($examAttempt);

        if ($examAttempt->isSubmitted()) {
            return redirect()->route('student.exam.result', $examAttempt);
        }

        Gate::authorize('update', $examAttempt);

        $examAttempt->load(['questions.question.options']);
        $position = max(1, min($examAttempt->question_count, (int) $request->integer('p', 1)));
        $current = $examAttempt->questions->firstWhere('position', $position) ?? $examAttempt->questions->first();

        return view('student.exam-take', [
            'attempt' => $examAttempt,
            'current' => $current,
            'position' => $current?->position ?? 1,
            'payload' => $current ? $this->questionPayload($current) : null,
            'categoryLabel' => $catalog->label($examAttempt->category),
            'answeredPositions' => $examAttempt->questions
                ->filter(fn (ExamAttemptQuestion $question): bool => $question->isAnswered())
                ->pluck('position')
                ->all(),
        ]);
    }

    public function answer(SaveExamAnswerRequest $request, ExamAttempt $examAttempt, ExamEvaluator $evaluator): RedirectResponse|JsonResponse
    {
        $examAttempt = $evaluator->submitIfExpired($examAttempt);

        if ($examAttempt->isSubmitted()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'redirect' => route('student.exam.result', $examAttempt),
                ], 409);
            }

            return redirect()->route('student.exam.result', $examAttempt);
        }

        $attemptQuestion = $request->attemptQuestion();
        abort_if($attemptQuestion === null, 404);

        $answer = $request->storedAnswer();
        $attemptQuestion->forceFill([
            'answer' => $answer,
            'answered_at' => $answer === null ? null : now(),
        ])->save();

        if ($request->boolean('finish')) {
            $evaluator->submit($examAttempt->fresh());

            return redirect()->route('student.exam.result', $examAttempt);
        }

        $nextPosition = $this->nextPosition($request, $examAttempt, $attemptQuestion->position);

        if ($request->expectsJson()) {
            $examAttempt->load('questions');

            return response()->json([
                'ok' => true,
                'answered' => $examAttempt->questions->filter->isAnswered()->pluck('position')->values(),
                'next' => $nextPosition,
            ]);
        }

        return redirect()->route('student.exam.show', ['examAttempt' => $examAttempt, 'p' => $nextPosition]);
    }

    public function submit(Request $request, ExamAttempt $examAttempt, ExamEvaluator $evaluator): RedirectResponse
    {
        if ($examAttempt->isInProgress()) {
            Gate::authorize('update', $examAttempt);
            $evaluator->submit($examAttempt);
        } else {
            Gate::authorize('view', $examAttempt);
        }

        return redirect()->route('student.exam.result', $examAttempt);
    }

    public function result(ExamAttempt $examAttempt, ExamEvaluator $evaluator, TheoryCatalog $catalog): View|RedirectResponse
    {
        Gate::authorize('view', $examAttempt);

        $examAttempt = $evaluator->submitIfExpired($examAttempt);

        if ($examAttempt->isInProgress()) {
            return redirect()->route('student.exam.show', $examAttempt);
        }

        return view('student.exam-result', [
            'attempt' => $examAttempt,
            'categoryLabel' => $catalog->label($examAttempt->category),
        ]);
    }

    public function review(ExamAttempt $examAttempt, TheoryCatalog $catalog): View
    {
        Gate::authorize('review', $examAttempt);

        $examAttempt->load(['questions.question.options']);

        return view('student.exam-review', [
            'attempt' => $examAttempt,
            'categoryLabel' => $catalog->label($examAttempt->category),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function questionPayload(ExamAttemptQuestion $attemptQuestion): array
    {
        $question = $attemptQuestion->question;
        $order = $attemptQuestion->option_order ?? [];
        $options = $question->options->keyBy('id');

        $payload = [
            'type' => $question->type,
            'prompt' => $question->prompt,
            'image_path' => $question->image_path,
            'points' => $question->points,
            'allows_multiple' => $question->allows_multiple,
            'answer' => $attemptQuestion->answer,
            'choices' => [],
            'prompts' => [],
            'match_choices' => [],
        ];

        if ($question->type === TheoryQuestion::TYPE_CHOICE) {
            foreach ($order['choices'] ?? $question->choiceOptions->pluck('id')->all() as $id) {
                $option = $options->get($id);
                if ($option === null) {
                    continue;
                }
                $payload['choices'][] = [
                    'id' => $option->id,
                    'label' => $option->label,
                    'image_path' => $option->image_path,
                ];
            }
        }

        if ($question->type === TheoryQuestion::TYPE_MATCHING) {
            foreach ($order['prompts'] ?? $question->matchPrompts->pluck('id')->all() as $id) {
                $option = $options->get($id);
                if ($option === null) {
                    continue;
                }
                $payload['prompts'][] = [
                    'id' => $option->id,
                    'image_path' => $option->image_path,
                    'label' => $option->label,
                ];
            }

            foreach ($order['choices'] ?? $question->matchChoices->pluck('id')->all() as $index => $id) {
                $option = $options->get($id);
                if ($option === null) {
                    continue;
                }
                $payload['match_choices'][] = [
                    'id' => $option->id,
                    'number' => $index + 1,
                    'label' => $option->label,
                ];
            }
        }

        return $payload;
    }

    private function nextPosition(SaveExamAnswerRequest $request, ExamAttempt $examAttempt, int $current): int
    {
        $direction = (string) $request->input('direction', 'stay');

        return match ($direction) {
            'prev' => max(1, $current - 1),
            'next' => min($examAttempt->question_count, $current + 1),
            'goto' => max(1, min($examAttempt->question_count, (int) $request->integer('goto', $current))),
            default => $current,
        };
    }
}
