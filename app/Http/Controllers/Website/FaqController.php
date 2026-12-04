<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Faq;
use App\Repositories\Website\FaqRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FaqController extends Controller
{
    public function __construct(
        private FaqRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $faqs = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Faq/Index', [
            'faqs' => $faqs,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Faq/Form', [
            'faq' => new Faq,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pertanyaan' => 'required|string|max:500',
            'jawaban' => 'required|string',
            'kategori' => 'nullable|string|max:100',
            'urutan' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published',
        ]);

        Faq::create($data);

        return redirect()->to('/website/faqs')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return Inertia::render('Website/Faq/Form', [
            'faq' => $faq,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $data = $request->validate([
            'pertanyaan' => 'required|string|max:500',
            'jawaban' => 'required|string',
            'kategori' => 'nullable|string|max:100',
            'urutan' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published',
        ]);

        $faq->update($data);

        return redirect()->to('/website/faqs')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();
        return redirect()->back()->with('success', 'FAQ berhasil dihapus.');
    }
}
