<?php

declare(strict_types=1);

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\PPDB\Registration;
use App\Repositories\PPDB\RegistrationRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RegistrationController extends Controller
{
    public function __construct(
        private RegistrationRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $registrations = $this->repository->getAll($request->validated());
        return Inertia::render('PPDB/Index', [
            'registrations' => $registrations,
        ]);
    }

    public function show(Registration $registration)
    {
        $registration->load('wave');
        return Inertia::render('PPDB/Show', [
            'registration' => $registration,
        ]);
    }

    public function updateStatus(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:pending,lulus_administrasi,tidak_lulus_administrasi,lulus_seleksi,tidak_lulus_seleksi,diterima,ditolak,daftar_ulang',
            'catatan' => 'nullable|string',
        ]);

        $updateData = $data;

        if ($data['status'] === 'diterima') {
            $updateData['diterima_at'] = now();
            $updateData['nomor_ujian'] = $updateData['nomor_ujian'] ?? 'UJ-' . now()->format('Ymd') . '-' . str_pad((string) $registration->id, 4, '0', STR_PAD_LEFT);
        }

        if ($data['status'] === 'daftar_ulang') {
            $updateData['daftar_ulang_at'] = now();
        }

        $registration->update($updateData);

        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    public function updateScore(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'nilai_tes' => 'nullable|numeric|min:0|max:100',
            'nilai_wawancara' => 'nullable|numeric|min:0|max:100',
            'nilai_rata_rata_ijazah' => 'nullable|numeric|min:0|max:100',
        ]);

        $data['total_nilai'] = collect([$data['nilai_tes'], $data['nilai_wawancara'], $data['nilai_rata_rata_ijazah']])
            ->filter()
            ->avg();

        $registration->update($data);

        return redirect()->back()->with('success', 'Nilai berhasil diperbarui.');
    }

    public function generatePeringkat(Request $request): RedirectResponse
    {
        $gelombang = $request->validate(['wave_id' => 'required|exists:registration_waves,id']);

        $daftar = Registration::where('wave_id', $gelombang['wave_id'])
            ->whereIn('status', ['lulus_seleksi', 'diterima', 'daftar_ulang'])
            ->orderByDesc('total_nilai')
            ->get();

        foreach ($daftar as $i => $reg) {
            $reg->update(['peringkat' => $i + 1]);
        }

        return redirect()->back()->with('success', 'Peringkat berhasil digenerate.');
    }

    public function kartuPeserta(Registration $registration)
    {
        $school = \App\Models\MasterData\SchoolProfile::active()->first();
        $pdf = Pdf::loadView('pdf.kartu-peserta', [
            'registration' => $registration,
            'school' => $school,
        ]);
        return $pdf->stream('kartu-peserta-' . $registration->nomor_pendaftaran . '.pdf');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();
        return redirect()->back()->with('success', 'Pendaftaran berhasil dihapus.');
    }
}
