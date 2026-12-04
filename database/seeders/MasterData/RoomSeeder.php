<?php

declare(strict_types=1);

namespace Database\Seeders\MasterData;

use App\Models\MasterData\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['kode' => 'R-001', 'nama' => 'Ruang Kelas 1', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-002', 'nama' => 'Ruang Kelas 2', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-003', 'nama' => 'Ruang Kelas 3', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-004', 'nama' => 'Ruang Kelas 4', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-005', 'nama' => 'Ruang Kelas 5', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-006', 'nama' => 'Ruang Kelas 6', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-007', 'nama' => 'Ruang Kelas 7', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'R-008', 'nama' => 'Ruang Kelas 8', 'tipe' => 'kelas', 'kapasitas' => 36],
            ['kode' => 'LAB-KOM-1', 'nama' => 'Laboratorium Komputer 1', 'tipe' => 'lab', 'kapasitas' => 40],
            ['kode' => 'LAB-KOM-2', 'nama' => 'Laboratorium Komputer 2', 'tipe' => 'lab', 'kapasitas' => 40],
            ['kode' => 'PERPUS', 'nama' => 'Perpustakaan', 'tipe' => 'umum', 'kapasitas' => 30],
            ['kode' => 'AULA', 'nama' => 'Aula Serbaguna', 'tipe' => 'umum', 'kapasitas' => 200],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
