<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Achievement;
use App\Repositories\Website\AchievementRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AchievementController extends Controller
{
    public function __construct(
        private AchievementRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $achievements = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Achievement/Index', [
            'achievements' => $achievements,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Achievement/Form', [
            'achievement' => new Achievement,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'jenis' => 'nullable|string|max:50',
            'tingkat' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:2000|max:2099',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        Achievement::create($data);

        return redirect()->to('/website/achievements')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement)
    {
        return Inertia::render('Website/Achievement/Form', [
            'achievement' => $achievement,
        ]);
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'jenis' => 'nullable|string|max:50',
            'tingkat' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:2000|max:2099',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $achievement->update($data);

        return redirect()->to('/website/achievements')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();
        return redirect()->back()->with('success', 'Prestasi berhasil dihapus.');
    }
}
