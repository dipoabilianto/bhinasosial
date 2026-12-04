<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Resources\UserResource;
use App\Models\MasterData\AcademicYear;
use App\Models\MasterData\SchoolProfile;
use App\Models\MasterData\Teacher;
use App\Models\PageOverride;
use App\Models\System\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'appName' => config('app.name'),
            'auth' => [
                'user' => $request->user()
                    ? [
                        'id' => $request->user()->id,
                        'name' => $request->user()->name,
                        'email' => $request->user()->email,
                        'verification_enabled' => (bool) $request->user()->verification_enabled,
                    ]
                    : null,
                'permissions' => $request->user()
                    ? $request->user()->getAllPermissions()->pluck('name')
                    : [],
                'roles' => $request->user()
                    ? $request->user()->getRoleNames()
                    : [],
                'approvers' => fn () => $request->user()
                    ? User::where('verification_enabled', true)
                        ->select('id', 'name', 'email')
                        ->get()
                    : [],
            ],
            'csrf_token' => csrf_token(),
            'primeui_license_key' => Setting::where('key', 'license_key')->where('group', 'primeui')->value('value') ?? config('primeui.license_key'),
            'appearance' => [
                'primary_palette' => Setting::where('key', 'appearance_primary_palette')->value('value') ?? 'blue',
                'custom_colors' => fn() => json_decode(Setting::where('key', 'appearance_custom_colors')->value('value') ?? 'null', true),
            ],
            'school' => fn () => SchoolProfile::select(
                'id', 'nama_sekolah', 'npsn', 'nss', 'akreditasi', 'alamat',
                'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
                'email', 'website', 'telepon', 'kepala_sekolah', 'yayasan',
                'visi', 'misi', 'sejarah', 'google_maps', 'sosial_media',
                'logo', 'favicon', 'status',
            )->first(),
            'faviconUrl' => function () {
                $favicon = SchoolProfile::value('favicon');
                if (!$favicon) return '/favicon.ico';
                if (str_starts_with($favicon, 'http')) return $favicon;
                return Storage::url($favicon);
            },
            'websiteColors' => [
                'primary' => fn () => Setting::where('key', 'website_primary_color')->value('value') ?? '#2563eb',
                'secondary' => fn () => Setting::where('key', 'website_secondary_color')->value('value') ?? '#7c3aed',
                'accent' => fn () => Setting::where('key', 'website_accent_color')->value('value') ?? '#06b6d4',
                'background' => fn () => Setting::where('key', 'website_background')->value('value') ?? '#ffffff',
                'dark_mode' => fn () => Setting::where('key', 'website_dark_mode')->value('value') ?? '0',
            ],
            'loginBackground' => [
                'type' => fn () => Setting::where('key', 'login_background_type')->value('value') ?? 'solid',
                'color' => fn () => Setting::where('key', 'login_background_color')->value('value') ?? '#1e293b',
                'image' => fn () => Setting::where('key', 'login_background_image')->value('value'),
            ],
            'seo' => [
                'meta_title' => fn () => Setting::where('key', 'seo_meta_title')->value('value'),
                'meta_description' => fn () => Setting::where('key', 'seo_meta_description')->value('value'),
                'og_image' => fn () => Setting::where('key', 'seo_og_image')->value('value'),
            ],

            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
            'unread_notifications_count' => fn () => $request->user()
                ? $request->user()->unreadNotifications()->count()
                : 0,
            'recent_notifications' => fn () => $request->user()
                ? $request->user()->notifications()->latest()->limit(5)->get()
                : [],
            'academic_years' => fn () => AcademicYear::select('id', 'nama')
                ->orderByDesc('id')->get(),
            'page_overrides' => fn () => PageOverride::where('is_unlocked', true)
                ->pluck('page_key'),
        ];
    }
}
