<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_masuk')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['study_group_id', 'student_id'], 'class_assignments_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_assignments');
    }
};
