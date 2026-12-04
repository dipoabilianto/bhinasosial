<?php

declare(strict_types=1);

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreSchoolProfileRequest;
use App\Models\MasterData\SchoolProfile;
use App\Services\MasterData\SchoolProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SchoolProfileController extends Controller
{
    public function __construct(
        private SchoolProfileService $service
    ) {}

    public function index()
    {
        $profile = $this->service->getFirst();
        return Inertia::render('MasterData/SchoolProfile/Index', [
            'profile' => $profile,
        ]);
    }

    public function create()
    {
        $profile = $this->service->getFirst() ?? new SchoolProfile;
        return Inertia::render('MasterData/SchoolProfile/Form', [
            'profile' => $profile,
        ]);
    }

    public function store(StoreSchoolProfileRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }

        if ($request->hasFile('favicon')) {
            $data['favicon'] = $request->file('favicon')->store('favicon', 'public');
        }

        $this->service->updateOrCreate($data);
        return redirect()->route('school-profile.index')
            ->with('success', 'Profil sekolah berhasil disimpan.');
    }
}
