<?php

declare(strict_types=1);

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\PPDB\Registration;
use App\Models\PPDB\RegistrationWave;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PpdbController extends Controller
{
    public function index()
    {
        $waves = RegistrationWave::open()->get(['id', 'nama', 'jalur', 'tanggal_mulai', 'tanggal_selesai', 'kuota']);

        return Inertia::render('Website/PPDB', [
            'waves' => $waves,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'wave_id' => 'required|exists:registration_waves,id',
            'nama_lengkap' => 'required|string|max:200',
            'panggilan' => 'nullable|string|max:50',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string|max:50',
            'nik' => 'nullable|string|max:20',
            'nisn' => 'nullable|string|max:20',
            'anak_ke' => 'nullable|integer|min:1',
            'jumlah_saudara' => 'nullable|integer|min:0',
            'alamat' => 'nullable|string',
            'rt_rw' => 'nullable|string|max:20',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'asal_sekolah' => 'nullable|string|max:200',
            'tahun_lulus' => 'nullable|integer|min:2000|max:2099',
            'nama_ayah' => 'nullable|string|max:200',
            'nama_ibu' => 'nullable|string|max:200',
            'nama_wali' => 'nullable|string|max:200',
            'telepon_ortu' => 'nullable|string|max:20',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'penghasilan_ortu' => 'nullable|string|max:50',
        ]);

        $wave = RegistrationWave::findOrFail($data['wave_id']);
        $data['jalur_pendaftaran'] = $wave->jalur;

        $data['nomor_pendaftaran'] = 'PPDB-' . now()->format('Ymd') . '-' . str_pad((string) (Registration::withTrashed()->count() + 1), 4, '0', STR_PAD_LEFT);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ppdb/foto', 'public');
        }

        Registration::create($data);

        return redirect()->to('/ppdb/success');
    }

    public function success()
    {
        return Inertia::render('Website/PPDBSuccess');
    }
}
