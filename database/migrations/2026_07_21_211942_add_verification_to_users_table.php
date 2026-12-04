<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('verification_key', 60)->nullable()->after('remember_token');
            $table->string('verification_key_plain', 6)->nullable()->after('verification_key');
            $table->boolean('verification_enabled')->default(false)->after('verification_key_plain');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['verification_key', 'verification_key_plain', 'verification_enabled']);
        });
    }
};
