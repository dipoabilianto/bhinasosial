<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\FinalScore;
use Inertia\Inertia;

class FinalScoreController extends Controller
{
    public function index(IndexRequest $request)
    {
        $finalScores = FinalScore::query()
            ->with(['student:id,nama_lengkap,nis', 'subject:id,kode,nama', 'semester:id,nama', 'academicYear:id,nama'])
            ->orderBy('id', 'desc')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('Academic/FinalScore/Index', [
            'final_scores' => $finalScores,
        ]);
    }
}
