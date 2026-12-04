<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Activity::with('causer:id,name,email');

        if (!$user->can('system.logs')) {
            $query->where('causer_id', $user->id)
                ->where('causer_type', get_class($user));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('description', 'like', "%{$search}%");
        }

        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        $activities = $query->latest()->paginate(50);

        $activities->getCollection()->transform(function ($activity) {
            $subjectDisplay = '-';
            if ($activity->subject_type && $activity->subject_id) {
                try {
                    $model = app($activity->subject_type);
                    $instance = $model->find($activity->subject_id);
                    if ($instance) {
                        $subjectDisplay = match (class_basename($activity->subject_type)) {
                            'User' => $instance->name,
                            'Teacher' => $instance->nama_lengkap,
                            'Student' => $instance->nama_lengkap,
                            default => "#{$instance->id}",
                        };
                    }
                } catch (\Throwable) {
                    $subjectDisplay = "(deleted)";
                }
            }

            return [
                'id' => $activity->id,
                'log_name' => $activity->log_name,
                'description' => $activity->description,
                'event' => $activity->event,
                'causer_name' => $activity->causer?->name ?? 'System',
                'subject_display' => $subjectDisplay,
                'properties' => $activity->properties,
                'created_at' => $activity->created_at->format('d M Y H:i'),
            ];
        });

        return Inertia::render('Admin/ActivityLogs', [
            'activities' => $activities,
            'filters' => $request->only(['search', 'log_name', 'event']),
        ]);
    }
}
