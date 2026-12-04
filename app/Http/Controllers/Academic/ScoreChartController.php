<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Academic\FinalScore;
use App\Models\Academic\Kkm;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use Illuminate\Http\Request;

class ScoreChartController extends Controller
{
    public function index(Request $request)
    {
        $studyGroupIds = $this->getFilteredStudyGroupIds($request);

        $studyGroupsQuery = StudyGroup::with('schoolClass.gradeLevel')
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true));

        if ($studyGroupIds !== null) {
            $studyGroupsQuery->whereIn('id', $studyGroupIds);
        }

        $studyGroups = $studyGroupsQuery->get()
            ->map(fn ($sg) => [
                'id' => $sg->id,
                'nama' => "{$sg->nama} ({$sg->schoolClass?->gradeLevel?->tingkat} - {$sg->schoolClass?->nama})",
            ]);

        $semesters = Semester::whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->get(['id', 'nama']);

        return inertia('Academic/Score/Chart', [
            'studyGroups' => $studyGroups,
            'semesters' => $semesters,
        ]);
    }

    public function studentData(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $semester = Semester::findOrFail($request->semester_id);

        $finalScores = FinalScore::with('subject')
            ->where('student_id', $student->id)
            ->where('semester_id', $semester->id)
            ->get();

        $gradeLevelId = $student->classAssignments()
            ->with('studyGroup.schoolClass')
            ->first()?->studyGroup?->schoolClass?->grade_level_id;

        $subjectIds = $finalScores->pluck('subject_id');

        $kkms = Kkm::whereIn('subject_id', $subjectIds)
            ->when($gradeLevelId, fn ($q) => $q->where('grade_level_id', $gradeLevelId))
            ->get()
            ->keyBy('subject_id');

        $subjects = $finalScores->map(function ($fs) use ($kkms) {
            $kkm = $kkms->get($fs->subject_id)?->nilai ?? 75;

            return [
                'nama' => $fs->subject?->nama ?? 'Unknown',
                'rata_tugas' => (float) $fs->rata_rata_tugas,
                'nilai_uts' => (float) $fs->nilai_uts,
                'nilai_uas' => (float) $fs->nilai_uas,
                'nilai_praktik' => (float) $fs->nilai_praktik,
                'nilai_akhir' => (float) $fs->nilai_akhir,
                'predikat' => $fs->predikat,
                'tuntas' => $fs->tuntas,
                'kkm' => (float) $kkm,
            ];
        });

        $rataRata = $subjects->avg('nilai_akhir');
        $tertinggi = $subjects->sortByDesc('nilai_akhir')->first();
        $terendah = $subjects->sortBy('nilai_akhir')->first();
        $tuntasCount = $subjects->where('tuntas', true)->count();
        $totalCount = $subjects->count();

        return response()->json([
            'student' => [
                'nama' => $student->nama_lengkap,
                'nis' => $student->nis,
                'foto' => $student->foto ? "/storage/{$student->foto}" : null,
            ],
            'semester' => $semester->only('nama'),
            'subjects' => $subjects,
            'stats' => [
                'rata_rata' => round($rataRata, 1),
                'tertinggi' => $tertinggi ? [
                    'nama' => $tertinggi['nama'],
                    'nilai' => $tertinggi['nilai_akhir'],
                ] : null,
                'terendah' => $terendah ? [
                    'nama' => $terendah['nama'],
                    'nilai' => $terendah['nilai_akhir'],
                ] : null,
                'tuntas' => $tuntasCount,
                'total' => $totalCount,
            ],
        ]);
    }

    public function studentsByGroup(Request $request)
    {
        $request->validate([
            'study_group_id' => 'required|exists:study_groups,id',
        ]);

        $studyGroupIds = $this->getFilteredStudyGroupIds($request);
        if ($studyGroupIds !== null && !$studyGroupIds->contains((int) $request->study_group_id)) {
            abort(403, 'Anda tidak memiliki akses ke rombel ini.');
        }

        $students = Student::whereHas('classAssignments', fn ($q) => $q->where('study_group_id', $request->study_group_id))
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get(['id', 'nama_lengkap', 'nis']);

        return response()->json($students);
    }
}
