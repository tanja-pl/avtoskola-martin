<?php

namespace App\Models;

use Database\Factories\TheoryQuestionOptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'theory_question_id',
    'kind',
    'official_answer_id',
    'label',
    'image_path',
    'sort_order',
    'is_correct',
    'correct_match_official_id',
])]
class TheoryQuestionOption extends Model
{
    public const KIND_CHOICE = 'choice';

    public const KIND_MATCH_PROMPT = 'match_prompt';

    public const KIND_MATCH_CHOICE = 'match_choice';

    /** @use HasFactory<TheoryQuestionOptionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'sort_order' => 'integer',
            'official_answer_id' => 'integer',
            'correct_match_official_id' => 'integer',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(TheoryQuestion::class, 'theory_question_id');
    }
}
