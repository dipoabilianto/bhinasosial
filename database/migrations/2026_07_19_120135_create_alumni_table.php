<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 200)->nullable();
            $table->year('tahun_lulus');
            $table->string('status_setelah_lulus', 100)->nullable();
            $table->string('instansi', 200)->nullable();
            $table->string('posisi', 200)->nullable();
            $table->string('pendidikan_terakhir', 100)->nullable();
            $table->string('universitas', 200)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->text('testimoni')->nullable();
            $table->timestamp('tracer_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
