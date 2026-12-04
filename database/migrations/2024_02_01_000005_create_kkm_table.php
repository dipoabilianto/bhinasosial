<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grade_level_id')->constrained()->cascadeOnDelete();
            $table->decimal('nilai', 5, 2)->default(75);
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['subject_id', 'grade_level_id'], 'kkm_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kkm');
    }
};
