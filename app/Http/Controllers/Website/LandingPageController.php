<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Alumni\Alumni;
use App\Models\MasterData\Department;
use App\Models\MasterData\Teacher;
use App\Models\Website\Advantage;
use App\Models\Website\Banner;
use App\Models\Website\Faq;
use App\Models\Website\Gallery;
use App\Models\Website\Menu;
use App\Models\Website\Post;
use App\Models\Website\Achievement;
use Inertia\Inertia;

class LandingPageController extends Controller
{
    public function index()
    {
        $banners = Banner::published()->get([
            'judul', 'subjudul', 'deskripsi', 'link', 'tombol_teks',
            'gambar', 'gambar_mobile', 'urutan',
        ]);

        $teachers = Teacher::where('status', true)
            ->select('id', 'nama_lengkap', 'gelar_depan', 'gelar_belakang', 'foto')
            ->limit(8)
            ->get();

        $departments = Department::select('id', 'kode', 'nama', 'deskripsi')
            ->withCount([
                'competencySkills as jumlah_jurusan',
                'subjects as jumlah_mapel',
            ])
            ->get();

        $latestPosts = Post::published()
            ->select('id', 'judul', 'slug', 'kategori', 'cover_img', 'publish_at')
            ->with('author:id,name')
            ->latest('publish_at')
            ->limit(6)
            ->get();

        $achievements = Achievement::published()
            ->select('id', 'judul', 'jenis', 'tingkat', 'tahun', 'cover_img')
            ->latest()
            ->limit(10)
            ->get();

        $galleries = Gallery::published()
            ->select('id', 'judul', 'cover_img')
            ->with(['items' => function ($q) {
                $q->select('id', 'gallery_id', 'image', 'caption')->limit(12);
            }])
            ->limit(4)
            ->get();

        $faqs = Faq::published()
            ->select('id', 'pertanyaan', 'jawaban', 'kategori')
            ->limit(12)
            ->get();

        $advantages = Advantage::published()
            ->select('id', 'icon', 'judul', 'deskripsi')
            ->limit(6)
            ->get();

        $testimonials = Alumni::whereNotNull('testimoni')
            ->select('id', 'student_id', 'testimoni', 'instansi', 'tahun_lulus')
            ->with('student:id,nama_lengkap,foto')
            ->latest()
            ->limit(10)
            ->get();

        $menus = Menu::with(['children' => function ($q) {
            $q->published();
        }])->published()->whereNull('parent_id')->get([
            'id', 'nama', 'slug', 'icon', 'url', 'route', 'target', 'urutan',
        ]);

        $stats = [
            'guru' => Teacher::where('status', true)->count(),
            'siswa' => \App\Models\MasterData\Student::where('status', true)->count(),
            'jurusan' => Department::count(),
            'prestasi' => Achievement::published()->count(),
            'alumni' => Alumni::count(),
            'berita' => Post::published()->count(),
        ];

        return Inertia::render('Website/LandingPage', [
            'banners' => $banners,
            'teachers' => $teachers,
            'departments' => $departments,
            'latestPosts' => $latestPosts,
            'achievements' => $achievements,
            'galleries' => $galleries,
            'faqs' => $faqs,
            'advantages' => $advantages,
            'testimonials' => $testimonials,
            'menus' => $menus,
            'stats' => $stats,
        ]);
    }
}
