<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\MasterData\StoreSemesterRequest;
use App\Http\Requests\MasterData\UpdateSemesterRequest;
use App\Models\Academic\FinalScore;
use App\Models\Academic\Report;
use App\Models\Academic\Schedule;
use App\Models\Academic\Score;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class SemesterController extends Controller
{
    public function index(IndexRequest $request)
    {
        $semesters = Semester::query()
            ->with('academicYear:id,nama')
            ->search($request->search, ['nama'])
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('MasterData/Semester/Index', [
            'semesters' => $semesters,
            'academic_years' => AcademicYear::select('id', 'nama')->orderBy('nama', 'desc')->get(),
            'existing_semesters' => Semester::selectRaw('academic_year_id, count(*) as total')
                ->groupBy('academic_year_id')
                ->pluck('total', 'academic_year_id'),
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Semester/Form', [
            'semester' => new Semester,
            'academic_years' => AcademicYear::select('id', 'nama')->orderBy('nama', 'desc')->get(),
            'existing_semesters' => Semester::selectRaw('academic_year_id, count(*) as total')
                ->groupBy('academic_year_id')
                ->pluck('total', 'academic_year_id'),
        ]);
    }

    public function store(StoreSemesterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['nama'] = Semester::where('academic_year_id', $data['academic_year_id'])->count() === 0
            ? 'Ganjil'
            : 'Genap';

        Semester::create($data);
        return redirect()->back()->with('success', 'Semester berhasil ditambahkan.');
    }

    public function edit(Semester $semester)
    {
        return Inertia::render('MasterData/Semester/Form', [
            'semester' => $semester,
            'academic_years' => AcademicYear::select('id', 'nama')->orderBy('nama', 'desc')->get(),
            'existing_semesters' => Semester::selectRaw('academic_year_id, count(*) as total')
                ->groupBy('academic_year_id')
                ->pluck('total', 'academic_year_id'),
        ]);
    }

    public function update(UpdateSemesterRequest $request, Semester $semester): RedirectResponse
    {
        $semester->update($request->validated());
        return redirect()->back()->with('success', 'Semester berhasil diperbarui.');
    }

    public function destroy(Semester $semester): RedirectResponse
    {
        $relatedCount = Schedule::where('semester_id', $semester->id)->count()
            + Score::where('semester_id', $semester->id)->count()
            + FinalScore::where('semester_id', $semester->id)->count()
            + Report::where('semester_id', $semester->id)->count();

        if ($relatedCount > 0) {
            return redirect()->back()->with('warning', 'Semester sedang terkoneksi dengan data lain (jadwal, nilai, dll).');
        }

        $semester->delete();
        return redirect()->back()->with('success', 'Semester berhasil dihapus.');
    }
}
