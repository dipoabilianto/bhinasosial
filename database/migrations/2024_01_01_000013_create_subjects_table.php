<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('competency_skill_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('jenis')->default('nasional');
            $table->smallInteger('jam_per_minggu')->default(0);
            $table->boolean('is_praktik')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
