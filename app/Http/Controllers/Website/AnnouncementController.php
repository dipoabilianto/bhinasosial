<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->paginate(20);
        return Inertia::render('Website/Announcement/Index', [
            'announcements' => $announcements,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Announcement/Form', [
            'announcement' => new Announcement,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'konten' => 'required|string',
            'target_role' => 'nullable|string|max:50',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        Announcement::create($data);

        return redirect()->to('/website/announcements')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement)
    {
        return Inertia::render('Website/Announcement/Form', [
            'announcement' => $announcement,
        ]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'konten' => 'required|string',
            'target_role' => 'nullable|string|max:50',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        $announcement->update($data);

        return redirect()->to('/website/announcements')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        return redirect()->back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
