<?php

declare(strict_types=1);

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\PPDB\RegistrationWave;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RegistrationWaveController extends Controller
{
    public function index()
    {
        $waves = RegistrationWave::orderBy('tanggal_mulai', 'desc')->get();
        return Inertia::render('PPDB/Waves', [
            'waves' => $waves,
        ]);
    }

    public function create()
    {
        return Inertia::render('PPDB/WaveForm', [
            'wave' => new RegistrationWave,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jalur' => 'required|string|max:50',
            'kuota' => 'nullable|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        RegistrationWave::create($data);

        return redirect()->to('/ppdb/waves')->with('success', 'Gelombang berhasil ditambahkan.');
    }

    public function edit(RegistrationWave $wave)
    {
        return Inertia::render('PPDB/WaveForm', [
            'wave' => $wave,
        ]);
    }

    public function update(Request $request, RegistrationWave $wave): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jalur' => 'required|string|max:50',
            'kuota' => 'nullable|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $wave->update($data);

        return redirect()->to('/ppdb/waves')->with('success', 'Gelombang berhasil diperbarui.');
    }

    public function destroy(RegistrationWave $wave): RedirectResponse
    {
        $wave->delete();
        return redirect()->back()->with('success', 'Gelombang berhasil dihapus.');
    }
}
