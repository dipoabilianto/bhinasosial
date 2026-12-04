<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Agenda;
use Inertia\Inertia;

class PublicAgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::published()
            ->select('id', 'judul', 'tanggal_mulai', 'tanggal_selesai', 'jam', 'lokasi', 'deskripsi')
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(12);

        return Inertia::render('Website/AgendaPublic', [
            'agendas' => $agendas,
        ]);
    }
}
