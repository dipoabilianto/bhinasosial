<?php

declare(strict_types=1);

use App\Models\MasterData\SchoolDay;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $days = [
            ['hari' => 'Senin', 'is_active' => true],
            ['hari' => 'Selasa', 'is_active' => true],
            ['hari' => 'Rabu', 'is_active' => true],
            ['hari' => 'Kamis', 'is_active' => true],
            ['hari' => 'Jumat', 'is_active' => true],
            ['hari' => 'Sabtu', 'is_active' => false],
            ['hari' => 'Minggu', 'is_active' => false],
        ];

        foreach ($days as $day) {
            SchoolDay::firstOrCreate(
                ['hari' => $day['hari']],
                $day,
            );
        }
    }

    public function down(): void
    {
        SchoolDay::whereIn('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])->forceDelete();
    }
};
