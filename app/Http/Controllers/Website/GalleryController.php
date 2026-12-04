<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Gallery;
use App\Repositories\Website\GalleryRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class GalleryController extends Controller
{
    public function __construct(
        private GalleryRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $galleries = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Gallery/Index', [
            'galleries' => $galleries,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Gallery/Form', [
            'gallery' => new Gallery,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'cover_img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('cover_img')) {
            $data['cover_img'] = $request->file('cover_img')->store('galleries', 'public');
        }

        Gallery::create($data);

        return redirect()->to('/website/galleries')->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        $gallery->load('items');
        return Inertia::render('Website/Gallery/Form', [
            'gallery' => $gallery,
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'cover_img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('cover_img')) {
            if ($gallery->cover_img) {
                Storage::disk('public')->delete($gallery->cover_img);
            }
            $data['cover_img'] = $request->file('cover_img')->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()->to('/website/galleries')->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->load('items');
        foreach ($gallery->items as $item) {
            Storage::disk('public')->delete($item->image);
        }
        if ($gallery->cover_img) {
            Storage::disk('public')->delete($gallery->cover_img);
        }
        $gallery->items()->delete();
        $gallery->delete();

        return redirect()->back()->with('success', 'Galeri berhasil dihapus.');
    }

    public function uploadImage(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'caption' => 'nullable|string|max:200',
        ]);

        $path = $request->file('image')->store('galleries/' . $gallery->id, 'public');
        $maxSort = $gallery->items()->max('sort_order') ?? 0;

        $gallery->items()->create([
            'image' => $path,
            'caption' => $data['caption'] ?? null,
            'sort_order' => $maxSort + 1,
        ]);

        return redirect()->back()->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function deleteImage(Gallery $gallery, $itemId): RedirectResponse
    {
        $item = $gallery->items()->findOrFail($itemId);
        Storage::disk('public')->delete($item->image);
        $item->delete();

        return redirect()->back()->with('success', 'Gambar berhasil dihapus.');
    }
}
