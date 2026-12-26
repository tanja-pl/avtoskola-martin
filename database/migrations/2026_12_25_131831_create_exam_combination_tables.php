<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_combinations', function (Blueprint $table) {
            $table->id();
            $table->string('bank', 10);
            $table->unsignedSmallInteger('number');
            $table->timestamps();

            $table->unique(['bank', 'number']);
        });

        Schema::create('exam_combination_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_combination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('theory_question_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->timestamps();

            $table->unique(['exam_combination_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_combination_questions');
        Schema::dropIfExists('exam_combinations');
    }
};
