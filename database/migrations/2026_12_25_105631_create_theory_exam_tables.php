<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theory_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('official_number')->unique();
            $table->string('type', 20);
            $table->text('prompt');
            $table->string('image_path')->nullable();
            $table->json('category_tags');
            $table->unsignedTinyInteger('points');
            $table->boolean('allows_multiple')->default(false);
            $table->string('correct_text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('theory_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theory_question_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);
            $table->unsignedInteger('official_answer_id')->nullable();
            $table->text('label')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('correct_match_official_id')->nullable();
            $table->timestamps();

            $table->unique(['theory_question_id', 'kind', 'official_answer_id'], 'theory_options_official_unique');
        });

        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('category', 40);
            $table->string('status', 20);
            $table->timestamp('started_at');
            $table->timestamp('expires_at');
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedTinyInteger('pass_percent');
            $table->unsignedSmallInteger('question_count');
            $table->unsignedSmallInteger('max_points')->default(0);
            $table->unsignedSmallInteger('earned_points')->nullable();
            $table->unsignedSmallInteger('correct_count')->nullable();
            $table->unsignedSmallInteger('incorrect_count')->nullable();
            $table->unsignedSmallInteger('unanswered_count')->nullable();
            $table->decimal('score_percent', 5, 2)->nullable();
            $table->boolean('passed')->nullable();
            $table->boolean('allow_review')->default(true);
            $table->boolean('show_correct_answers')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'submitted_at']);
        });

        Schema::create('exam_attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('theory_question_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->json('option_order');
            $table->json('answer')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->unsignedTinyInteger('earned_points')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['exam_attempt_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attempt_questions');
        Schema::dropIfExists('exam_attempts');
        Schema::dropIfExists('theory_question_options');
        Schema::dropIfExists('theory_questions');
    }
};
