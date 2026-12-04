<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            [
                'nik' => '3273010101900001',
                'nuptk' => '1234567890123456',
                'nama_lengkap' => 'Dr. Siti Rahmawati, S.Pd., M.Pd.',
                'gelar_depan' => 'Dr.',
                'gelar_belakang' => 'S.Pd., M.Pd.',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1985-01-15',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'telepon' => '081234567890',
                'email' => 'siti.rahmawati@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900002',
                'nuptk' => '1234567890123457',
                'nama_lengkap' => 'Ahmad Hidayat, S.Kom., M.Kom.',
                'gelar_belakang' => 'S.Kom., M.Kom.',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1988-06-20',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'telepon' => '081234567891',
                'email' => 'ahmad.hidayat@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900003',
                'nuptk' => '1234567890123458',
                'nama_lengkap' => 'Rina Marlina, S.Pd.',
                'gelar_belakang' => 'S.Pd.',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1992-03-10',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'telepon' => '081234567892',
                'email' => 'rina.marlina@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900004',
                'nuptk' => '1234567890123459',
                'nama_lengkap' => 'Budi Santoso, S.E., M.Ak.',
                'gelar_belakang' => 'S.E., M.Ak.',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1987-11-05',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'telepon' => '081234567893',
                'email' => 'budi.santoso@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900005',
                'nuptk' => '1234567890123460',
                'nama_lengkap' => 'Dewi Sartika, S.Pd., M.Pd.',
                'gelar_belakang' => 'S.Pd., M.Pd.',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1990-08-25',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'telepon' => '081234567894',
                'email' => 'dewi.sartika@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900006',
                'nuptk' => '1234567890123461',
                'nama_lengkap' => 'Drs. Hendra Gunawan',
                'gelar_depan' => 'Drs.',
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '1982-02-14',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'telepon' => '081234567895',
                'email' => 'hendra.gunawan@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900007',
                'nuptk' => '1234567890123462',
                'nama_lengkap' => 'Fitriani Nurul Huda, S.Kom.',
                'gelar_belakang' => 'S.Kom.',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1994-07-30',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'telepon' => '081234567896',
                'email' => 'fitriani.nurul@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900008',
                'nuptk' => '1234567890123463',
                'nama_lengkap' => 'Agus Prasetyo, S.Pd.',
                'gelar_belakang' => 'S.Pd.',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1991-12-01',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'telepon' => '081234567897',
                'email' => 'agus.prasetyo@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900009',
                'nuptk' => '1234567890123464',
                'nama_lengkap' => 'Lilis Suryaningsih, S.E.',
                'gelar_belakang' => 'S.E.',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1993-05-18',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'telepon' => '081234567898',
                'email' => 'lilis.suryaningsih@smkbhinasosial.sch.id',
            ],
            [
                'nik' => '3273010101900010',
                'nuptk' => '1234567890123465',
                'nama_lengkap' => 'Rudi Hermawan, S.Pd., M.Pd.',
                'gelar_belakang' => 'S.Pd., M.Pd.',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '1986-09-22',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'telepon' => '081234567899',
                'email' => 'rudi.hermawan@smkbhinasosial.sch.id',
            ],
        ];

        foreach ($teachers as $data) {
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('guru');

            Teacher::create([
                'user_id' => $user->id,
                'nik' => $data['nik'],
                'nuptk' => $data['nuptk'],
                'nama_lengkap' => $data['nama_lengkap'],
                'gelar_depan' => $data['gelar_depan'] ?? null,
                'gelar_belakang' => $data['gelar_belakang'] ?? null,
                'tempat_lahir' => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'agama' => $data['agama'],
                'telepon' => $data['telepon'],
                'email' => $data['email'],
                'status' => true,
            ]);
        }
    }
}
