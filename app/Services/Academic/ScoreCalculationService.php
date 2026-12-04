<?php

declare(strict_types=1);

namespace App\Services\Academic;

use App\Enums\ScoreType;
use App\Models\Academic\FinalScore;
use App\Models\Academic\Score;
use App\Repositories\Academic\ScoreRepository;
use Illuminate\Support\Facades\DB;

class ScoreCalculationService
{
    public function __construct(
        private ScoreRepository $scoreRepository
    ) {}

    public function calculateFinalScore(int $studentId, int $subjectId, int $semesterId, int $academicYearId): FinalScore
    {
        $rataTugas = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::Tugas->value
        );
        $nilaiUts = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::UTS->value
        );
        $nilaiUas = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::UAS->value
        );
        $nilaiPraktik = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::Praktik->value
        );
        $nilaiSikap = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::Sikap->value
        );
        $nilaiEkstra = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::Ekstrakurikuler->value
        );
        $rataKehadiran = $this->scoreRepository->getAverageByType(
            $studentId, $subjectId, $semesterId, ScoreType::Kehadiran->value
        );

        $nilaiAkhir = $this->calculateWeightedScore(
            $rataTugas, $nilaiUts, $nilaiUas, $nilaiPraktik
        );

        $tuntas = !is_null($nilaiAkhir) && $nilaiAkhir >= 75;

        $predikat = $this->getPredicate($nilaiAkhir);

        return FinalScore::updateOrCreate(
            [
                'student_id' => $studentId,
                'subject_id' => $subjectId,
                'semester_id' => $semesterId,
            ],
            [
                'academic_year_id' => $academicYearId,
                'rata_rata_tugas' => $rataTugas,
                'nilai_uts' => $nilaiUts,
                'nilai_uas' => $nilaiUas,
                'nilai_praktik' => $nilaiPraktik,
                'nilai_sikap' => $nilaiSikap,
                'nilai_ekstra' => $nilaiEkstra,
                'nilai_kehadiran' => $rataKehadiran,
                'nilai_akhir' => $nilaiAkhir,
                'predikat' => $predikat,
                'tuntas' => $tuntas,
            ]
        );
    }

    private function calculateWeightedScore(
        ?float $rataTugas,
        ?float $nilaiUts,
        ?float $nilaiUas,
        ?float $nilaiPraktik
    ): ?float {
        $totalBobot = 0;
        $totalNilai = 0;

        if ($rataTugas !== null) { $totalNilai += $rataTugas * 40; $totalBobot += 40; }
        if ($nilaiUts !== null) { $totalNilai += $nilaiUts * 25; $totalBobot += 25; }
        if ($nilaiUas !== null) { $totalNilai += $nilaiUas * 25; $totalBobot += 25; }
        if ($nilaiPraktik !== null) { $totalNilai += $nilaiPraktik * 10; $totalBobot += 10; }

        if ($totalBobot === 0) {
            return null;
        }

        return round($totalNilai / $totalBobot, 2);
    }

    private function getPredicate(?float $nilai): ?string
    {
        if ($nilai === null) return null;
        return match (true) {
            $nilai >= 92 => 'A',
            $nilai >= 83 => 'B+',
            $nilai >= 75 => 'B',
            $nilai >= 65 => 'C+',
            $nilai >= 60 => 'C',
            $nilai >= 50 => 'D',
            default => 'E',
        };
    }
}
