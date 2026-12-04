<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Gallery;
use Inertia\Inertia;

class PublicGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::published()
            ->select('id', 'judul', 'deskripsi', 'cover_img')
            ->with(['items' => function ($q) {
                $q->select('id', 'gallery_id', 'image', 'caption');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return Inertia::render('Website/Galeri', [
            'galleries' => $galleries,
        ]);
    }
}
