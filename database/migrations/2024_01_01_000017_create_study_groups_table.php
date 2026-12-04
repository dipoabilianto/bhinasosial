<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->smallInteger('kapasitas')->default(36);
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['academic_year_id', 'school_class_id'], 'study_groups_year_class_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_groups');
    }
};
