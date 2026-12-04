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

        DB::statement('UPDATE school_classes sc JOIN competency_skills cs ON cs.id = sc.competency_skill_id SET sc.department_id = cs.department_id');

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
