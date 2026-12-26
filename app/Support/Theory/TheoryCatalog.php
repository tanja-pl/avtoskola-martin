<?php

namespace App\Support\Theory;

use App\Models\ExamCombination;
use App\Models\TheoryQuestion;
use Illuminate\Support\Collection;

class TheoryCatalog
{
    /**
     * @return array<string, array{label: string, tags: list<string>, question_count: int, combination_bank?: string}>
     */
    public function categories(): array
    {
        /** @var array<string, array{label: string, tags: list<string>, question_count: int, combination_bank?: string}> $categories */
        $categories = config('theory.categories', []);

        return $categories;
    }

    /**
     * @return array{label: string, tags: list<string>, question_count: int, combination_bank?: string}|null
     */
    public function category(string $key): ?array
    {
        return $this->categories()[$key] ?? null;
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return array_keys($this->categories());
    }

    public function label(string $key): string
    {
        return $this->category($key)['label'] ?? $key;
    }

    public function combinationBank(string $categoryKey): ?string
    {
        $bank = $this->category($categoryKey)['combination_bank'] ?? null;

        return is_string($bank) && $bank !== '' ? $bank : null;
    }

    public function usesCombinations(string $categoryKey): bool
    {
        return $this->combinationBank($categoryKey) !== null;
    }

    /**
     * @return Collection<string, Collection<int, ExamCombination>>
     */
    public function combinationsByCategory(): Collection
    {
        $combinations = ExamCombination::query()
            ->orderBy('bank')
            ->orderBy('number')
            ->get()
            ->groupBy('bank');

        return collect($this->categories())
            ->mapWithKeys(function (array $category, string $key) use ($combinations): array {
                $bank = $category['combination_bank'] ?? null;

                return [$key => $bank ? ($combinations->get($bank) ?? collect()) : collect()];
            });
    }

    /**
     * @param  list<string>  $tags
     */
    public function questionsForTags(array $tags): Collection
    {
        return TheoryQuestion::query()
            ->active()
            ->with('options')
            ->orderBy('official_number')
            ->get()
            ->filter(fn (TheoryQuestion $question): bool => $question->matchesTags($tags))
            ->values();
    }

    /**
     * @return array<string, int>
     */
    public function availableCounts(): array
    {
        $questions = TheoryQuestion::query()->active()->get(['id', 'category_tags']);
        $counts = [];

        foreach ($this->categories() as $key => $category) {
            $counts[$key] = $questions
                ->filter(fn (TheoryQuestion $question): bool => $question->matchesTags($category['tags']))
                ->count();
        }

        return $counts;
    }
}
