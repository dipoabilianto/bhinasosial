<?php

declare(strict_types=1);

namespace Database\Seeders;

use Database\Seeders\Academic\ClassAssignmentSeeder;
use Database\Seeders\Academic\StudyGroupSeeder;
use Database\Seeders\MasterData\DepartmentSeeder;
use Database\Seeders\MasterData\GradeLevelSeeder;
use Database\Seeders\MasterData\LessonHourSeeder;
use Database\Seeders\MasterData\RoomSeeder;
use Database\Seeders\MasterData\SchoolClassSeeder;
use Database\Seeders\MasterData\SchoolDaySeeder;
use Database\Seeders\MasterData\StudentSeeder;
use Database\Seeders\MasterData\SubjectSeeder;
use Database\Seeders\MasterData\RefJabatanSeeder;
use Database\Seeders\MasterData\TeacherSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Auth & Settings
            PermissionSeeder::class,
            SchoolProfileSeeder::class,
            AcademicYearSeeder::class,
            UserSeeder::class,
            MenuVisibilitySeeder::class,

            // Master Data
            DepartmentSeeder::class,
            GradeLevelSeeder::class,
            SubjectSeeder::class,
            RefJabatanSeeder::class,
            TeacherSeeder::class,
            RoomSeeder::class,
            SchoolDaySeeder::class,
            LessonHourSeeder::class,
            SchoolClassSeeder::class,
            StudentSeeder::class,

            // Academic
            StudyGroupSeeder::class,
            ClassAssignmentSeeder::class,

            // Website Content
            WebsiteSeeder::class,
        ]);
    }
}
