<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Models\Academic\Attendance;
use App\Models\Academic\FinalScore;
use App\Models\Academic\Report;
use App\Models\Academic\Schedule;
use App\Models\Academic\Score;
use App\Models\Academic\TeacherSubject;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\Semester;
use App\Models\MasterData\StudyGroup;
use App\Repositories\MasterData\AcademicYearRepository;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class AcademicYearService extends BaseService
{
    protected function repository(): string
    {
        return AcademicYearRepository::class;
    }

    public function create(array $data): Model
    {
        $data['tahun_akhir'] = $data['tahun_awal'] + 1;
        $data['nama'] = $data['tahun_awal'] . '/' . $data['tahun_akhir'];
        return parent::create($data);
    }

    public function update(int $id, array $data): Model
    {
        if (isset($data['tahun_awal'])) {
            $data['tahun_akhir'] = $data['tahun_awal'] + 1;
            $data['nama'] = $data['tahun_awal'] . '/' . $data['tahun_akhir'];
        }
        return parent::update($id, $data);
    }

    public function delete(int $id): bool
    {
        $relatedCount = Semester::where('academic_year_id', $id)->count()
            + StudyGroup::where('academic_year_id', $id)->count()
            + Schedule::where('academic_year_id', $id)->count()
            + Attendance::where('academic_year_id', $id)->count()
            + Score::where('academic_year_id', $id)->count()
            + TeacherSubject::where('academic_year_id', $id)->count()
            + FinalScore::where('academic_year_id', $id)->count()
            + Report::where('academic_year_id', $id)->count();

        if ($relatedCount > 0) {
            throw new RuntimeException('Tahun Akademik Sedang Terkoneksi Dengan Data Lain');
        }

        return parent::delete($id);
    }

    public function getActive(): ?AcademicYear
    {
        return $this->repository->getActive();
    }

    public function activate(int $id): AcademicYear
    {
        return $this->repository->activate($id);
    }
}
