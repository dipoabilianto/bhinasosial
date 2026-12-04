<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\CompetencySkill;
use App\Models\MasterData\Department;
use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    public function run(): void
    {
        $grades = GradeLevel::all()->keyBy('tingkat');
        $skills = CompetencySkill::all();
        $departments = Department::all()->keyBy('kode');

        $classes = [
            ['tingkat' => 10, 'department_kode' => 'RPL', 'competency_kode' => 'RPL1', 'nama' => 'X RPL 1'],
            ['tingkat' => 10, 'department_kode' => 'RPL', 'competency_kode' => 'RPL1', 'nama' => 'X RPL 2'],
            ['tingkat' => 10, 'department_kode' => 'AKL', 'competency_kode' => 'AKL1', 'nama' => 'X AKL 1'],
            ['tingkat' => 10, 'department_kode' => 'AKL', 'competency_kode' => 'AKL1', 'nama' => 'X AKL 2'],
            ['tingkat' => 10, 'department_kode' => 'OTKP', 'competency_kode' => 'OTKP1', 'nama' => 'X OTKP 1'],
            ['tingkat' => 10, 'department_kode' => 'BDP', 'competency_kode' => 'BDP1', 'nama' => 'X BDP 1'],
            ['tingkat' => 11, 'department_kode' => 'RPL', 'competency_kode' => 'RPL1', 'nama' => 'XI RPL 1'],
            ['tingkat' => 11, 'department_kode' => 'RPL', 'competency_kode' => 'RPL1', 'nama' => 'XI RPL 2'],
            ['tingkat' => 11, 'department_kode' => 'AKL', 'competency_kode' => 'AKL1', 'nama' => 'XI AKL 1'],
            ['tingkat' => 11, 'department_kode' => 'AKL', 'competency_kode' => 'AKL1', 'nama' => 'XI AKL 2'],
            ['tingkat' => 11, 'department_kode' => 'OTKP', 'competency_kode' => 'OTKP1', 'nama' => 'XI OTKP 1'],
            ['tingkat' => 11, 'department_kode' => 'BDP', 'competency_kode' => 'BDP1', 'nama' => 'XI BDP 1'],
            ['tingkat' => 12, 'department_kode' => 'RPL', 'competency_kode' => 'RPL1', 'nama' => 'XII RPL 1'],
            ['tingkat' => 12, 'department_kode' => 'RPL', 'competency_kode' => 'RPL1', 'nama' => 'XII RPL 2'],
            ['tingkat' => 12, 'department_kode' => 'AKL', 'competency_kode' => 'AKL1', 'nama' => 'XII AKL 1'],
            ['tingkat' => 12, 'department_kode' => 'AKL', 'competency_kode' => 'AKL1', 'nama' => 'XII AKL 2'],
            ['tingkat' => 12, 'department_kode' => 'OTKP', 'competency_kode' => 'OTKP1', 'nama' => 'XII OTKP 1'],
            ['tingkat' => 12, 'department_kode' => 'BDP', 'competency_kode' => 'BDP1', 'nama' => 'XII BDP 1'],
        ];

        foreach ($classes as $data) {
            $gradeLevel = $grades->get($data['tingkat']);
            $department = $departments->get($data['department_kode']);
            $skill = $skills->firstWhere('kode', $data['competency_kode']);

            if (!$gradeLevel || !$department) continue;

            SchoolClass::create([
                'grade_level_id' => $gradeLevel->id,
                'department_id' => $department->id,
                'competency_skill_id' => $skill?->id,
                'nama' => $data['nama'],
            ]);
        }
    }
}
