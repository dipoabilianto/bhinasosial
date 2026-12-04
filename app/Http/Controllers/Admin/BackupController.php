<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class BackupController extends Controller
{
    private function getBackupDisk()
    {
        return Storage::disk('local');
    }

    private function getBackupDir(): string
    {
        return config('app.name', 'laravel-backup');
    }

    public function index()
    {
        $disk = $this->getBackupDisk();
        $dir = $this->getBackupDir();
        $files = [];

        if ($disk->exists($dir)) {
            $all = $disk->allFiles($dir);
            sort($all);

            foreach (array_reverse($all) as $path) {
                $files[] = [
                    'name' => basename($path),
                    'path' => $path,
                    'size' => $disk->size($path),
                    'size_formatted' => $this->formatBytes($disk->size($path)),
                    'last_modified' => $disk->lastModified($path),
                    'last_modified_formatted' => now()->createFromTimestamp($disk->lastModified($path))->isoFormat('DD MMM YYYY, HH:mm'),
                ];
            }
        }

        return Inertia::render('Admin/Backup', [
            'backups' => $files,
        ]);
    }

    public function create(): RedirectResponse
    {
        $exitCode = Artisan::call('backup:run', ['--no-interaction' => true]);

        activity()
            ->causedBy(auth()->user())
            ->log('membuat backup sistem');

        if ($exitCode === 0) {
            return redirect()->back()->with('success', 'Backup berhasil dibuat.');
        }

        return redirect()->back()->with('error', 'Backup gagal: ' . Artisan::output());
    }

    public function download(string $path)
    {
        $disk = $this->getBackupDisk();

        if (!$disk->exists($path)) {
            return redirect()->back()->with('error', 'File backup tidak ditemukan.');
        }

        return $disk->download($path);
    }

    public function destroy(string $path): RedirectResponse
    {
        $disk = $this->getBackupDisk();

        if (!$disk->exists($path)) {
            return redirect()->back()->with('error', 'File backup tidak ditemukan.');
        }

        $disk->delete($path);

        activity()
            ->causedBy(auth()->user())
            ->log('menghapus backup: ' . basename($path));

        return redirect()->back()->with('success', 'Backup berhasil dihapus.');
    }

    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
