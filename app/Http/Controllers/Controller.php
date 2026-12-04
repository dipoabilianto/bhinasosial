<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\MasterData\StudyGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

abstract class Controller
{
    protected function getFilteredStudyGroupIds(Request $request): ?Collection
    {
        $user = $request->user();

        if (!$user || $user->hasRole('super_admin') || $user->can('keylock.bypass')) {
            return null;
        }

        if (!$user->isTeacher()) {
            return collect([]);
        }

        $teacher = $user->teacher;

        if (!$teacher) {
            return collect([]);
        }

        $studyGroupIds = StudyGroup::whereHas('schedules', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->pluck('id');

        $waliIds = StudyGroup::where('teacher_id', $teacher->id)->pluck('id');

        return $studyGroupIds->merge($waliIds)->unique()->values();
    }
}
