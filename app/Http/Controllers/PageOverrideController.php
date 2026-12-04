<?php

namespace App\Http\Controllers;

use App\Models\PageOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageOverrideController extends Controller
{
    public function toggle(string $pageKey)
    {
        $user = Auth::user();

        if (!$user->verification_enabled && !$user->can('keylock.bypass')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $allowedKeys = ['rombel', 'penempatan_siswa', 'jadwal', 'students'];

        if (!in_array($pageKey, $allowedKeys)) {
            return response()->json(['message' => 'Invalid page key'], 400);
        }

        $override = PageOverride::firstOrCreate(
            ['page_key' => $pageKey],
            ['is_unlocked' => false]
        );

        $override->is_unlocked = !$override->is_unlocked;
        $override->unlocked_by = $override->is_unlocked ? $user->id : null;
        $override->unlocked_at = $override->is_unlocked ? now() : null;
        $override->save();

        return response()->json([
            'page_key' => $override->page_key,
            'is_unlocked' => $override->is_unlocked,
            'message' => $override->is_unlocked
                ? 'Halaman dibuka untuk semua user'
                : 'Halaman dikunci kembali',
        ]);
    }
}
