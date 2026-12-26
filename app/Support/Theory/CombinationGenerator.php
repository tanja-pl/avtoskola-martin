<?php

namespace App\Support\Theory;

use App\Models\ExamCombination;
use App\Models\ExamCombinationQuestion;
use App\Models\TheoryQuestion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CombinationGenerator
{
    public function generate(bool $fresh = false): int
    {
        $banks = $this->banks();

        return DB::transaction(function () use ($banks, $fresh): int {
            if ($fresh) {
                ExamCombinationQuestion::query()->delete();
                ExamCombination::query()->delete();
            }

            foreach ($banks as $bank => $definition) {
                if (ExamCombination::query()->where('bank', $bank)->exists()) {
                    continue;
                }

                $this->generateBank($bank, $definition);
            }

            return ExamCombination::query()->count();
        });
    }

    /**
     * @return array<string, array{combination_count: int, positions: array<int, array{0: int, 1: int}>}>
     */
    public function banks(): array
    {
        /** @var array<string, array{combination_count: int, positions: array<int, array{0: int, 1: int}>}> $banks */
        $banks = config('theory.combination_banks', []);

        return $banks;
    }

    /**
     * @param  array{combination_count: int, positions: array<int, array{0: int, 1: int}>}  $definition
     */
    private function generateBank(string $bank, array $definition): int
    {
        $combinationCount = (int) $definition['combination_count'];
        $assignments = [];

        foreach ($definition['positions'] as $position => [$from, $to]) {
            $pool = $this->questionsInRange((int) $from, (int) $to);

            if ($pool->isEmpty()) {
                throw new RuntimeException("Нема прашања за {$bank} позиција {$position} ({$from}–{$to}).");
            }

            $assignments[$position] = $this->distribute($pool, $combinationCount);
        }

        for ($number = 1; $number <= $combinationCount; $number++) {
            $combination = ExamCombination::query()->create([
                'bank' => $bank,
                'number' => $number,
            ]);

            foreach ($assignments as $position => $questionIds) {
                ExamCombinationQuestion::query()->create([
                    'exam_combination_id' => $combination->id,
                    'theory_question_id' => $questionIds[$number - 1],
                    'position' => $position,
                ]);
            }
        }

        return $combinationCount;
    }

    /**
     * @return Collection<int, int>
     */
    private function questionsInRange(int $from, int $to): Collection
    {
        return TheoryQuestion::query()
            ->active()
            ->whereBetween('official_number', [$from, $to])
            ->orderBy('official_number')
            ->pluck('id');
    }

    /**
     * Use every question in the range at least once when the combination count allows it,
     * and repeat only after the pool is exhausted.
     *
     * @param  Collection<int, int>  $pool
     * @return list<int>
     */
    private function distribute(Collection $pool, int $combinationCount): array
    {
        $ids = $pool->shuffle()->values()->all();
        $assigned = [];

        while (count($assigned) < $combinationCount) {
            foreach (collect($ids)->shuffle()->all() as $id) {
                $assigned[] = $id;

                if (count($assigned) === $combinationCount) {
                    break;
                }
            }
        }

        return $assigned;
    }
}
