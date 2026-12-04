<?php

declare(strict_types=1);

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Academic\FinalScore;
use App\Models\Academic\Transcript;
use App\Models\MasterData\SchoolProfile;
use App\Models\MasterData\Semester;
use App\Models\MasterData\Student;
use App\Notifications\TranscriptGenerated;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class TranscriptController extends Controller
{
    public function index(IndexRequest $request)
    {
        $transcripts = Transcript::query()
            ->with('student:id,nama_lengkap,nis')
            ->orderBy('id', 'desc')
            ->paginate($request->per_page ?? 10);

        return Inertia::render('Academic/Transcript/Index', [
            'transcripts' => $transcripts,
        ]);
    }

    public function create()
    {
        $students = Student::select('id', 'nis', 'nama_lengkap')
            ->orderBy('nama_lengkap')
            ->get();

        return Inertia::render('Academic/Transcript/Form', [
            'transcript' => new Transcript,
            'students' => $students,
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $existingTranscript = Transcript::where('student_id', $validated['student_id'])->first();

        if ($existingTranscript) {
            return redirect()->route('transcripts.edit', $existingTranscript->id)
                ->with('error', 'Siswa ini sudah memiliki transkrip. Silakan edit transkrip yang sudah ada.');
        }

        $student = Student::findOrFail($validated['student_id']);
        $year = now()->format('Y');
        $lastTranscript = Transcript::where('nomor_transkrip', 'like', "TR-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $lastTranscript
            ? (int) explode('-', $lastTranscript->nomor_transkrip)[2] + 1
            : 1;

        $validated['nomor_transkrip'] = sprintf('TR-%s-%04d', $year, $nextNumber);

        $transcript = Transcript::create($validated);

        return redirect()->route('transcripts.edit', $transcript->id)
            ->with('success', 'Transkrip berhasil dibuat. Silakan Generate PDF.');
    }

    public function edit(Transcript $transcript)
    {
        $students = Student::select('id', 'nis', 'nama_lengkap')
            ->orderBy('nama_lengkap')
            ->get();

        return Inertia::render('Academic/Transcript/Form', [
            'transcript' => $transcript->load('student:id,nama_lengkap,nis'),
            'students' => $students,
        ]);
    }

    public function update(IndexRequest $request, Transcript $transcript): RedirectResponse
    {
        $transcript->update($request->validate([
            'student_id' => 'required|exists:students,id',
        ]));

        return redirect()->back()->with('success', 'Transkrip berhasil diperbarui.');
    }

    public function destroy(Transcript $transcript): RedirectResponse
    {
        if ($transcript->file_pdf && Storage::exists($transcript->file_pdf)) {
            Storage::delete($transcript->file_pdf);
        }
        $transcript->delete();

        return redirect()->route('transcripts.index')->with('success', 'Transkrip berhasil dihapus.');
    }

    public function generatePdf(Transcript $transcript): RedirectResponse
    {
        $transcript->load('student');
        $student = $transcript->student;

        $school = SchoolProfile::select(
            'id', 'nama_sekolah', 'npsn', 'nss', 'alamat', 'kelurahan',
            'kecamatan', 'kota', 'provinsi', 'kode_pos', 'email', 'telepon',
            'logo', 'kepala_sekolah', 'transcript_config'
        )->first();

        $config = $school?->transcript_config ?? [];

        $defaultConfig = [
            'template' => 'formal',
            'show_logo' => true,
            'columns' => ['no', 'tugas', 'uts', 'uas', 'praktik', 'na', 'predikat', 'tuntas'],
            'show_kkm' => true,
            'show_average' => true,
            'show_rank' => false,
            'show_attendance_summary' => true,
            'footer_notes' => '',
            'signatures' => [
                ['label' => 'Kepala Sekolah', 'field' => 'kepala_sekolah'],
                ['label' => 'Wali Kelas', 'field' => 'wali_kelas'],
                ['label' => 'Siswa', 'field' => 'siswa'],
            ],
        ];

        $config = array_merge($defaultConfig, $config);

        $semesters = Semester::with('academicYear')
            ->whereHas('finalScores', fn($q) => $q->where('student_id', $student->id))
            ->orderBy('id')
            ->get();

        $scoresBySemester = [];
        foreach ($semesters as $semester) {
            $scores = FinalScore::with('subject')
                ->where('student_id', $student->id)
                ->where('semester_id', $semester->id)
                ->orderBy('subject_id')
                ->get();

            $label = $semester->academicYear->nama . ' - ' . $semester->nama;
            $scoresBySemester[$label] = $scores;
        }

        $allFinalScores = FinalScore::where('student_id', $student->id)
            ->whereNotNull('nilai_akhir')
            ->pluck('nilai_akhir');

        $overallAverage = $allFinalScores->count() > 0
            ? $allFinalScores->avg()
            : 0;

        $kkm = 75;

        $firstStudyGroup = $student->classAssignments()
            ->with('studyGroup.waliKelas')
            ->first();

        $waliKelas = $firstStudyGroup?->studyGroup?->waliKelas?->nama ?? '__________________';

        $attendanceSummary = [
            'sakit' => $student->attendances()
                ->where('status', 'sakit')
                ->count(),
            'izin' => $student->attendances()
                ->where('status', 'izin')
                ->count(),
            'alpha' => $student->attendances()
                ->where('status', 'alpha')
                ->count(),
        ];

        $viewName = match ($config['template'] ?? 'formal') {
            'compact' => 'pdf.transkrip-compact',
            'modern' => 'pdf.transkrip-modern',
            default => 'pdf.transkrip-formal',
        };

        $pdf = Pdf::loadView($viewName, compact(
            'school', 'transcript', 'student', 'scoresBySemester',
            'overallAverage', 'kkm', 'waliKelas', 'attendanceSummary', 'config'
        ));

        $filename = "Transkrip_{$student->nis}_{$transcript->nomor_transkrip}.pdf";
        $path = "transcripts/{$filename}";
        Storage::put($path, $pdf->output());

        $transcript->update(['file_pdf' => $path]);

        auth()->user()->notify(new TranscriptGenerated($transcript));

        return redirect()->back()->with('success', 'PDF transkrip berhasil dibuat.');
    }

    public function download(Transcript $transcript)
    {
        if (!$transcript->file_pdf || !Storage::exists($transcript->file_pdf)) {
            return redirect()->back()->with('error', 'File PDF belum tersedia. Silakan Generate PDF terlebih dahulu.');
        }

        return Storage::download($transcript->file_pdf);
    }
}
