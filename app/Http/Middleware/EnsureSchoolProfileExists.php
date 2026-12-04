<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\MasterData\SchoolProfile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolProfileExists
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! SchoolProfile::exists()) {
            return redirect()->route('school-profile.create')
                ->with('warning', 'Silakan lengkapi profil sekolah terlebih dahulu.');
        }

        return $next($request);
    }
}
