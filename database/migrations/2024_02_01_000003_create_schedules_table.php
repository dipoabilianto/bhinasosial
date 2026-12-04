<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_day_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_hour_id')->constrained()->cascadeOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['study_group_id', 'school_day_id', 'lesson_hour_id'], 'schedules_unique');
            $table->index(['teacher_id', 'school_day_id', 'lesson_hour_id'], 'schedules_teacher_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
