# Fase 1 — Foundation + Akademik Inti

## Task List (175+ file)

### A. Environment Setup
- [x] 01. Update `.env` (MySQL, locale, app name)
- [x] 02. Create database `bhinasosial` di lerd

### B. Install Packages
- [x] 03. `composer require` — spatie/laravel-permission
- [x] 04. `composer require` — spatie/laravel-medialibrary
- [x] 05. `composer require` — spatie/laravel-activitylog
- [x] 06. `composer require` — spatie/laravel-backup
- [x] 07. `composer require` — maatwebsite/laravel-excel
- [x] 08. `composer require` — barryvdh/laravel-dompdf
- [x] 09. `composer require` — intervention/image-laravel
- [x] 10. `npm install` — vue@3, @inertiajs/vue3, @inertiajs/progress
- [x] 11. `npm install` — primevue, @primevue/themes, @primevue/icons, @primevue/forms
- [x] 12. `npm install` — chart.js, vue-chartjs
- [x] 13. `npm install` — motion/vue
- [x] 14. `npm install` — @tailwindcss/forms, tailwindcss-animate
- [x] 15. `npm install` — @heroicons/vue, @floating-ui/vue

### C. Config
- [x] 16. `php artisan vendor:publish` — spatie/permission
- [x] 17. `php artisan vendor:publish` — spatie/media-library
- [x] 18. `php artisan vendor:publish` — spatie/activitylog
- [x] 19. `php artisan vendor:publish` — spatie/backup
- [x] 20. `php artisan vendor:publish` — dompdf
- [x] 21. Update `vite.config.js` — Vue + PrimeVue alias
- [x] 22. Update `resources/js/app.js` — Vue + Inertia + PrimeVue bootstrap
- [x] 23. Update `resources/views/app.blade.php` — Inertia SPA root
- [x] 24. Update `tailwind.config.js`/`app.css` — Tailwind v4 + PrimeVue

### D. Base Layer
- [x] 25. `app/Enums/AttendanceType.php`
- [x] 26. `app/Enums/GenderType.php`
- [x] 27. `app/Enums/ReligionType.php`
- [x] 28. `app/Enums/ScoreType.php`
- [x] 29. `app/Enums/StudentStatus.php`
- [x] 30. `app/Traits/HasSchoolYear.php`
- [x] 31. `app/Traits/Searchable.php`
- [x] 32. `app/Traits/HasPagination.php`
- [x] 33. `app/Exceptions/BusinessException.php`

### E. Migrations (Batch 1 — Master Data)
- [x] 34. `create_school_profiles_table`
- [x] 35. `create_academic_years_table`
- [x] 36. `create_semesters_table`
- [x] 37. `create_departments_table`
- [x] 38. `create_competency_skills_table`
- [x] 39. `create_grade_levels_table`
- [x] 40. `create_school_classes_table`
- [x] 41. `create_study_groups_table`
- [x] 42. `create_subjects_table`
- [x] 43. `create_curricula_table`
- [x] 44. `create_lesson_hours_table`
- [x] 45. `create_school_days_table`
- [x] 46. `create_rooms_table`
- [x] 47. `create_teachers_table`
- [x] 48. `create_employees_table`
- [x] 49. `create_students_table`
- [x] 50. `create_parents_table`
- [x] 51. `update_users_table` (morphs userable + is_active)

### F. Migrations (Batch 2 — Permission)
- [x] 52. `create_permission_tables` (spatie, 5 tabel)

### G. Migrations (Batch 3 — Akademik)
- [x] 53. `create_class_assignments_table`
- [x] 54. `create_teacher_subjects_table`
- [x] 55. `create_schedules_table`
- [x] 56. `create_attendances_table`
- [x] 57. `create_kkm_table`
- [x] 58. `create_scores_table`
- [x] 59. `create_final_scores_table`
- [x] 60. `create_reports_table`
- [x] 61. `create_transcripts_table`

### H. Models (Master Data — 17 file)
- [x] 62. `SchoolProfile.php`
- [x] 63. `AcademicYear.php`
- [x] 64. `Semester.php`
- [x] 65. `Department.php`
- [x] 66. `CompetencySkill.php`
- [x] 67. `GradeLevel.php`
- [x] 68. `SchoolClass.php`
- [x] 69. `StudyGroup.php`
- [x] 70. `Subject.php`
- [x] 71. `Curriculum.php`
- [x] 72. `LessonHour.php`
- [x] 73. `SchoolDay.php`
- [x] 74. `Room.php`
- [x] 75. `Teacher.php`
- [x] 76. `Employee.php`
- [x] 77. `Student.php`
- [x] 78. `Parent.php`

### I. Models (Akademik — 9 file)
- [x] 79. `ClassAssignment.php`
- [x] 80. `TeacherSubject.php`
- [x] 81. `Schedule.php`
- [x] 82. `Attendance.php`
- [x] 83. `Kkm.php`
- [x] 84. `Score.php`
- [x] 85. `FinalScore.php`
- [x] 86. `Report.php`
- [x] 87. `Transcript.php`

### J. Models (User)
- [x] 88. `User.php` (override default — morphs + permission)

### K. Repositories (15 file)
- [x] 89. `BaseRepositoryInterface.php`
- [x] 90. `BaseRepository.php`
- [x] 91. `SchoolProfileRepository.php`
- [x] 92. `AcademicYearRepository.php`
- [x] 93. `DepartmentRepository.php`
- [x] 94. `SubjectRepository.php`
- [x] 95. `TeacherRepository.php`
- [x] 96. `StudentRepository.php`
- [x] 97. `StudyGroupRepository.php`
- [x] 98. `ScheduleRepository.php`
- [x] 99. `AttendanceRepository.php`
- [x] 100. `ScoreRepository.php`
- [x] 101. `RepositoryServiceProvider.php`

### L. Services (12 file)
- [x] 102. `BaseService.php`
- [x] 103. `SchoolProfileService.php`
- [x] 104. `AcademicYearService.php`
- [x] 105. `DepartmentService.php`
- [x] 106. `SubjectService.php`
- [x] 107. `TeacherService.php`
- [x] 108. `StudentService.php`
- [x] 109. `StudyGroupService.php`
- [x] 110. `ScheduleService.php`
- [x] 111. `AttendanceService.php`
- [x] 112. `ScoreCalculationService.php`
- [x] 113. `ReportGenerationService.php`

### M. Form Requests (15 file)
- [x] 114. `LoginRequest.php`
- [x] 115. `StoreSchoolProfileRequest.php`
- [x] 116. `UpdateSchoolProfileRequest.php`
- [x] 117. `StoreAcademicYearRequest.php`
- [x] 118. `StoreDepartmentRequest.php`
- [x] 119. `StoreSubjectRequest.php`
- [x] 120. `StoreTeacherRequest.php`
- [x] 121. `UpdateTeacherRequest.php`
- [x] 122. `StoreStudentRequest.php`
- [x] 123. `UpdateStudentRequest.php`
- [x] 124. `StoreScheduleRequest.php`
- [x] 125. `StoreAttendanceRequest.php`
- [x] 126. `StoreScoreRequest.php`
- [x] 127. `IndexRequest.php` (base filter/pagination request)

### N. Controllers (15 file)
- [x] 128. `DashboardController.php`
- [x] 129. `LoginController.php`
- [x] 130. `LandingPageController.php`
- [x] 131. `SchoolProfileController.php`
- [x] 132. `AcademicYearController.php`
- [x] 133. `DepartmentController.php`
- [x] 134. `SubjectController.php`
- [x] 135. `TeacherController.php`
- [x] 136. `StudentController.php`
- [x] 137. `StudyGroupController.php`
- [x] 138. `ScheduleController.php`
- [x] 139. `AttendanceController.php`
- [x] 140. `ScoreController.php`
- [x] 141. `ReportController.php`

### O. API Resources (3 file)
- [x] 142. `TeacherResource.php`
- [x] 143. `StudentResource.php`
- [x] 144. `ScoreResource.php`

### P. Routes
- [x] 145. `routes/web.php` (full route definitions)

### Q. Vue — Layouts (3 file)
- [x] 146. `DashboardLayout.vue`
- [x] 147. `WebsiteLayout.vue`
- [x] 148. `AuthLayout.vue`

### R. Vue — Reusable Components (8 file)
- [x] 149. `BasePage.vue`
- [x] 150. `BaseTable.vue`
- [x] 151. `BaseForm.vue`
- [x] 152. `BaseModal.vue`
- [x] 153. `BaseCard.vue`
- [x] 154. `EmptyState.vue`
- [x] 155. `ErrorState.vue`
- [x] 156. `LoadingState.vue`

### S. Vue — Composables (4 file)
- [x] 157. `useAuth.js`
- [x] 158. `useToast.js`
- [x] 159. `useConfirm.js`
- [x] 160. `usePagination.js`

### T. Vue — Pages (20+ file)
- [x] 161. `Dashboard/Index.vue`
- [x] 162. `Auth/Login.vue`
- [x] 163. `MasterData/SchoolProfile/Index.vue`
- [x] 164. `MasterData/SchoolProfile/Form.vue`
- [x] 165. `MasterData/AcademicYear/Index.vue`
- [x] 166. `MasterData/AcademicYear/Form.vue`
- [x] 167. `MasterData/Department/Index.vue`
- [x] 168. `MasterData/Department/Form.vue`
- [x] 169. `MasterData/Subject/Index.vue`
- [x] 170. `MasterData/Subject/Form.vue`
- [x] 171. `MasterData/Teacher/Index.vue`
- [x] 172. `MasterData/Teacher/Form.vue`
- [x] 173. `MasterData/Student/Index.vue`
- [x] 174. `MasterData/Student/Form.vue`
- [x] 175. `Academic/StudyGroup/Index.vue`
- [x] 176. `Academic/StudyGroup/Form.vue`
- [x] 177. `Academic/Schedule/Index.vue`
- [x] 178. `Academic/Schedule/Form.vue`
- [x] 179. `Academic/Attendance/Index.vue`
- [x] 180. `Academic/Score/Index.vue`
- [x] 181. `Academic/Score/Input.vue`

### U. Seeders (5 file)
- [x] 182. `DatabaseSeeder.php`
- [x] 183. `SchoolProfileSeeder.php`
- [x] 184. `PermissionSeeder.php`
- [x] 185. `AcademicYearSeeder.php`
- [x] 186. `UserSeeder.php`

### V. Factories (5 file)
- [x] 187. `SchoolProfileFactory.php`
- [x] 188. `TeacherFactory.php`
- [x] 189. `StudentFactory.php`
- [x] 190. `AcademicYearFactory.php`
- [x] 191. `UserFactory.php`

### W. Middleware (1 file)
- [x] 192. `EnsureSchoolProfileExists.php`

### X. Tests (15+ file)
- [x] 193. `Unit/Services/ScoreCalculationServiceTest.php`
- [x] 194. `Unit/Models/StudentTest.php`
- [x] 195. `Feature/Auth/AuthenticationTest.php`
- [x] 196. `Feature/MasterData/TeacherControllerTest.php`
- [x] 197. `Feature/MasterData/StudentControllerTest.php`
- [x] 198. `Feature/MasterData/SubjectControllerTest.php`
- [x] 199. `Feature/Academic/ScheduleControllerTest.php`
- [x] 200. `Feature/Academic/AttendanceControllerTest.php`

### Y. Final
- [x] 201. `php artisan migrate`
- [x] 202. `php artisan db:seed`
- [x] 203. `npm run build`
- [x] 204. `php artisan test`
- [x] 205. `php artisan serve` — verifikasi manual
