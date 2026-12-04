<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('gambar_mobile')->nullable()->after('gambar');
            $table->string('tombol_teks', 50)->nullable()->after('link');
            $table->text('subjudul')->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['gambar_mobile', 'tombol_teks', 'subjudul']);
        });
    }
};
