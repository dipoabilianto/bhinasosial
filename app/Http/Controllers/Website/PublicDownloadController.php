<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Download;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PublicDownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::published()
            ->get(['id', 'judul', 'file', 'kategori', 'format', 'ukuran', 'unduhan']);

        $grouped = $downloads->groupBy('kategori');

        return Inertia::render('Website/Download', [
            'downloads' => $downloads,
            'grouped' => $grouped,
        ]);
    }

    public function downloadFile(Request $request, Download $download): RedirectResponse
    {
        $download->increment('unduhan');
        return Storage::disk('public')->download($download->file, $download->judul . '.' . $download->format);
    }
}
