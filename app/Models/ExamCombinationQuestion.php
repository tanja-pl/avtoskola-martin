<?php

namespace App\Models;

use Database\Factories\ExamCombinationQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['exam_combination_id', 'theory_question_id', 'position'])]
class ExamCombinationQuestion extends Model
{
    /** @use HasFactory<ExamCombinationQuestionFactory> */
    use HasFactory;

    public function combination(): BelongsTo
    {
        return $this->belongsTo(ExamCombination::class, 'exam_combination_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(TheoryQuestion::class, 'theory_question_id');
    }
}
