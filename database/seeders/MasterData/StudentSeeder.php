<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    private array $firstNames = [
        'Ahmad', 'Budi', 'Citra', 'Dian', 'Eko', 'Fitri', 'Gilang', 'Hana',
        'Irfan', 'Joko', 'Kartika', 'Lutfi', 'Mega', 'Nanda', 'Okta', 'Putri',
        'Rizky', 'Sari', 'Teguh', 'Utami', 'Vina', 'Wahyu', 'Yuni', 'Zaki',
        'Adi', 'Bayu', 'Cahya', 'Dimas', 'Elsa', 'Fajar', 'Gita', 'Hendra',
        'Indah', 'Jati', 'Kurnia', 'Laras', 'Mira', 'Novi', 'Oscar', 'Pram',
    ];

    private array $lastNames = [
        'Prasetyo', 'Wijaya', 'Kusuma', 'Nugraha', 'Santoso', 'Rahayu',
        'Hidayat', 'Saputra', 'Permadi', 'Lestari', 'Wulandari', 'Hartono',
        'Gunawan', 'Susanti', 'Suryadi', 'Fitriani', 'Maulana', 'Utomo',
    ];

    public function run(): void
    {
        $nisBase = now()->format('Y') . '0001';
        $nisCounter = 1;

        for ($i = 0; $i < 40; $i++) {
            $firstName = $this->firstNames[array_rand($this->firstNames)];
            $lastName = $this->lastNames[array_rand($this->lastNames)];
            $fullName = $firstName . ' ' . $lastName;
            $gender = in_array($firstName, ['Citra', 'Dian', 'Fitri', 'Hana', 'Kartika', 'Mega', 'Putri', 'Sari', 'Utami', 'Vina', 'Yuni', 'Elsa', 'Gita', 'Indah', 'Laras', 'Mira', 'Novi']) ? 'P' : 'L';
            $nis = (string) $nisBase + $nisCounter;

            $user = User::create([
                'name' => $fullName,
                'email' => 'siswa.' . strtolower(str_replace(' ', '', $fullName)) . $nisCounter . '@smkbhinasosial.sch.id',
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('siswa');

            Student::create([
                'user_id' => $user->id,
                'nis' => str_pad((string) $nisCounter, 10, '0', STR_PAD_LEFT),
                'nisn' => str_pad((string) (1000000000 + $nisCounter), 10, '0', STR_PAD_LEFT),
                'nik' => str_pad((string) (3200000000000000 + $nisCounter), 16, '0', STR_PAD_LEFT),
                'nama_lengkap' => $fullName,
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => now()->subYears(16)->subDays(rand(1, 365)),
                'jenis_kelamin' => $gender,
                'agama' => 'Islam',
                'alamat' => 'Jl. Contoh No. ' . $nisCounter . ', Jakarta',
                'status' => 'aktif',
                'tanggal_masuk' => now()->subMonths(rand(3, 24)),
            ]);

            $nisCounter++;
        }
    }
}
