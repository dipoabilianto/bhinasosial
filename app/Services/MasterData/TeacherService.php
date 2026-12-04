<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Models\Academic\TeacherSubject;
use App\Models\MasterData\AcademicYear;
use App\Models\User;
use App\Repositories\MasterData\TeacherRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TeacherService extends BaseService
{
    protected function repository(): string
    {
        return TeacherRepository::class;
    }

    public function create(array $data): \Illuminate\Database\Eloquent\Model
    {
        return $this->transaction(function () use ($data) {
            $password = $data['password'] ?? str()->random(8);
            $data['email'] = !empty($data['email']) ? $data['email'] : $this->generateEmailFromName($data['nama_lengkap']);
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => Hash::make($password),
            ]);
            $user->assignRole('guru');

            $data['user_id'] = $user->id;
            unset($data['password']);

            $jabatanIds = $data['jabatan_ids'] ?? [];
            unset($data['jabatan_ids']);

            $hasSubjectIds = array_key_exists('subject_ids', $data);
            $subjectIds = $data['subject_ids'] ?? [];
            unset($data['subject_ids']);

            $teacher = parent::create($data);

            if ($jabatanIds) {
                $teacher->jabatans()->sync($jabatanIds);
            }

            if ($hasSubjectIds && $subjectIds) {
                $academicYearId = AcademicYear::where('is_active', true)->value('id');
                $pivotData = [];
                foreach ($subjectIds as $subjectId) {
                    $pivotData[] = [
                        'academic_year_id' => $academicYearId,
                        'teacher_id' => $teacher->id,
                        'subject_id' => $subjectId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                TeacherSubject::insert($pivotData);
            }

            activity()
                ->performedOn($teacher)
                ->causedBy(auth()->user())
                ->log('menambahkan guru baru: ' . $teacher->nama_lengkap);

            return $teacher;
        });
    }

    private function generateEmailFromName(string $name): string
    {
        $clean = preg_replace('/\b[A-Z]\.(?:\w+\.?)*\b|\b(Drs?|Dr|H|Hj|Ir|Prof|Ph\.?D)\.?\b/i', '', $name);

        $slug = str($clean)
            ->lower()
            ->replaceMatches('/[^a-z0-9\s]/', '')
            ->squish()
            ->replace(' ', '.')
            ->trim('.')
            ->substr(0, 50);

        if ($slug->isEmpty()) {
            return 'user' . rand(100, 999) . '@bhinasosial.sch.id';
        }

        return $slug . '@bhinasosial.sch.id';
    }

    public function update(int $id, array $data): \Illuminate\Database\Eloquent\Model
    {
        return $this->transaction(function () use ($id, $data) {
            unset($data['password']);

            $jabatanIds = $data['jabatan_ids'] ?? [];
            unset($data['jabatan_ids']);

            $hasSubjectIds = array_key_exists('subject_ids', $data);
            $subjectIds = $data['subject_ids'] ?? [];
            unset($data['subject_ids']);

            $teacher = parent::update($id, $data);

            if ($teacher->user) {
                $userData = ['name' => $teacher->nama_lengkap];
                if (!empty($data['email'])) {
                    $userData['email'] = $data['email'];
                }
                $teacher->user()->update($userData);
            }

            if ($jabatanIds) {
                $teacher->jabatans()->sync($jabatanIds);
            }

            if ($hasSubjectIds) {
                $academicYearId = AcademicYear::where('is_active', true)->value('id');
                TeacherSubject::where('teacher_id', $teacher->id)
                    ->where('academic_year_id', $academicYearId)
                    ->delete();
                $pivotData = [];
                foreach ($subjectIds as $subjectId) {
                    $pivotData[] = [
                        'academic_year_id' => $academicYearId,
                        'teacher_id' => $teacher->id,
                        'subject_id' => $subjectId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                TeacherSubject::insert($pivotData);
            }

            activity()
                ->performedOn($teacher)
                ->causedBy(auth()->user())
                ->log('memperbarui data guru: ' . $teacher->nama_lengkap);

            return $teacher;
        });
    }
}
