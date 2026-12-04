<?php

declare(strict_types=1);

namespace App\Services\MasterData;

use App\Models\User;
use App\Repositories\MasterData\StudentRepository;
use App\Services\BaseService;
use Illuminate\Support\Facades\Hash;

class StudentService extends BaseService
{
    protected function repository(): string
    {
        return StudentRepository::class;
    }

    public function create(array $data): \Illuminate\Database\Eloquent\Model
    {
        return $this->transaction(function () use ($data) {
            $password = $data['password'] ?? $data['nis'];
            $data['email'] = !empty($data['email']) ? $data['email'] : $this->generateEmailFromName($data['nama_lengkap']);
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => Hash::make($password),
            ]);
            $user->assignRole('siswa');

            $data['user_id'] = $user->id;
            unset($data['password']);

            return parent::create($data);
        });
    }

    public function update(int $id, array $data): \Illuminate\Database\Eloquent\Model
    {
        return $this->transaction(function () use ($id, $data) {
            unset($data['password']);

            $student = parent::update($id, $data);

            if ($student->user) {
                $userData = ['name' => $student->nama_lengkap];
                if (!empty($data['email'])) {
                    $userData['email'] = $data['email'];
                }
                $student->user()->update($userData);
            }

            activity()
                ->performedOn($student)
                ->causedBy(auth()->user())
                ->log('memperbarui data siswa: ' . $student->nama_lengkap);

            return $student;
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
}
