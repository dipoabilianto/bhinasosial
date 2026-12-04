<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Services\Academic\ReportGenerationService;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function __construct(
        private ReportGenerationService $service
    ) {}

    public function index()
    {
        return Inertia::render('Academic/Report/Index');
    }

    public function generate()
    {
        // Logic generate report
        return redirect()->back()->with('success', 'Laporan berhasil digenerate.');
    }
}
