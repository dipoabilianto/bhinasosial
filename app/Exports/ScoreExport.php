<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Academic\FinalScore;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ScoreExport implements FromView, WithTitle, WithColumnWidths, WithStyles
{
    public function __construct(
        private StudyGroup $studyGroup,
        private Semester $semester,
    ) {}

    public function view(): View
    {
        $students = $this->studyGroup->classAssignments()
            ->with('student')
            ->get()
            ->pluck('student')
            ->filter();

        $subjects = $this->studyGroup->schedules()
            ->with('subject')
            ->get()
            ->pluck('subject')
            ->unique('id');

        $finalScores = FinalScore::where('semester_id', $this->semester->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->whereIn('subject_id', $subjects->pluck('id'))
            ->get()
            ->keyBy(fn ($fs) => "{$fs->student_id}_{$fs->subject_id}");

        return view('exports.scores', [
            'studyGroup' => $this->studyGroup,
            'semester' => $this->semester,
            'students' => $students,
            'subjects' => $subjects,
            'finalScores' => $finalScores,
        ]);
    }

    public function title(): string
    {
        return "Nilai {$this->studyGroup->nama}";
    }

    public function columnWidths(): array
    {
        $cols = ['A' => 6, 'B' => 25, 'C' => 18];
        $subjects = $this->studyGroup->schedules()
            ->with('subject')
            ->get()
            ->pluck('subject')
            ->unique('id');

        $col = 'D';
        foreach ($subjects as $subject) {
            $cols[$col] = max(15, strlen($subject->nama) * 2);
            $col++;
        }

        return $cols;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('1')->getFont()->setBold(true);
        $sheet->getStyle('1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF3B82F6');
        $sheet->getStyle('1')->getFont()->getColor()->setARGB('FFFFFFFF');

        return [];
    }
}
