<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transcripts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_transkrip')->unique();
            $table->string('file_pdf')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique('student_id', 'transcripts_student_id_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transcripts');
    }
};
