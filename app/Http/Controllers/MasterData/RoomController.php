<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\MasterData\Room;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class RoomController extends Controller
{
    public function index(IndexRequest $request)
    {
        $rooms = Room::query()
            ->search($request->search, ['kode', 'nama', 'tipe'])
            ->paginate($request->per_page ?? 10);

        return Inertia::render('MasterData/Room/Index', [
            'rooms' => $rooms,
        ]);
    }

    public function create()
    {
        return Inertia::render('MasterData/Room/Form', [
            'room' => new Room,
        ]);
    }

    public function store(IndexRequest $request): RedirectResponse
    {
        Room::create($request->validate([
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('rooms', 'kode')->whereNull('deleted_at'),
            ],
            'nama' => 'required|string|max:100',
            'tipe' => 'required|in:kelas,lab,perpus,aula,ruang_guru,kantor,masjid,lainnya',
            'kapasitas' => 'nullable|integer|min:0',
        ]));
        return redirect()->back()->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return Inertia::render('MasterData/Room/Form', [
            'room' => $room,
        ]);
    }

    public function update(IndexRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validate([
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('rooms', 'kode')->whereNull('deleted_at')->ignore($room->id),
            ],
            'nama' => 'required|string|max:100',
            'tipe' => 'required|in:kelas,lab,perpus,aula,ruang_guru,kantor,masjid,lainnya',
            'kapasitas' => 'nullable|integer|min:0',
        ]));
        return redirect()->back()->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();
        return redirect()->back()->with('success', 'Ruangan berhasil dihapus.');
    }
}
