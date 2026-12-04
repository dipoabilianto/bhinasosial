<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wave_id')->nullable()->constrained('registration_waves')->nullOnDelete();
            $table->string('nomor_pendaftaran', 30)->unique();
            $table->string('nomor_ujian', 30)->unique()->nullable();

            $table->string('nama_lengkap', 200);
            $table->string('panggilan', 50)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('agama', 50)->nullable();
            $table->string('nik', 20)->nullable();
            $table->string('nisn', 20)->nullable();
            $table->integer('anak_ke')->nullable();
            $table->integer('jumlah_saudara')->nullable();
            $table->text('alamat')->nullable();
            $table->string('rt_rw', 20)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('foto')->nullable();

            $table->string('asal_sekolah', 200)->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('jalur_pendaftaran', 50);

            $table->string('nama_ayah', 200)->nullable();
            $table->string('nama_ibu', 200)->nullable();
            $table->string('nama_wali', 200)->nullable();
            $table->string('telepon_ortu', 20)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('penghasilan_ortu', 50)->nullable();

            $table->json('dokumen')->nullable();

            $table->decimal('nilai_tes', 5, 2)->nullable();
            $table->decimal('nilai_wawancara', 5, 2)->nullable();
            $table->decimal('nilai_rata_rata_ijazah', 5, 2)->nullable();
            $table->decimal('total_nilai', 5, 2)->nullable();
            $table->unsignedInteger('peringkat')->nullable();

            $table->string('status', 30)->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamp('diterima_at')->nullable();
            $table->timestamp('daftar_ulang_at')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
