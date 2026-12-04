<?php

declare(strict_types=1);

namespace App\Http\Controllers\Correspondence;

use App\Http\Controllers\Controller;
use App\Models\Correspondence\LetterTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LetterTemplateController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::orderBy('nama')->get();
        return Inertia::render('Correspondence/Templates', [
            'templates' => $templates,
        ]);
    }

    public function create()
    {
        return Inertia::render('Correspondence/TemplateForm', [
            'template' => new LetterTemplate,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'konten' => 'required|string',
            'variabel' => 'nullable|array',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        LetterTemplate::create($data);

        return redirect()->to('/correspondence/templates')->with('success', 'Template berhasil ditambahkan.');
    }

    public function edit(LetterTemplate $template)
    {
        return Inertia::render('Correspondence/TemplateForm', [
            'template' => $template,
        ]);
    }

    public function update(Request $request, LetterTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'konten' => 'required|string',
            'variabel' => 'nullable|array',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $template->update($data);

        return redirect()->to('/correspondence/templates')->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(LetterTemplate $template): RedirectResponse
    {
        $template->delete();
        return redirect()->back()->with('success', 'Template berhasil dihapus.');
    }
}
