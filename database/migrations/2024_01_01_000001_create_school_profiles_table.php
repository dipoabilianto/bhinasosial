<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('npsn')->unique();
            $table->string('nss')->nullable();
            $table->string('akreditasi')->nullable();
            $table->text('alamat');
            $table->string('kelurahan');
            $table->string('kecamatan');
            $table->string('kota');
            $table->string('provinsi');
            $table->string('kode_pos');
            $table->string('email');
            $table->string('website');
            $table->string('telepon');
            $table->string('kepala_sekolah');
            $table->string('yayasan');
            $table->text('visi');
            $table->text('misi');
            $table->text('sejarah');
            $table->text('google_maps');
            $table->json('sosial_media');
            $table->string('logo')->nullable();
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_profiles');
    }
};
