<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100)->unique();
            $table->foreignId('template_id')->nullable()->constrained('letter_templates')->nullOnDelete();
            $table->string('tujuan', 200)->nullable();
            $table->string('perihal', 200);
            $table->text('konten');
            $table->string('lampiran')->nullable();
            $table->string('status', 30)->default('draft');
            $table->string('jenis', 50)->nullable();
            $table->foreignId('pengirim_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('tanggal_surat')->nullable();
            $table->timestamp('tanggal_kirim')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
