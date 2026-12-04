<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\MasterData\StoreAcademicYearRequest;
use App\Http\Requests\MasterData\UpdateAcademicYearRequest;
use App\Services\MasterData\AcademicYearService;
use Inertia\Inertia;

class AcademicYearController extends Controller
{
    public function __construct(
        private AcademicYearService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $years = $this->service->getAll($request->validated());
        return Inertia::render('MasterData/AcademicYear/Index', [
            'years' => $years,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/AcademicYear/Form');
    }

    public function store(StoreAcademicYearRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $year = $this->service->findById($id);
        return Inertia::render('MasterData/AcademicYear/Form', [
            'year' => $year,
        ]);
    }

    public function update(UpdateAcademicYearRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());
        return redirect()->route('academic-years.index')
            ->with('success', 'Tahun akademik berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);
            return redirect()->back()->with('success', 'Tahun akademik berhasil dihapus.');
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('warning', $e->getMessage());
        }
    }
}
