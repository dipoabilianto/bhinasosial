<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table) {
            $table->bigInteger('department_id')->unsigned()->nullable()->after('grade_level_id');
        });

        // Portable (MySQL & SQLite): set department_id from the related competency_skill.
        DB::table('school_classes')
            ->whereNotNull('competency_skill_id')
            ->update([
                'department_id' => DB::raw('(SELECT department_id FROM competency_skills WHERE competency_skills.id = school_classes.competency_skill_id)'),
            ]);

        DB::statement('UPDATE school_classes SET department_id = (SELECT id FROM departments LIMIT 1) WHERE department_id IS NULL');

        Schema::table('school_classes', function (Blueprint $table) {
            $table->bigInteger('department_id')->unsigned()->nullable(false)->change();
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};
