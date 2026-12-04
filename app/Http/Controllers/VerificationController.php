<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Activitylog\Models\Activity;

class VerificationController extends Controller
{
    private const CHARSET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    private const KEY_LENGTH = 6;

    public function index(): Response
    {
        $user = auth()->user();

        $recentLogs = Activity::where('causer_id', $user->id)
            ->where('causer_type', get_class($user))
            ->where('log_name', 'verification')
            ->latest()
            ->limit(20)
            ->get(['id', 'description', 'event', 'properties', 'created_at']);

        return Inertia::render('Verification/Index', [
            'verification_enabled' => (bool) $user->verification_enabled,
            'has_key' => !is_null($user->verification_key_plain),
            'logs' => $recentLogs,
        ]);
    }

    public function generate(Request $request): JsonResponse
    {
        $user = $request->user();

        $plain = $this->generateKey();
        $user->verification_key = Hash::make($plain);
        $user->verification_key_plain = $plain;
        $user->save();

        activity()
            ->useLog('verification')
            ->causedBy($user)
            ->withProperties(['action' => 'generate'])
            ->event('generate')
            ->log('Key verifikasi berhasil digenerate');

        return response()->json([
            'key' => $plain,
            'message' => 'Key berhasil digenerate.',
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $user = $request->user();
        $newState = !$user->verification_enabled;
        $user->verification_enabled = $newState;
        $user->save();

        activity()
            ->useLog('verification')
            ->causedBy($user)
            ->withProperties(['action' => 'toggle', 'new_state' => $newState])
            ->event($newState ? 'enable' : 'disable')
            ->log('Verifikasi ' . ($newState ? 'diaktifkan' : 'dinonaktifkan'));

        return response()->json([
            'enabled' => $newState,
            'message' => $newState ? 'Verifikasi diaktifkan.' : 'Verifikasi dinonaktifkan.',
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'approver_user_id' => 'required|exists:users,id',
            'key' => 'required|string|size:6',
        ]);

        $approver = User::findOrFail($data['approver_user_id']);

        if (!$approver->verification_enabled || !$approver->verification_key) {
            return response()->json([
                'valid' => false,
                'message' => 'Verifikasi tidak aktif untuk approver ini.',
            ], 422);
        }

        $valid = Hash::check(strtoupper($data['key']), $approver->verification_key);

        $requester = $request->user();

        activity()
            ->useLog('verification')
            ->causedBy($requester)
            ->performedOn($approver)
            ->withProperties(['action' => 'verify', 'valid' => $valid])
            ->event($valid ? 'approved' : 'rejected')
            ->log($valid
                ? "Verifikasi berhasil oleh {$approver->name}"
                : "Verifikasi gagal — key tidak cocok untuk {$approver->name}"
            );

        if (!$valid) {
            return response()->json([
                'valid' => false,
                'message' => 'Key verifikasi tidak valid.',
            ], 422);
        }

        $newPlain = $this->generateKey();
        $approver->verification_key = Hash::make($newPlain);
        $approver->verification_key_plain = $newPlain;
        $approver->save();

        activity()
            ->useLog('verification')
            ->causedBy($requester)
            ->performedOn($approver)
            ->withProperties(['action' => 'auto_regenerate'])
            ->event('regenerate')
            ->log("Key verifikasi {$approver->name} otomatis digenerate ulang setelah digunakan");

        return response()->json([
            'valid' => true,
            'message' => 'Verifikasi berhasil.',
        ]);
    }

    public function approvers(): JsonResponse
    {
        $approvers = User::where('verification_enabled', true)
            ->select('id', 'name', 'email')
            ->get();

        return response()->json(['approvers' => $approvers]);
    }

    public function unlockMenu(Request $request): JsonResponse
    {
        $data = $request->validate([
            'approver_user_id' => 'required|exists:users,id',
            'key' => 'required|string|min:4|max:10',
        ]);

        $approver = User::findOrFail($data['approver_user_id']);
        $key = strtoupper($data['key']);

        if (!$approver->verification_enabled || !$approver->verification_key) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi tidak aktif untuk approver ini.',
            ], 422);
        }

        $valid = Hash::check($key, $approver->verification_key);

        if (!$valid) {
            return response()->json([
                'success' => false,
                'message' => 'Key tidak valid.',
            ], 422);
        }

        $user = $request->user();

        activity()
            ->useLog('verification')
            ->causedBy($user)
            ->performedOn($approver)
            ->withProperties(['action' => 'unlock_menu'])
            ->event('unlock')
            ->log("Berhasil unlock akses menu menggunakan key {$approver->name}");

        return response()->json([
            'success' => true,
            'message' => 'Akses dibuka.',
        ]);
    }

    private function generateKey(): string
    {
        $max = strlen(self::CHARSET) - 1;
        $key = '';
        for ($i = 0; $i < self::KEY_LENGTH; $i++) {
            $key .= self::CHARSET[random_int(0, $max)];
        }
        return $key;
    }
}
