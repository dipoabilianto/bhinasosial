<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('nip', 30)->nullable()->after('nuptk');
            $table->string('status_kepegawaian', 50)->nullable()->after('status');
            $table->string('jenis_ptk', 50)->nullable()->after('status_kepegawaian');
            $table->string('jenjang_pendidikan', 20)->nullable()->after('jenis_ptk');
            $table->string('jurusan_pendidikan', 100)->nullable()->after('jenjang_pendidikan');
            $table->string('sertifikasi', 200)->nullable()->after('jurusan_pendidikan');
            $table->date('tmt_kerja')->nullable()->after('sertifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn([
                'nip', 'status_kepegawaian', 'jenis_ptk',
                'jenjang_pendidikan', 'jurusan_pendidikan',
                'sertifikasi', 'tmt_kerja',
            ]);
        });
    }
};
