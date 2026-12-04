<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Agenda;
use App\Repositories\Website\AgendaRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AgendaController extends Controller
{
    public function __construct(
        private AgendaRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $agendas = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Agenda/Index', [
            'agendas' => $agendas,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Agenda/Form', [
            'agenda' => new Agenda,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jam' => 'nullable|string',
            'lokasi' => 'nullable|string|max:200',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        Agenda::create($data);

        return redirect()->to('/website/agendas')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return Inertia::render('Website/Agenda/Form', [
            'agenda' => $agenda,
        ]);
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jam' => 'nullable|string',
            'lokasi' => 'nullable|string|max:200',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $agenda->update($data);

        return redirect()->to('/website/agendas')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $agenda->delete();
        return redirect()->back()->with('success', 'Agenda berhasil dihapus.');
    }
}
