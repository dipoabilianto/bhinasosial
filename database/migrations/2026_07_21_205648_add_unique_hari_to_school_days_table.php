<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('
            DELETE s1 FROM school_days s1
            JOIN school_days s2 ON s1.hari = s2.hari AND s1.id > s2.id
        ');
    }

    public function down(): void
    {
        // no reverse — data already existed
    }
};
