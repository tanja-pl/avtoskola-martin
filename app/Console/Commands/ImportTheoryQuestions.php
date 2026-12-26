<?php

namespace App\Console\Commands;

use App\Models\TheoryQuestion;
use App\Models\TheoryQuestionOption;
use App\Support\Theory\OfficialQuestionParser;
use App\Support\Theory\TheoryImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportTheoryQuestions extends Command
{
    protected $signature = 'theory:import {path? : Path to the official MVR HTML file}';

    protected $description = 'Import official driving-theory questions and answers from the MVR HTML source';

    public function handle(OfficialQuestionParser $parser): int
    {
        $path = (string) ($this->argument('path') ?: config('theory.source_path'));

        if (! File::exists($path)) {
            $this->error('Source file not found: '.$path);

            return self::FAILURE;
        }

        $questions = $parser->parse(File::get($path));

        if ($questions === []) {
            $this->error('No official questions were found in the source file.');

            return self::FAILURE;
        }

        $missingImages = 0;

        DB::transaction(function () use ($questions, &$missingImages): void {
            foreach ($questions as $payload) {
                $imagePath = $this->storeImagePath($payload['image_source'] ?? null, $missingImages);

                $question = TheoryQuestion::query()->updateOrCreate(
                    ['official_number' => $payload['official_number']],
                    [
                        'type' => $payload['type'],
                        'prompt' => $payload['prompt'],
                        'image_path' => $imagePath,
                        'category_tags' => $payload['category_tags'],
                        'points' => $payload['points'],
                        'allows_multiple' => $payload['allows_multiple'],
                        'correct_text' => $payload['correct_text'],
                        'is_active' => true,
                    ]
                );

                $keptIds = [];

                foreach ($payload['options'] as $option) {
                    $record = TheoryQuestionOption::query()->updateOrCreate(
                        [
                            'theory_question_id' => $question->id,
                            'kind' => $option['kind'],
                            'official_answer_id' => $option['official_answer_id'],
                        ],
                        [
                            'label' => $option['label'],
                            'image_path' => $this->storeImagePath($option['image_source'] ?? null, $missingImages),
                            'sort_order' => $option['sort_order'],
                            'is_correct' => $option['is_correct'],
                            'correct_match_official_id' => $option['correct_match_official_id'],
                        ]
                    );
                    $keptIds[] = $record->id;
                }

                $question->options()->whereNotIn('id', $keptIds === [] ? [0] : $keptIds)->delete();
            }
        });

        $this->info('Imported '.count($questions).' official questions.');

        if ($missingImages > 0) {
            $this->warn($missingImages.' image files were missing from public/'.config('theory.image_directory').'.');
        }

        return self::SUCCESS;
    }

    private function storeImagePath(?string $source, int &$missingImages): ?string
    {
        if ($source === null || $source === '' || str_contains($source, 'check.png')) {
            return null;
        }

        $relative = TheoryImage::publicPath($source);

        if (! File::exists(public_path($relative))) {
            $missingImages++;
        }

        return $relative;
    }
}
