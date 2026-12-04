<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('tipe', 30);
            $table->string('nama_tugas', 200)->nullable();
            $table->decimal('nilai', 5, 2);
            $table->smallInteger('bobot')->default(100);
            $table->date('tanggal')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['student_id', 'subject_id', 'semester_id', 'tipe'], 'scores_student_subject_semester_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
