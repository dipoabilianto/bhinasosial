<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Academic\AttendanceRepository;
use App\Repositories\Academic\ScheduleRepository;
use App\Repositories\Academic\ScoreRepository;
use App\Repositories\MasterData\AcademicYearRepository;
use App\Repositories\MasterData\DepartmentRepository;
use App\Repositories\MasterData\SchoolProfileRepository;
use App\Repositories\MasterData\StudentRepository;
use App\Repositories\MasterData\StudyGroupRepository;
use App\Repositories\MasterData\SubjectRepository;
use App\Repositories\MasterData\TeacherRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SchoolProfileRepository::class);
        $this->app->bind(AcademicYearRepository::class);
        $this->app->bind(DepartmentRepository::class);
        $this->app->bind(SubjectRepository::class);
        $this->app->bind(TeacherRepository::class);
        $this->app->bind(StudentRepository::class);
        $this->app->bind(StudyGroupRepository::class);
        $this->app->bind(ScheduleRepository::class);
        $this->app->bind(AttendanceRepository::class);
        $this->app->bind(ScoreRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
