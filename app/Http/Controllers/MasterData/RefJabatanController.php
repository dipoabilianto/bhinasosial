<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Http\Requests\MasterData\StoreRefJabatanRequest;
use App\Services\MasterData\RefJabatanService;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class RefJabatanController extends Controller
{
    public function __construct(
        private RefJabatanService $service
    ) {}

    public function index(IndexRequest $request)
    {
        $jabatans = $this->service->getAll($request->validated());
        return Inertia::render('MasterData/RefJabatan/Index', [
            'jabatans' => $jabatans,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/RefJabatan/Form');
    }

    public function store(StoreRefJabatanRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->route('ref-jabatan.index')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $jabatan = $this->service->findById($id);
        return Inertia::render('MasterData/RefJabatan/Form', [
            'jabatan' => $jabatan,
        ]);
    }

    public function update(StoreRefJabatanRequest $request, int $id): RedirectResponse
    {
        $this->service->update($id, $request->validated());
        return redirect()->route('ref-jabatan.index')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Jabatan berhasil dihapus.');
    }
}
