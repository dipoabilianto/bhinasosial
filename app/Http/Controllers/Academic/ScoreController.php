<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\Score;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use App\Models\MasterData\Subject;
use App\Services\Academic\ScoreService;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ScoreExport;
use App\Notifications\ScoreEntered;

class ScoreController extends Controller
{
    public function __construct(
        private ScoreService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $studyGroupIds = $this->getFilteredStudyGroupIds($request);

        $filters = $request->validated();

        if ($studyGroupIds !== null) {
            $requestedStudyGroupId = $filters['study_group_id'] ?? null;
            if ($requestedStudyGroupId) {
                if (!in_array((int) $requestedStudyGroupId, $studyGroupIds->toArray())) {
                    abort(403, 'Anda tidak memiliki akses ke rombel ini.');
                }
            } else {
                $filters['study_group_id'] = $studyGroupIds->toArray();
            }
        }

        $scores = $this->service->getAll($filters);

        $studyGroupsQuery = StudyGroup::select('id', 'nama')->orderBy('nama');
        $subjectsQuery = Subject::select('id', 'kode', 'nama')->orderBy('nama');

        if ($studyGroupIds !== null) {
            $studyGroupsQuery->whereIn('id', $studyGroupIds);
            $subjectIds = \App\Models\Academic\Schedule::whereIn('study_group_id', $studyGroupIds)
                ->pluck('subject_id')->unique();
            $subjectsQuery->whereIn('id', $subjectIds);
        }

        return Inertia::render('Academic/Score/Index', [
            'scores' => $scores,
            'study_groups' => $studyGroupsQuery->get(),
            'subjects' => $subjectsQuery->get(),
            'semesters' => Semester::select('id', 'nama', 'academic_year_id')
                ->with('academicYear:id,nama')->orderBy('id', 'desc')->get()
                ->map(fn($s) => ['id' => $s->id, 'label' => $s->academicYear?->nama . ' ' . $s->nama]),
        ]);
    }

    public function create()
    {
        return redirect()->route('scores.input');
    }

    public function input(Request $request, $studyGroupId = null)
    {
        $studyGroupIds = $this->getFilteredStudyGroupIds($request);

        $studyGroupsQuery = StudyGroup::select('id', 'nama')->orderBy('nama');
        $subjectsQuery = Subject::select('id', 'kode', 'nama')->orderBy('nama');

        if ($studyGroupIds !== null) {
            $studyGroupsQuery->whereIn('id', $studyGroupIds);
            $subjectIds = \App\Models\Academic\Schedule::whereIn('study_group_id', $studyGroupIds)
                ->pluck('subject_id')->unique();
            $subjectsQuery->whereIn('id', $subjectIds);
        }

        if ($studyGroupIds !== null && $studyGroupId) {
            if (!in_array((int) $studyGroupId, $studyGroupIds->toArray())) {
                abort(403, 'Anda tidak memiliki akses ke rombel ini.');
            }
        }

        $studyGroups = $studyGroupsQuery->get();
        $subjects = $subjectsQuery->get();
        $students = $studyGroupId
            ? \App\Models\MasterData\Student::whereHas('classAssignments', fn($q) => $q->where('study_group_id', $studyGroupId))
                ->select('id', 'nis', 'nama_lengkap')->orderBy('nama_lengkap')->get()
            : [];

        return Inertia::render('Academic/Score/Input', [
            'study_group_id' => $studyGroupId ? (int) $studyGroupId : null,
            'subject_id' => null,
            'students' => $students,
            'study_groups' => $studyGroups,
            'subjects' => $subjects,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'study_group_id' => 'required|exists:study_groups,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'student_id' => 'required|exists:students,id',
            'tipe' => 'required|string|max:20',
            'nilai' => 'required|numeric|between:0,100',
            'bobot' => 'nullable|integer|min:0',
            'tanggal' => 'nullable|date',
        ]);
        $this->service->create($data);
        return redirect()->back()->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function bulkStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'study_group_id' => 'required|exists:study_groups,id',
            'subject_id' => 'required|exists:subjects,id',
            'jenis' => 'required|string|max:20',
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $studyGroupIds = $this->getFilteredStudyGroupIds($request);
        if ($studyGroupIds !== null && !$studyGroupIds->contains((int) $data['study_group_id'])) {
            abort(403, 'Anda tidak memiliki akses ke rombel ini.');
        }

        $subject = \App\Models\MasterData\Subject::find($data['subject_id']);

        foreach ($data['scores'] as $studentId => $nilai) {
            if ($nilai !== null) {
                Score::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'subject_id' => $data['subject_id'],
                        'tipe'       => $data['jenis'],
                    ],
                    [
                        'nilai'           => $nilai,
                        'semester_id'     => $this->getActiveSemesterId(),
                        'academic_year_id' => $this->getActiveAcademicYearId(),
                        'study_group_id'   => $data['study_group_id'],
                        'teacher_id'       => auth()->user()->teacher?->id,
                    ]
                );

                $student = \App\Models\MasterData\Student::find($studentId);
                if ($student && $subject) {
                    auth()->user()->notify(new ScoreEntered(
                        student: $student,
                        subject: $subject,
                        jenis: $data['jenis'],
                        nilai: $nilai,
                    ));
                }
            }
        }

        return redirect()->back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function export(Request $request)
    {
        $data = $request->validate([
            'study_group_id' => 'required|exists:study_groups,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        $studyGroupIds = $this->getFilteredStudyGroupIds($request);
        if ($studyGroupIds !== null && !$studyGroupIds->contains((int) $data['study_group_id'])) {
            abort(403, 'Anda tidak memiliki akses ke rombel ini.');
        }

        $studyGroup = StudyGroup::findOrFail($data['study_group_id']);
        $semester = Semester::findOrFail($data['semester_id']);

        $filename = "Nilai_{$studyGroup->nama}_{$semester->nama}.xlsx";

        return Excel::download(
            new ScoreExport($studyGroup, $semester),
            $filename
        );
    }

    private function getActiveSemesterId(): ?int
    {
        return \App\Models\MasterData\Semester::where('is_active', true)->value('id');
    }

    private function getActiveAcademicYearId(): ?int
    {
        return request('academic_year_id') ?? \App\Models\MasterData\AcademicYear::where('is_active', true)->value('id');
    }

    public function edit(int $id)
    {
        $score = $this->service->findById($id);
        return Inertia::render('Academic/Score/Form', [
            'score' => $score,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'study_group_id' => 'required|exists:study_groups,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'student_id' => 'required|exists:students,id',
            'tipe' => 'required|string|max:20',
            'nilai' => 'required|numeric|between:0,100',
            'bobot' => 'nullable|integer|min:0',
            'tanggal' => 'nullable|date',
        ]);
        $this->service->update($id, $data);
        return redirect()->back()->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Nilai berhasil dihapus.');
    }
}
