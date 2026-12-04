<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\System\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function __construct(
        private SettingsService $settings
    ) {}

    public function index()
    {
        return Inertia::render('Admin/Settings', [
            'seo' => [
                'meta_title' => $this->settings->get('seo_meta_title', ''),
                'meta_description' => $this->settings->get('seo_meta_description', ''),
                'og_image' => $this->settings->get('seo_og_image', ''),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'primeui_license_key' => 'nullable|string|max:255',
            'seo_meta_title' => 'nullable|string|max:200',
            'seo_meta_description' => 'nullable|string|max:500',
            'seo_og_image' => 'nullable|string|max:500',
        ]);

        $this->settings->set('license_key', $validated['primeui_license_key'], 'primeui');
        $this->settings->set('seo_meta_title', $validated['seo_meta_title'] ?? '', 'seo');
        $this->settings->set('seo_meta_description', $validated['seo_meta_description'] ?? '', 'seo');
        $this->settings->set('seo_og_image', $validated['seo_og_image'] ?? '', 'seo');

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function appearance()
    {
        $customColors = $this->settings->get('appearance_custom_colors');
        $customColors = $customColors ? json_decode($customColors, true) : null;

        $loginBgImage = $this->settings->get('login_background_image');
        $loginBgImageUrl = $loginBgImage ? Storage::disk('public')->url($loginBgImage) : null;

        return Inertia::render('Admin/Appearance', [
            'appearance_primary_palette' => $this->settings->get('appearance_primary_palette', 'blue'),
            'custom_colors' => $customColors,
            'loginBackground' => [
                'type' => $this->settings->get('login_background_type', 'solid'),
                'color' => $this->settings->get('login_background_color', '#1e293b'),
                'image' => $loginBgImageUrl,
            ],
        ]);
    }

    public function updateAppearance(Request $request)
    {
        $validated = $request->validate([
            'palette' => 'nullable|string|max:50',
            'custom_colors' => 'nullable|string',
            'login_background_type' => 'nullable|in:solid,image',
            'login_background_color' => 'nullable|string|max:20',
            'login_background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->has('palette')) {
            if ($validated['palette'] === '__custom__' && !empty($validated['custom_colors'])) {
                $this->settings->set('appearance_custom_colors', $validated['custom_colors'], 'appearance');
            } else {
                $this->settings->set('appearance_custom_colors', null, 'appearance');
            }
            $this->settings->set('appearance_primary_palette', $validated['palette'], 'appearance');
        }

        if ($request->has('login_background_type')) {
            $this->settings->set('login_background_type', $validated['login_background_type'], 'login');
        }

        if ($request->has('login_background_color')) {
            $this->settings->set('login_background_color', $validated['login_background_color'], 'login');
        }

        if ($request->hasFile('login_background_image')) {
            $old = $this->settings->get('login_background_image');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
            $path = $request->file('login_background_image')->store('login-backgrounds', 'public');
            $this->settings->set('login_background_image', $path, 'login');
        }

        return redirect()->back()->with('success', 'Tampilan berhasil disimpan.');
    }

}
