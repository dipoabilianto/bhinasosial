<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ref_jabatan', function (Blueprint $table) {
            $table->string('kategori', 50)->nullable()->after('urutan')
                ->comment('struktural/wali_kelas/pembina/lainnya');
        });
    }

    public function down(): void
    {
        Schema::table('ref_jabatan', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
