<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\SchoolDay;
use Illuminate\Http\RedirectResponse;

class SchoolDayController extends Controller
{
    public function update(IndexRequest $request, SchoolDay $schoolDay): RedirectResponse
    {
        $schoolDay->update($request->validate([
            'is_active' => 'nullable|boolean',
        ]));
        return redirect()->back()->with('success', 'Hari sekolah berhasil diperbarui.');
    }
}
