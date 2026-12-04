<?php

declare(strict_types=1);

namespace App\Http\Controllers\Correspondence;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Correspondence\Letter;
use App\Models\Correspondence\LetterTemplate;
use App\Repositories\Correspondence\LetterRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LetterController extends Controller
{
    public function __construct(
        private LetterRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $letters = $this->repository->getAll($request->validated());
        $templates = LetterTemplate::where('status', 'aktif')->get(['id', 'nama']);
        return Inertia::render('Correspondence/Index', [
            'letters' => $letters,
            'templates' => $templates,
        ]);
    }

    public function create()
    {
        $templates = LetterTemplate::where('status', 'aktif')->get(['id', 'nama']);
        return Inertia::render('Correspondence/Form', [
            'letter' => new Letter,
            'templates' => $templates,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'template_id' => 'nullable|exists:letter_templates,id',
            'tujuan' => 'nullable|string|max:200',
            'perihal' => 'required|string|max:200',
            'konten' => 'required|string',
            'jenis' => 'nullable|string|max:50',
            'tanggal_surat' => 'nullable|date',
            'status' => 'required|in:draft,terkirim,arsip',
        ]);

        $data['nomor_surat'] = 'SURAT-' . now()->format('Ymd') . '-' . str_pad((string) (Letter::withTrashed()->count() + 1), 4, '0', STR_PAD_LEFT);
        $data['pengirim_id'] = auth()->id();

        Letter::create($data);

        return redirect()->to('/correspondence/letters')->with('success', 'Surat berhasil ditambahkan.');
    }

    public function edit(Letter $letter)
    {
        $templates = LetterTemplate::where('status', 'aktif')->get(['id', 'nama']);
        return Inertia::render('Correspondence/Form', [
            'letter' => $letter,
            'templates' => $templates,
        ]);
    }

    public function update(Request $request, Letter $letter): RedirectResponse
    {
        $data = $request->validate([
            'template_id' => 'nullable|exists:letter_templates,id',
            'tujuan' => 'nullable|string|max:200',
            'perihal' => 'required|string|max:200',
            'konten' => 'required|string',
            'jenis' => 'nullable|string|max:50',
            'tanggal_surat' => 'nullable|date',
            'status' => 'required|in:draft,terkirim,arsip',
        ]);

        $letter->update($data);

        return redirect()->to('/correspondence/letters')->with('success', 'Surat berhasil diperbarui.');
    }

    public function send(Letter $letter): RedirectResponse
    {
        $letter->update([
            'status' => 'terkirim',
            'tanggal_kirim' => now(),
        ]);
        return redirect()->back()->with('success', 'Surat berhasil dikirim.');
    }

    public function archive(Letter $letter): RedirectResponse
    {
        $letter->update(['status' => 'arsip']);
        return redirect()->back()->with('success', 'Surat berhasil diarsipkan.');
    }

    public function destroy(Letter $letter): RedirectResponse
    {
        $letter->delete();
        return redirect()->back()->with('success', 'Surat berhasil dihapus.');
    }
}
