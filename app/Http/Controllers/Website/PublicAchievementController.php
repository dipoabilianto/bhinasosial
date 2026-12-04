<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Achievement;
use Inertia\Inertia;

class PublicAchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::published()
            ->select('id', 'judul', 'jenis', 'tingkat', 'tahun', 'deskripsi', 'cover_img')
            ->orderBy('tahun', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return Inertia::render('Website/Prestasi', [
            'achievements' => $achievements,
        ]);
    }
}
