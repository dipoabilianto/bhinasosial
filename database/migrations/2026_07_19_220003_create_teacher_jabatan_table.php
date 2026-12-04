<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_jabatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ref_jabatan_id')->constrained('ref_jabatan')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained()->nullOnDelete();
            $table->string('target_type', 50)->nullable()->comment('Department, StudyGroup, dll');
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['teacher_id', 'ref_jabatan_id', 'academic_year_id'], 'teacher_jabatan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_jabatan');
    }
};
