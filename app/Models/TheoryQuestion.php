<?php

namespace App\Models;

use Database\Factories\TheoryQuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'official_number',
    'type',
    'prompt',
    'image_path',
    'category_tags',
    'points',
    'allows_multiple',
    'correct_text',
    'is_active',
])]
class TheoryQuestion extends Model
{
    public const TYPE_CHOICE = 'choice';

    public const TYPE_MATCHING = 'matching';

    public const TYPE_SEQUENCE = 'sequence';

    /** @use HasFactory<TheoryQuestionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category_tags' => 'array',
            'allows_multiple' => 'boolean',
            'is_active' => 'boolean',
            'points' => 'integer',
            'official_number' => 'integer',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(TheoryQuestionOption::class)->orderBy('sort_order')->orderBy('id');
    }

    public function choiceOptions(): HasMany
    {
        return $this->options()->where('kind', TheoryQuestionOption::KIND_CHOICE);
    }

    public function matchPrompts(): HasMany
    {
        return $this->options()->where('kind', TheoryQuestionOption::KIND_MATCH_PROMPT);
    }

    public function matchChoices(): HasMany
    {
        return $this->options()->where('kind', TheoryQuestionOption::KIND_MATCH_CHOICE);
    }

    /**
     * @param  list<string>  $tags
     */
    public function matchesTags(array $tags): bool
    {
        return array_intersect($this->category_tags ?? [], $tags) !== [];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
