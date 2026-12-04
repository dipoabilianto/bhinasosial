<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus baris `hari` duplikat, simpan yang id terkecil (portable MySQL & SQLite).
        $duplicateIds = DB::table('school_days as s1')
            ->join('school_days as s2', function ($join) {
                $join->on('s1.hari', '=', 's2.hari')
                     ->on('s1.id', '>', 's2.id');
            })
            ->select('s1.id')
            ->pluck('s1.id');

        if ($duplicateIds->isNotEmpty()) {
            DB::table('school_days')->whereIn('id', $duplicateIds)->delete();
        }
    }

    public function down(): void
    {
        // no reverse — data already existed
    }
};
