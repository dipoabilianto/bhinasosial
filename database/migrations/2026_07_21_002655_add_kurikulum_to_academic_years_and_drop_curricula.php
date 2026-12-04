<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->string('kurikulum', 100)->nullable()->after('nama');
        });

        Schema::dropIfExists('curricula');
    }

    public function down(): void
    {
        Schema::create('curricula', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->boolean('is_active')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropColumn('kurikulum');
        });
    }
};
