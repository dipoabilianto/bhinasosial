<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\LessonHour;
use App\Models\MasterData\SchoolDay;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class LessonHourController extends Controller
{
    public function index(IndexRequest $request)
    {
        $lessonHours = LessonHour::query()
            ->search($request->search, ['jam_ke'])
            ->orderBy('jam_ke')
            ->paginate($request->per_page ?? 10);

        $existing = LessonHour::pluck('jam_ke')->sort()->values()->toArray();
        $nextJamKe = 1;
        foreach ($existing as $jam) {
            if ($jam !== $nextJamKe) break;
            $nextJamKe++;
        }

        $previous = $nextJamKe > 1
            ? LessonHour::where('jam_ke', $nextJamKe - 1)->first()
            : null;

        $lastWaktuSelesai = $previous?->waktu_selesai
            ? \Carbon\Carbon::parse($previous->waktu_selesai)->format('H:i')
            : null;

        return Inertia::render('MasterData/LessonHour/Index', [
            'lesson_hours' => $lessonHours,
            'next_jam_ke' => $nextJamKe,
            'school_days' => SchoolDay::orderBy('id')->get()->unique('hari')->values(),
            'last_waktu_selesai' => $lastWaktuSelesai,
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        LessonHour::create($request->validate([
            'jam_ke' => [
                'required', 'integer', 'min:1', 'max:20',
                Rule::unique('lesson_hours', 'jam_ke')->whereNull('deleted_at'),
            ],
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'durasi_menit' => 'required|integer|min:1',
            'is_break' => 'nullable|boolean',
        ]));
        return redirect()->back()->with('success', 'Jam pelajaran berhasil ditambahkan.');
    }

    public function edit(LessonHour $lessonHour)
    {
        return Inertia::render('MasterData/LessonHour/Form', [
            'lesson_hour' => $lessonHour,
        ]);
    }

    public function update(IndexRequest $request, LessonHour $lessonHour): RedirectResponse
    {
        $lessonHour->update($request->validate([
            'jam_ke' => [
                'required', 'integer', 'min:1', 'max:20',
                Rule::unique('lesson_hours', 'jam_ke')->whereNull('deleted_at')->ignore($lessonHour->id),
            ],
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'durasi_menit' => 'required|integer|min:1',
            'is_break' => 'nullable|boolean',
        ]));
        return redirect()->back()->with('success', 'Jam pelajaran berhasil diperbarui.');
    }

    public function destroy(LessonHour $lessonHour): RedirectResponse
    {
        $lessonHour->delete();
        return redirect()->back()->with('success', 'Jam pelajaran berhasil dihapus.');
    }
}
