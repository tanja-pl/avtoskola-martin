<?php

namespace App\Support\Theory;

use App\Models\ExamCombination;
use App\Models\TheoryQuestion;

class CombinationVerifier
{
    public function __construct(private CombinationGenerator $generator) {}

    /**
     * @return list<string>
     */
    public function issues(): array
    {
        $issues = [];

        foreach ($this->generator->banks() as $bank => $definition) {
            $issues = [...$issues, ...$this->bankIssues($bank, $definition)];
        }

        return $issues;
    }

    /**
     * @param  array{combination_count: int, positions: array<int, array{0: int, 1: int}>}  $definition
     * @return list<string>
     */
    private function bankIssues(string $bank, array $definition): array
    {
        $issues = [];
        $expectedCount = (int) $definition['combination_count'];
        $combinations = ExamCombination::query()
            ->where('bank', $bank)
            ->with(['questions.question'])
            ->orderBy('number')
            ->get();

        if ($combinations->count() !== $expectedCount) {
            $issues[] = "{$bank}: очекувани {$expectedCount} комбинации, пронајдени {$combinations->count()}.";
        }

        $usedByPosition = [];

        foreach ($combinations as $combination) {
            if ($combination->questions->count() !== count($definition['positions'])) {
                $issues[] = "{$bank} тест {$combination->number}: погрешен број прашања.";
            }

            foreach ($definition['positions'] as $position => [$from, $to]) {
                $slot = $combination->questions->firstWhere('position', $position);
                $question = $slot?->question;

                if (! $question instanceof TheoryQuestion) {
                    $issues[] = "{$bank} тест {$combination->number}: недостасува позиција {$position}.";

                    continue;
                }

                if ($question->official_number < $from || $question->official_number > $to) {
                    $issues[] = "{$bank} тест {$combination->number} позиција {$position}: прашање {$question->official_number} е надвор од {$from}–{$to}.";
                }

                $usedByPosition[$position][] = $question->official_number;
            }
        }

        foreach ($definition['positions'] as $position => [$from, $to]) {
            $available = TheoryQuestion::query()
                ->active()
                ->whereBetween('official_number', [$from, $to])
                ->pluck('official_number')
                ->all();
            $used = array_values(array_unique($usedByPosition[$position] ?? []));
            $missing = array_values(array_diff($available, $used));

            if ($missing !== []) {
                $issues[] = "{$bank} позиција {$position}: неискористени прашања ".implode(', ', $missing).'.';
            }

            $counts = array_count_values($usedByPosition[$position] ?? []);
            $repeated = array_keys(array_filter($counts, fn (int $count): bool => $count > 1));
            $mustRepeat = count($available) < $expectedCount;

            if (! $mustRepeat && $repeated !== []) {
                $issues[] = "{$bank} позиција {$position}: непотребни повторувања ".implode(', ', $repeated).'.';
            }
        }

        return $issues;
    }
}
