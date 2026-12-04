<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\MasterData\SchoolProfile;
use App\Models\Website\Post;
use Inertia\Inertia;

class PublicPostController extends Controller
{
    public function index()
    {
        $posts = Post::published()
            ->select('id', 'judul', 'slug', 'kategori', 'cover_img', 'publish_at', 'author_id')
            ->with('author:id,name')
            ->orderBy('publish_at', 'desc')
            ->paginate(9);

        return Inertia::render('Website/Berita', [
            'posts' => $posts,
            'seo' => [
                'meta_title' => 'Berita - ' . config('app.name'),
                'meta_description' => 'Berita dan informasi terbaru dari sekolah.',
            ],
        ]);
    }

    public function show(string $slug)
    {
        $post = Post::published()
            ->with('author:id,name')
            ->where('slug', $slug)
            ->firstOrFail();

        return Inertia::render('Website/BeritaDetail', [
            'post' => $post,
            'seo' => [
                'meta_title' => $post->meta_title ?: $post->judul,
                'meta_description' => $post->meta_description,
            ],
        ]);
    }
}
