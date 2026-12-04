<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_overrides', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->boolean('is_unlocked')->default(false);
            $table->foreignId('unlocked_by')->nullable()->constrained('users');
            $table->timestamp('unlocked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_overrides');
    }
};
