<?php

declare(strict_types=1);

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Faq;
use Inertia\Inertia;

class PublicFaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::published()
            ->get(['id', 'pertanyaan', 'jawaban', 'kategori']);

        $grouped = $faqs->groupBy('kategori');

        return Inertia::render('Website/Faq', [
            'faqs' => $faqs,
            'grouped' => $grouped,
        ]);
    }
}
