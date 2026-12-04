<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        ['table' => 'departments', 'column' => 'kode', 'index' => 'departments_kode_unique'],
        ['table' => 'competency_skills', 'column' => 'kode', 'index' => 'competency_skills_kode_unique'],
        ['table' => 'rooms', 'column' => 'kode', 'index' => 'rooms_kode_unique'],
        ['table' => 'subjects', 'column' => 'kode', 'index' => 'subjects_kode_unique'],
        ['table' => 'school_days', 'column' => 'hari', 'index' => 'school_days_hari_unique'],
        ['table' => 'lesson_hours', 'column' => 'jam_ke', 'index' => 'lesson_hours_jam_ke_unique'],
    ];

    public function up(): void
    {
        foreach ($this->tables as $t) {
            Schema::table($t['table'], function (Blueprint $table) use ($t) {
                $table->dropUnique($t['index']);
                $table->unique([$t['column'], 'deleted_at'], $t['index']);
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $t) {
            Schema::table($t['table'], function (Blueprint $table) use ($t) {
                $table->dropUnique($t['index']);
                $table->unique($t['column'], $t['index']);
            });
        }
    }
};
