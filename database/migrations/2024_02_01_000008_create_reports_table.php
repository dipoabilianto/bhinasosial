<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_group_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_rapor')->unique();
            $table->string('file_pdf')->nullable();
            $table->text('catatan_wali')->nullable();
            $table->smallInteger('tinggi_badan')->nullable();
            $table->smallInteger('berat_badan')->nullable();
            $table->smallInteger('jumlah_sakit')->default(0);
            $table->smallInteger('jumlah_izin')->default(0);
            $table->smallInteger('jumlah_alpha')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['student_id', 'semester_id'], 'reports_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
