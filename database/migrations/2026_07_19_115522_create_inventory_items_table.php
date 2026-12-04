<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 200);
            $table->string('kategori', 100)->nullable();
            $table->string('ruang', 100)->nullable();
            $table->string('kondisi', 50)->default('baik');
            $table->unsignedInteger('jumlah')->default(0);
            $table->decimal('harga', 12, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status', 20)->default('aktif');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
