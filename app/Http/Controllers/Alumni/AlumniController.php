<?php

declare(strict_types=1);

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Alumni\Alumni;
use App\Models\MasterData\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AlumniController extends Controller
{
    public function index()
    {
        $alumni = Alumni::with('student')->orderBy('tahun_lulus', 'desc')->paginate(20);

        $stats = [
            'total' => Alumni::count(),
            'per_tahun' => Alumni::selectRaw('tahun_lulus, count(*) as total')
                ->groupBy('tahun_lulus')
                ->orderByDesc('tahun_lulus')
                ->get(),
            'tersurvey' => Alumni::whereNotNull('tracer_at')->count(),
        ];

        return Inertia::render('Alumni/Index', [
            'alumni' => $alumni,
            'stats' => $stats,
        ]);
    }

    public function sync(): RedirectResponse
    {
        $synced = 0;

        Student::where('status', 'alumni')->chunk(100, function ($students) use (&$synced) {
            foreach ($students as $student) {
                Alumni::updateOrCreate(
                    ['student_id' => $student->id],
                    [
                        'tahun_lulus' => $student->tanggal_keluar?->year ?? now()->year,
                        'nama' => $student->nama_lengkap,
                        'telepon' => $student->telepon,
                        'email' => $student->email,
                        'alamat' => $student->alamat,
                    ]
                );
                $synced++;
            }
        });

        return redirect()->back()->with('success', "{$synced} alumni berhasil disinkronkan.");
    }

    public function updateTracer(Request $request, Alumni $alumni): RedirectResponse
    {
        $data = $request->validate([
            'status_setelah_lulus' => 'nullable|string|max:100',
            'instansi' => 'nullable|string|max:200',
            'posisi' => 'nullable|string|max:200',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'universitas' => 'nullable|string|max:200',
            'testimoni' => 'nullable|string',
        ]);

        $data['tracer_at'] = now();
        $alumni->update($data);

        return redirect()->back()->with('success', 'Data tracer study berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni): RedirectResponse
    {
        $alumni->delete();
        return redirect()->back()->with('success', 'Data alumni berhasil dihapus.');
    }
}
