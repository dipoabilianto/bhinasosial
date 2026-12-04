<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Website\Post;
use App\Repositories\Website\PostRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct(
        private PostRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $posts = $this->repository->getAll($request->validated());
        return Inertia::render('Website/Post/Index', [
            'posts' => $posts,
        ]);
    }

    public function create()
    {
        return Inertia::render('Website/Post/Form', [
            'post' => new Post,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'konten' => 'required|string',
            'kategori' => 'nullable|string|max:50',
            'status' => 'required|in:draft,published',
            'publish_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $data['slug'] = Str::slug($data['judul']);
        $data['author_id'] = auth()->id();

        Post::create($data);

        return redirect()->to('/website/posts')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        return Inertia::render('Website/Post/Form', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'konten' => 'required|string',
            'kategori' => 'nullable|string|max:50',
            'status' => 'required|in:draft,published',
            'publish_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $data['slug'] = Str::slug($data['judul']);

        $post->update($data);

        return redirect()->to('/website/posts')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        return redirect()->back()->with('success', 'Berita berhasil dihapus.');
    }
}
