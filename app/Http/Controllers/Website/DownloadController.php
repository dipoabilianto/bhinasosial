<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Download;
use App\Repositories\Website\DownloadRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DownloadController extends Controller
{
    public function __construct(
        private DownloadRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $downloads = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Download/Index', [
            'downloads' => $downloads,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Download/Form', [
            'download' => new Download,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'file' => 'required|file|max:10240',
            'kategori' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
        ]);

        $file = $request->file('file');
        $data['format'] = $file->getClientOriginalExtension();
        $data['ukuran'] = $file->getSize();
        $data['file'] = $file->store('downloads', 'public');

        Download::create($data);

        return redirect()->to('/website/downloads')->with('success', 'Download berhasil ditambahkan.');
    }

    public function edit(Download $download)
    {
        return Inertia::render('Website/Download/Form', [
            'download' => $download,
        ]);
    }

    public function update(Request $request, Download $download): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'file' => 'nullable|file|max:10240',
            'kategori' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('file')) {
            if ($download->file) {
                Storage::disk('public')->delete($download->file);
            }
            $file = $request->file('file');
            $data['format'] = $file->getClientOriginalExtension();
            $data['ukuran'] = $file->getSize();
            $data['file'] = $file->store('downloads', 'public');
        }

        $download->update($data);

        return redirect()->to('/website/downloads')->with('success', 'Download berhasil diperbarui.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        if ($download->file) {
            Storage::disk('public')->delete($download->file);
        }
        $download->delete();

        return redirect()->back()->with('success', 'Download berhasil dihapus.');
    }
}
