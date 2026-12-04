<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\TeacherSubject;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Subject;
use App\Models\MasterData\Teacher;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class TeacherSubjectController extends Controller
{
    public function index(IndexRequest $request)
    {
        $teacherSubjects = TeacherSubject::query()
            ->with(['academicYear:id,nama', 'teacher:id,nama_lengkap', 'subject:id,kode,nama'])
            ->orderBy('id')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('Academic/TeacherSubject/Index', [
            'teacher_subjects' => $teacherSubjects,
        ]);
    }

    public function create()
    {
        return Inertia::render('Academic/TeacherSubject/Form', [
            'teacher_subject' => new TeacherSubject,
            'academic_years' => AcademicYear::select('id', 'nama')->orderBy('nama', 'desc')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        TeacherSubject::firstOrCreate($data);

        return redirect()->back()->with('success', 'Pengampu mata pelajaran berhasil ditambahkan.');
    }

    public function edit(TeacherSubject $teacherSubject)
    {
        return Inertia::render('Academic/TeacherSubject/Form', [
            'teacher_subject' => $teacherSubject,
            'academic_years' => AcademicYear::select('id', 'nama')->orderBy('nama', 'desc')->get(),
            'teachers' => Teacher::select('id', 'nama_lengkap')->orderBy('nama_lengkap')->get(),
            'subjects' => Subject::select('id', 'kode', 'nama')->orderBy('nama')->get(),
        ]);
    }

    public function update(IndexRequest $request, TeacherSubject $teacherSubject): RedirectResponse
    {
        $teacherSubject->update($request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
        ]));
        return redirect()->back()->with('success', 'Pengampu mata pelajaran berhasil diperbarui.');
    }

    public function destroy(TeacherSubject $teacherSubject): RedirectResponse
    {
        $teacherSubject->delete();
        return redirect()->back()->with('success', 'Pengampu mata pelajaran berhasil dihapus.');
    }
}
