# Bhina Sosial — Architecture Guide

## Pola Arsitektur

```
Route → Middleware (auth + permission)
  → Controller
  → FormRequest (validasi + authorization)
  → Service Layer (business logic, transaksi)
  → Repository (data access, query)
  → Model (Eloquent ORM)
  → Response (Inertia::render atau redirect)
```

### Alur Data SPA

```
Vue Form
  ↓ Inertia POST (tanpa reload halaman)
Laravel Controller
  ↓
Form Request Validation
  ↓
Service Layer
  ↓
Repository
  ↓
Database
  ↓
Return Inertia::render()
  ↓
Vue Auto Refresh (reactive)
```

---

## Struktur Folder Lengkap

```
app/
├── Console/
│   └── Commands/
│       ├── BackupDatabase.php
│       └── SyncAcademicYear.php
├── Enums/
│   ├── AttendanceType.php
│   ├── GenderType.php
│   ├── ReligionType.php
│   ├── ScoreType.php
│   └── StudentStatus.php
├── Exceptions/
│   └── BusinessException.php
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php
│   │   ├── DashboardController.php
│   │   ├── Auth/
│   │   │   └── LoginController.php
│   │   ├── MasterData/
│   │   │   ├── SchoolProfileController.php
│   │   │   ├── AcademicYearController.php
│   │   │   ├── DepartmentController.php
│   │   │   ├── CompetencySkillController.php
│   │   │   ├── GradeLevelController.php
│   │   │   ├── SchoolClassController.php
│   │   │   ├── StudyGroupController.php
│   │   │   ├── SubjectController.php
│   │   │   ├── CurriculumController.php
│   │   │   ├── LessonHourController.php
│   │   │   ├── SchoolDayController.php
│   │   │   ├── RoomController.php
│   │   │   ├── TeacherController.php
│   │   │   ├── EmployeeController.php
│   │   │   ├── StudentController.php
│   │   │   └── ParentController.php
│   │   ├── Academic/
│   │   │   ├── ClassAssignmentController.php
│   │   │   ├── TeacherSubjectController.php
│   │   │   ├── ScheduleController.php
│   │   │   ├── AttendanceController.php
│   │   │   ├── KkmController.php
│   │   │   ├── ScoreController.php
│   │   │   ├── FinalScoreController.php
│   │   │   ├── ReportController.php
│   │   │   └── TranscriptController.php
│   │   └── Website/
│   │       └── LandingPageController.php
│   ├── Middleware/
│   │   └── EnsureSchoolProfileExists.php
│   ├── Requests/
│   │   ├── Auth/
│   │   │   └── LoginRequest.php
│   │   ├── MasterData/
│   │   │   ├── StoreSchoolProfileRequest.php
│   │   │   ├── UpdateSchoolProfileRequest.php
│   │   │   ├── StoreAcademicYearRequest.php
│   │   │   ├── UpdateAcademicYearRequest.php
│   │   │   ├── StoreDepartmentRequest.php
│   │   │   ├── UpdateDepartmentRequest.php
│   │   │   ├── StoreSubjectRequest.php
│   │   │   ├── UpdateSubjectRequest.php
│   │   │   ├── StoreTeacherRequest.php
│   │   │   ├── UpdateTeacherRequest.php
│   │   │   ├── StoreStudentRequest.php
│   │   │   └── UpdateStudentRequest.php
│   │   └── Academic/
│   │       ├── StoreScheduleRequest.php
│   │       ├── UpdateScheduleRequest.php
│   │       ├── StoreAttendanceRequest.php
│   │       └── StoreScoreRequest.php
│   └── Resources/
│       ├── TeacherResource.php
│       ├── StudentResource.php
│       └── ScoreResource.php
├── Models/
│   ├── MasterData/
│   │   ├── SchoolProfile.php
│   │   ├── AcademicYear.php
│   │   ├── Semester.php
│   │   ├── Department.php
│   │   ├── CompetencySkill.php
│   │   ├── GradeLevel.php
│   │   ├── SchoolClass.php
│   │   ├── StudyGroup.php
│   │   ├── Subject.php
│   │   ├── Curriculum.php
│   │   ├── LessonHour.php
│   │   ├── SchoolDay.php
│   │   ├── Room.php
│   │   ├── Teacher.php
│   │   ├── Employee.php
│   │   ├── Student.php
│   │   └── Parent.php
│   ├── Academic/
│   │   ├── ClassAssignment.php
│   │   ├── TeacherSubject.php
│   │   ├── Schedule.php
│   │   ├── Attendance.php
│   │   ├── Kkm.php
│   │   ├── Score.php
│   │   ├── FinalScore.php
│   │   ├── Report.php
│   │   └── Transcript.php
│   └── User.php
├── Repositories/
│   ├── BaseRepository.php
│   ├── BaseRepositoryInterface.php
│   ├── MasterData/
│   │   ├── SchoolProfileRepository.php
│   │   ├── AcademicYearRepository.php
│   │   ├── DepartmentRepository.php
│   │   ├── SubjectRepository.php
│   │   ├── TeacherRepository.php
│   │   ├── StudentRepository.php
│   │   └── StudyGroupRepository.php
│   └── Academic/
│       ├── ScheduleRepository.php
│       ├── AttendanceRepository.php
│       └── ScoreRepository.php
├── Services/
│   ├── BaseService.php
│   ├── MasterData/
│   │   ├── SchoolProfileService.php
│   │   ├── AcademicYearService.php
│   │   ├── DepartmentService.php
│   │   ├── SubjectService.php
│   │   ├── TeacherService.php
│   │   ├── StudentService.php
│   │   └── StudyGroupService.php
│   ├── Academic/
│   │   ├── ScheduleService.php
│   │   ├── AttendanceService.php
│   │   ├── ScoreCalculationService.php
│   │   ├── ReportGenerationService.php
│   │   └── TranscriptService.php
│   └── Import/
│       └── ExcelImportService.php
├── Traits/
│   ├── HasSchoolYear.php
│   ├── HasPagination.php
│   └── Searchable.php
└── Providers/
    ├── AppServiceProvider.php
    └── RepositoryServiceProvider.php

database/
├── migrations/
│   ├── 2024_01_01_000001_create_school_profiles_table.php
│   ├── 2024_01_01_000002_create_academic_years_table.php
│   ├── 2024_01_01_000003_create_semesters_table.php
│   ├── 2024_01_01_000004_create_departments_table.php
│   ├── 2024_01_01_000005_create_competency_skills_table.php
│   ├── 2024_01_01_000006_create_grade_levels_table.php
│   ├── 2024_01_01_000007_create_school_classes_table.php
│   ├── 2024_01_01_000008_create_study_groups_table.php
│   ├── 2024_01_01_000009_create_subjects_table.php
│   ├── 2024_01_01_000010_create_curricula_table.php
│   ├── 2024_01_01_000011_create_lesson_hours_table.php
│   ├── 2024_01_01_000012_create_school_days_table.php
│   ├── 2024_01_01_000013_create_rooms_table.php
│   ├── 2024_01_01_000014_create_teachers_table.php
│   ├── 2024_01_01_000015_create_employees_table.php
│   ├── 2024_01_01_000016_create_students_table.php
│   ├── 2024_01_01_000017_create_parents_table.php
│   ├── 2024_01_01_000018_create_permission_tables.php
│   ├── 2024_02_01_000001_create_class_assignments_table.php
│   ├── 2024_02_01_000002_create_teacher_subjects_table.php
│   ├── 2024_02_01_000003_create_schedules_table.php
│   ├── 2024_02_01_000004_create_attendances_table.php
│   ├── 2024_02_01_000005_create_kkm_table.php
│   ├── 2024_02_01_000006_create_scores_table.php
│   ├── 2024_02_01_000007_create_final_scores_table.php
│   ├── 2024_02_01_000008_create_reports_table.php
│   └── 2024_02_01_000009_create_transcripts_table.php
├── factories/
│   ├── SchoolProfileFactory.php
│   ├── AcademicYearFactory.php
│   ├── DepartmentFactory.php
│   ├── SubjectFactory.php
│   ├── TeacherFactory.php
│   ├── StudentFactory.php
│   ├── StudyGroupFactory.php
│   └── UserFactory.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── SchoolProfileSeeder.php
    ├── AcademicYearSeeder.php
    ├── PermissionSeeder.php
    └── UserSeeder.php

resources/
├── js/
│   ├── app.js
│   ├── layouts/
│   │   ├── DashboardLayout.vue
│   │   ├── WebsiteLayout.vue
│   │   └── AuthLayout.vue
│   ├── pages/
│   │   ├── Dashboard/
│   │   │   └── Index.vue
│   │   ├── MasterData/
│   │   │   ├── SchoolProfile/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── AcademicYear/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Department/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Subject/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Teacher/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   └── Student/
│   │   │       ├── Index.vue
│   │   │       └── Form.vue
│   │   ├── Academic/
│   │   │   ├── StudyGroup/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Schedule/
│   │   │   │   ├── Index.vue
│   │   │   │   └── Form.vue
│   │   │   ├── Attendance/
│   │   │   │   └── Index.vue
│   │   │   └── Score/
│   │   │       ├── Index.vue
│   │   │       └── Input.vue
│   │   └── Auth/
│   │       └── Login.vue
│   ├── components/
│   │   ├── ui/
│   │   │   ├── BasePage.vue
│   │   │   ├── BaseTable.vue
│   │   │   ├── BaseForm.vue
│   │   │   ├── BaseModal.vue
│   │   │   ├── BaseCard.vue
│   │   │   ├── EmptyState.vue
│   │   │   ├── ErrorState.vue
│   │   │   └── LoadingState.vue
│   │   ├── charts/
│   │   │   ├── BarChart.vue
│   │   │   ├── LineChart.vue
│   │   │   └── PieChart.vue
│   │   └── partials/
│   │       ├── Sidebar.vue
│   │       ├── Topbar.vue
│   │       └── Footer.vue
│   ├── composables/
│   │   ├── useAuth.js
│   │   ├── useToast.js
│   │   ├── useConfirm.js
│   │   └── usePagination.js
│   └── helpers/
│       ├── formatters.js
│       └── validators.js
├── css/
│   └── app.css
└── views/
    └── app.blade.php
```

---

## Flow Data per Request

### CREATE (Contoh: Tambah Guru)

```
[Vue] TeacherForm.vue
  ↓ submit (Inertia POST /dashboard/teachers)
[Web] TeacherController@store
  ↓ inject
[FormRequest] StoreTeacherRequest
  ↓ authorize()  → cek permission 'master-data.create'
  ↓ rules()      → validasi input
  ↓ passed
[Service] TeacherService@create
  ↓ DB::transaction
  ↓ 1. Create User + hash password
  ↓ 2. Create Teacher + relasi ke User
  ↓ 3. Assign role 'guru'
  ↓ 4. Log activity
  ↓ commit
[Repository] TeacherRepository@create
  ↓
[Model] Teacher::create()
  ↓ return
[Service] return TeacherResource
  ↓
[Controller] redirect()->back() with success
  ↓
[Vue] Toast sukses, table refresh otomatis via Inertia
```

### READ (Contoh: List Guru dengan Filter)

```
[Vue] TeacherIndex.vue (mounted / pagination / search)
  ↓ Inertia GET /dashboard/teachers?page=1&search=xxx
[Controller] TeacherController@index
  ↓ inject
[Request] TeacherIndexRequest
  ↓ passed filters
[Repository] TeacherRepository@getAll(filters)
  ↓
[Model] Teacher::query()
  ↓ ->with('user', 'subjects')
  ↓ ->when(search, search scope)
  ↓ ->paginate(15)
  ↓ return
[Controller] Inertia::render('MasterData/Teacher/Index', [
    'teachers' => TeacherResource::collection($teachers),
    'filters' => request()->validated()
])
  ↓
[Vue] Props updated → table re-render reaktif
```

---

## Konvensi Kode

### PHP
- **Strict types** di semua file (`declare(strict_types=1)`)
- **Return type** pada semua method
- **Property promotion** di constructor (PHP 8.4)
- Enum untuk nilai tetap (tipe absen, jenis kelamin, agama)
- Service method: `create()`, `update()`, `delete()`, `find()`, `getAll()`
- Repository method: `create()`, `update()`, `delete()`, `findById()`, `getAll()`

### Vue 3 Composition API
- `<script setup>` — no `export default`
- Naming: `camelCase` untuk fungsi, `PascalCase` untuk komponen
- Composables: `use` prefix (useToast, useAuth)
- Props: type + required + default explicit
- Emits: array of strings, terdefinisi
- Template refs: same name as ref variable

### Database
- Auto-increment ID (bukan UUID) — lebih cepat, sederhana
- `unsignedBigInteger` untuk foreign key
- `softDeletes()` di semua master data
- `timestamps()` di semua tabel
- Nama tabel: `snake_case` plural
- Nama kolom: `snake_case` singular
- Foreign key: `{table}_id`

### CSS
- Utility-first Tailwind
- Naming vars: `--prefix-*` di CSS
- Dark mode: `dark:` prefix + class strategy
