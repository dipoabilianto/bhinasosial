<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Academic\AttendanceController;
use App\Http\Controllers\Academic\ClassAssignmentController;
use App\Http\Controllers\Academic\FinalScoreController;
use App\Http\Controllers\Academic\KkmController;
use App\Http\Controllers\Academic\ReportController;
use App\Http\Controllers\Academic\ScheduleController;
use App\Http\Controllers\Academic\ScoreChartController;
use App\Http\Controllers\Academic\ScoreController;
use App\Http\Controllers\Academic\StudyGroupController;
use App\Http\Controllers\Academic\TeacherSubjectController;
use App\Http\Controllers\Academic\TranscriptController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Alumni\AlumniController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterData\AcademicYearController;
use App\Http\Controllers\MasterData\CompetencySkillController;
use App\Http\Controllers\MasterData\DepartmentController;
use App\Http\Controllers\MasterData\EmployeeController;
use App\Http\Controllers\MasterData\GradeLevelController;
use App\Http\Controllers\MasterData\LessonHourController;
use App\Http\Controllers\MasterData\ParentModelController;
use App\Http\Controllers\MasterData\RoomController;
use App\Http\Controllers\MasterData\SchoolClassController;
use App\Http\Controllers\MasterData\SchoolDayController;
use App\Http\Controllers\MasterData\SchoolProfileController;
use App\Http\Controllers\MasterData\SemesterController;
use App\Http\Controllers\MasterData\StudentController;
use App\Http\Controllers\MasterData\SubjectController;
use App\Http\Controllers\MasterData\RefJabatanController;
use App\Http\Controllers\MasterData\TeacherController;
use App\Http\Controllers\Correspondence\LetterController;
use App\Http\Controllers\Correspondence\LetterTemplateController;
use App\Http\Controllers\Inventory\InventoryItemController;
use App\Http\Controllers\PPDB\PpdbController;
use App\Http\Controllers\PPDB\RegistrationController;
use App\Http\Controllers\PPDB\RegistrationWaveController;
use App\Http\Controllers\Website\LandingPageController;
use App\Http\Controllers\Website\AchievementController;
use App\Http\Controllers\Website\AgendaController;
use App\Http\Controllers\Website\AnnouncementController;
use App\Http\Controllers\Website\BannerController;
use App\Http\Controllers\Website\DownloadController;
use App\Http\Controllers\Website\FaqController;
use App\Http\Controllers\Website\GalleryController;
use App\Http\Controllers\Website\PostController;
use App\Http\Controllers\Website\PublicAchievementController;
use App\Http\Controllers\Website\PublicAgendaController;
use App\Http\Controllers\Website\PublicDownloadController;
use App\Http\Controllers\Website\PublicFaqController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\PageOverrideController;
use App\Http\Controllers\Website\PublicGalleryController;
use App\Http\Controllers\Website\PublicPostController;
use App\Models\Alumni\Alumni as AlumniModel;
use App\Models\Correspondence\Letter;
use App\Models\Correspondence\LetterTemplate;
use App\Models\Inventory\InventoryItem;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('home');

Route::get('berita', [PublicPostController::class, 'index'])->name('berita.index');
Route::get('berita/{slug}', [PublicPostController::class, 'show'])->name('berita.show');
Route::get('agenda', [PublicAgendaController::class, 'index'])->name('agenda.index');
Route::get('prestasi', [PublicAchievementController::class, 'index'])->name('prestasi.index');
Route::get('galeri', [PublicGalleryController::class, 'index'])->name('galeri.index');
Route::get('faq', [PublicFaqController::class, 'index'])->name('faq.index');
Route::get('download', [PublicDownloadController::class, 'index'])->name('download.index');
Route::get('download-file/{download}', [PublicDownloadController::class, 'downloadFile'])->name('download.file');

Route::get('ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::post('ppdb/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('ppdb/success', [PpdbController::class, 'success'])->name('ppdb.success');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('verification')->name('verification.')->group(function () {
        Route::get('/', [VerificationController::class, 'index'])->name('index');
        Route::post('generate', [VerificationController::class, 'generate'])->name('generate');
        Route::post('toggle', [VerificationController::class, 'toggle'])->name('toggle');
    });

    Route::get('api/approvers', [VerificationController::class, 'approvers'])->name('api.approvers');
    Route::post('api/verify-key', [VerificationController::class, 'verify'])->name('api.verify-key');
    Route::post('api/unlock-menu', [VerificationController::class, 'unlockMenu'])->name('api.unlock-menu');
    Route::post('api/page-override/{pageKey}/toggle', [PageOverrideController::class, 'toggle'])->name('api.page-override.toggle');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('school-profile')->name('school-profile.')->group(function () {
        Route::get('/', [SchoolProfileController::class, 'index'])->name('index');
        Route::get('/create', [SchoolProfileController::class, 'create'])->name('create');
        Route::post('/', [SchoolProfileController::class, 'store'])->name('store');
    });

    Route::middleware('can:master-data.read')->group(function () {
        Route::resource('academic-years', AcademicYearController::class)
            ->except(['show'])
            ->names('academic-years');

        Route::resource('departments', DepartmentController::class)
            ->except(['show'])
            ->names('departments');

        Route::resource('subjects', SubjectController::class)
            ->except(['show'])
            ->names('subjects');

        Route::resource('grade-levels', GradeLevelController::class)
            ->except(['show'])
            ->names('grade-levels');

        Route::resource('school-classes', SchoolClassController::class)
            ->except(['show'])
            ->names('school-classes');

        Route::resource('semesters', SemesterController::class)
            ->except(['show'])
            ->names('semesters');

        Route::resource('rooms', RoomController::class)
            ->except(['show'])
            ->names('rooms');

        Route::put('school-days/{schoolDay}', [SchoolDayController::class, 'update'])->name('school-days.update');

        Route::post('competency-skills', [CompetencySkillController::class, 'store'])->name('competency-skills.store');
        Route::put('competency-skills/{competencySkill}', [CompetencySkillController::class, 'update'])->name('competency-skills.update');
        Route::delete('competency-skills/{competencySkill}', [CompetencySkillController::class, 'destroy'])->name('competency-skills.destroy');
    });

    Route::middleware('can:master-management.read')->group(function () {
        Route::resource('teachers', TeacherController::class)
            ->except(['show'])
            ->names('teachers');

        Route::resource('ref-jabatan', RefJabatanController::class)
            ->except(['show'])
            ->names('ref-jabatan');

        Route::resource('students', StudentController::class)
            ->except(['show'])
            ->names('students');
        Route::post('students/import', [StudentController::class, 'import'])->name('students.import');

        Route::resource('lesson-hours', LessonHourController::class)
            ->except(['show', 'create'])
            ->names('lesson-hours');

        Route::resource('employees', EmployeeController::class)
            ->except(['show'])
            ->names('employees');

        Route::resource('parents', ParentModelController::class)
            ->except(['show'])
            ->names('parents');

        Route::resource('study-groups', StudyGroupController::class)
            ->except(['show'])
            ->names('study-groups');

        Route::get('schedules/by-group', [ScheduleController::class, 'byGroup'])->name('schedules.by-group');
        Route::get('schedules/grid', [ScheduleController::class, 'grid'])->name('schedules.grid');
        Route::resource('schedules', ScheduleController::class)
            ->except(['show'])
            ->names('schedules');

        Route::get('class-assignments/manage', [ClassAssignmentController::class, 'manage'])->name('class-assignments.manage');
        Route::post('class-assignments/manage', [ClassAssignmentController::class, 'manageStore'])->name('class-assignments.manage.store');

        Route::resource('class-assignments', ClassAssignmentController::class)
            ->except(['show'])
            ->names('class-assignments');
    });

    Route::prefix('website')->name('website.')->middleware('can:website.manage')->group(function () {
        Route::resource('posts', PostController::class)
            ->except(['show'])
            ->names('posts');

        Route::resource('agendas', AgendaController::class)
            ->except(['show'])
            ->names('agendas');

        Route::resource('achievements', AchievementController::class)
            ->except(['show'])
            ->names('achievements');

        Route::resource('galleries', GalleryController::class)
            ->except(['show'])
            ->names('galleries');

        Route::post('galleries/{gallery}/images', [GalleryController::class, 'uploadImage'])->name('galleries.images.upload');
        Route::delete('galleries/{gallery}/images/{itemId}', [GalleryController::class, 'deleteImage'])->name('galleries.images.delete');

        Route::resource('banners', BannerController::class)
            ->except(['show'])
            ->names('banners');

        Route::resource('faqs', FaqController::class)
            ->except(['show'])
            ->names('faqs');

        Route::resource('downloads', DownloadController::class)
            ->except(['show'])
            ->names('downloads');

        Route::resource('announcements', AnnouncementController::class)
            ->except(['show'])
            ->names('announcements');
    });

    Route::prefix('academic')->name('academic.')->middleware('can:academic.read')->group(function () {
        Route::get('attendances/take', [AttendanceController::class, 'take'])->name('attendances.take');
        Route::post('attendances/take', [AttendanceController::class, 'storeBulk'])->name('attendances.store-bulk');
        Route::resource('attendances', AttendanceController::class)
            ->except(['show'])
            ->names('attendances');

        Route::resource('scores', ScoreController::class)
            ->except(['show'])
            ->names('scores');

        Route::post('scores/bulk', [ScoreController::class, 'bulkStore'])->name('scores.bulk');
        Route::get('scores/input/{studyGroupId?}', [ScoreController::class, 'input'])->name('scores.input');
        Route::get('scores/chart', [ScoreChartController::class, 'index'])->name('scores.chart');
        Route::get('scores/chart/student', [ScoreChartController::class, 'studentData'])->name('scores.chart.student');
        Route::get('scores/chart/students-by-group', [ScoreChartController::class, 'studentsByGroup'])->name('scores.chart.students-by-group');
        Route::get('scores/export', [ScoreController::class, 'export'])->name('scores.export');

        Route::resource('kkms', KkmController::class)
            ->except(['show'])
            ->names('kkms');

        Route::resource('teacher-subjects', TeacherSubjectController::class)
            ->except(['show'])
            ->names('teacher-subjects');

        Route::resource('final-scores', FinalScoreController::class)
            ->only(['index'])
            ->names('final-scores');

        Route::resource('transcripts', TranscriptController::class)
            ->except(['show'])
            ->names('transcripts');
        Route::post('transcripts/{transcript}/generate-pdf', [TranscriptController::class, 'generatePdf'])->name('transcripts.generate-pdf');
        Route::get('transcripts/{transcript}/download', [TranscriptController::class, 'download'])->name('transcripts.download');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    });

    Route::prefix('alumni')->name('alumni.')->group(function () {
        Route::model('alumni', AlumniModel::class);
        Route::get('/', [AlumniController::class, 'index'])->name('index');
        Route::post('sync', [AlumniController::class, 'sync'])->name('sync');
        Route::post('{alumni}/tracer', [AlumniController::class, 'updateTracer'])->name('tracer');
        Route::delete('{alumni}', [AlumniController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('correspondence')->name('correspondence.')->group(function () {
        Route::model('template', LetterTemplate::class);
        Route::model('letter', Letter::class);
        Route::resource('templates', LetterTemplateController::class)
            ->except(['show'])
            ->names('templates');
        Route::resource('letters', LetterController::class)
            ->except(['show'])
            ->names('letters');
        Route::post('letters/{letter}/send', [LetterController::class, 'send'])->name('letters.send');
        Route::post('letters/{letter}/archive', [LetterController::class, 'archive'])->name('letters.archive');
    });

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::model('item', InventoryItem::class);
        Route::resource('items', InventoryItemController::class)
            ->except(['show'])
            ->names('items');
        Route::post('items/{item}/mutation', [InventoryItemController::class, 'mutation'])->name('items.mutation');
    });

    Route::prefix('ppdb')->name('ppdb.')->middleware('can:ppdb.manage')->group(function () {
        Route::resource('registrations', RegistrationController::class)
            ->only(['index', 'show', 'destroy'])
            ->names('registrations');
        Route::put('registrations/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('registrations.status');
        Route::put('registrations/{registration}/score', [RegistrationController::class, 'updateScore'])->name('registrations.score');
        Route::post('registrations/generate-peringkat', [RegistrationController::class, 'generatePeringkat'])->name('registrations.peringkat');
        Route::get('kartu/{registration}', [RegistrationController::class, 'kartuPeserta'])->name('kartu');

        Route::resource('waves', RegistrationWaveController::class)
            ->except(['show'])
            ->names('waves');
    });

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::prefix('admin')->name('admin.')->middleware('can:system.settings')->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('appearance', [SettingsController::class, 'appearance'])->name('settings.appearance');
        Route::post('appearance', [SettingsController::class, 'updateAppearance'])->name('settings.appearance.update');
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('backups', [BackupController::class, 'create'])->name('backups.create');
        Route::get('backups/download/{path}', [BackupController::class, 'download'])->name('backups.download')->where('path', '.*');
        Route::delete('backups/{path}', [BackupController::class, 'destroy'])->name('backups.destroy')->where('path', '.*');
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    });
});
