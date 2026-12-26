<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->foreignId('exam_combination_id')
                ->nullable()
                ->after('category')
                ->constrained()
                ->nullOnDelete();
            $table->unsignedSmallInteger('combination_number')->nullable()->after('exam_combination_id');
        });
    }

    public function down(): void
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('exam_combination_id');
            $table->dropColumn('combination_number');
        });
    }
};
