<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Banner;
use App\Repositories\Website\BannerRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class BannerController extends Controller
{
    public function __construct(
        private BannerRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $banners = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Banner/Index', [
            'banners' => $banners,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Banner/Form', [
            'banner' => new Banner,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'subjudul' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'link' => 'nullable|string|max:500',
            'tombol_teks' => 'nullable|string|max:50',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gambar_mobile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'urutan' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published',
        ]);

        $data['gambar'] = $request->file('gambar')->store('banners', 'public');

        if ($request->hasFile('gambar_mobile')) {
            $data['gambar_mobile'] = $request->file('gambar_mobile')->store('banners', 'public');
        }

        Banner::create($data);

        return redirect()->to('/website/banners')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return Inertia::render('Website/Banner/Form', [
            'banner' => $banner,
        ]);
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'subjudul' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'link' => 'nullable|string|max:500',
            'tombol_teks' => 'nullable|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gambar_mobile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'urutan' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('gambar')) {
            if ($banner->gambar) {
                Storage::disk('public')->delete($banner->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('banners', 'public');
        }

        if ($request->hasFile('gambar_mobile')) {
            if ($banner->gambar_mobile) {
                Storage::disk('public')->delete($banner->gambar_mobile);
            }
            $data['gambar_mobile'] = $request->file('gambar_mobile')->store('banners', 'public');
        }

        $banner->update($data);

        return redirect()->to('/website/banners')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        if ($banner->gambar) {
            Storage::disk('public')->delete($banner->gambar);
        }
        $banner->delete();

        return redirect()->back()->with('success', 'Banner berhasil dihapus.');
    }
}
