<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\ParentModel;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class ParentModelController extends Controller
{
    public function index(IndexRequest $request)
    {
        $parents = ParentModel::query()
            ->withCount('students')
            ->search($request->search, ['nama_ayah', 'nama_ibu', 'nik_ayah', 'nik_ibu'])
            ->orderBy('nama_ayah')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('MasterData/ParentModel/Index', [
            'parents' => $parents,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/ParentModel/Form', [
            'parent' => new ParentModel,
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        ParentModel::create($request->validate([
            'nik_ayah' => 'nullable|string|max:20',
            'nama_ayah' => 'required|string|max:200',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'nik_ibu' => 'nullable|string|max:20',
            'nama_ibu' => 'required|string|max:200',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:200',
        ]));
        return redirect()->back()->with('success', 'Orang tua berhasil ditambahkan.');
    }

    public function edit(ParentModel $parent)
    {
        return Inertia::render('MasterData/ParentModel/Form', [
            'parent' => $parent,
        ]);
    }

    public function update(IndexRequest $request, ParentModel $parent): RedirectResponse
    {
        $parent->update($request->validate([
            'nik_ayah' => 'nullable|string|max:20',
            'nama_ayah' => 'required|string|max:200',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'nik_ibu' => 'nullable|string|max:20',
            'nama_ibu' => 'required|string|max:200',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:200',
        ]));
        return redirect()->back()->with('success', 'Orang tua berhasil diperbarui.');
    }

    public function destroy(ParentModel $parent): RedirectResponse
    {
        $parent->delete();
        return redirect()->back()->with('success', 'Orang tua berhasil dihapus.');
    }
}
