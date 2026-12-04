<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Academic\FinalScore;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Department;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use App\Models\Website\Announcement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_guru' => Teacher::count(),
            'total_siswa' => Student::where('status', 'aktif')->count(),
            'total_kelas' => StudyGroup::count(),
            'total_mapel' => Subject::count(),
            'total_jurusan' => Department::count(),
            'total_tahun_ajar' => AcademicYear::count(),
        ];

        $studyGroups = StudyGroup::with('schoolClass.gradeLevel')
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->withCount('classAssignments')
            ->get()
            ->map(fn ($sg) => [
                'nama' => $sg->nama,
                'tingkat' => $sg->schoolClass?->gradeLevel?->tingkat ?? 0,
                'siswa' => $sg->class_assignments_count,
            ])
            ->groupBy('tingkat')
            ->map(fn ($items, $tingkat) => [
                'tingkat' => "Kelas {$tingkat}",
                'total' => $items->sum('siswa'),
                'rombel' => $items->count(),
            ])
            ->values();

        $activeSemester = Semester::whereHas('academicYear', fn ($q) => $q->where('is_active', true))
            ->where('is_active', true)
            ->first();

        $averageScores = [];
        if ($activeSemester) {
            $averageScores = FinalScore::with('subject')
                ->where('semester_id', $activeSemester->id)
                ->select('subject_id', DB::raw('ROUND(AVG(nilai_akhir), 1) as rata_rata'))
                ->groupBy('subject_id')
                ->orderByDesc('rata_rata')
                ->get()
                ->map(fn ($fs) => [
                    'nama' => $fs->subject?->nama ?? 'Unknown',
                    'rata_rata' => (float) $fs->rata_rata,
                ]);
        }

        $user = Auth::user()->load('roles');

        $recentActivities = Activity::latest()
            ->take(5)
            ->get()
            ->map(fn ($a) => [
                'description' => $a->description,
                'causer_name' => $a->causer?->name ?? 'System',
                'created_at' => $a->created_at->toISOString(),
            ]);

        $role = $user->roles->first()?->name;

        $announcements = Announcement::published()
            ->forRole($role)
            ->latest()
            ->take(5)
            ->get(['id', 'judul', 'konten', 'target_role', 'published_at', 'created_at']);

        return Inertia::render('Dashboard/Index', [
            'stats' => $stats,
            'user' => $user,
            'announcements' => $announcements,
            'studyGroupStats' => $studyGroups,
            'averageScores' => $averageScores,
            'recentActivities' => $recentActivities,
        ]);
    }
}
