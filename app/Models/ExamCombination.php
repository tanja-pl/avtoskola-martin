<?php

namespace App\Models;

use Database\Factories\ExamCombinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['bank', 'number'])]
class ExamCombination extends Model
{
    /** @use HasFactory<ExamCombinationFactory> */
    use HasFactory;

    public function questions(): HasMany
    {
        return $this->hasMany(ExamCombinationQuestion::class)->orderBy('position');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }
}
