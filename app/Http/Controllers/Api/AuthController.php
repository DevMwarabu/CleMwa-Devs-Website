<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PersonalDocument;
use App\Models\User;
use App\Support\ActivityNotifier;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** How long a sign-in to the admin lasts. Agent tokens (servers) do not expire. */
    private const TOKEN_DAYS = 90;

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Unknown emails cost the same time as known ones, so the answer does not tell which exist.
        $matches = Hash::check((string) $request->password, $user?->password ?? $this->unusedHash());

        if (! $user || ! $matches) {
            AuditLogger::log('auth.login', 'User', $user?->id, [], ['email' => $request->email], 'failure');

            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        AuditLogger::log('auth.login', 'User', $user->id, [], [], 'success');
        ActivityNotifier::notify("🔐 {$user->email} logged in (IP: {$request->ip()})");

        return response()->json([
            'token' => $user->createToken('mobile-admin', ['*'], now()->addDays(self::TOKEN_DAYS))->plainTextToken,
            'user' => $this->userPayload($user),
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($this->userPayload($request->user()));
    }

    public function logout(Request $request)
    {
        AuditLogger::log('auth.logout', 'User', $request->user()->id);
        ActivityNotifier::notify("🚪 {$request->user()->email} logged out");

        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    private function unusedHash(): string
    {
        return Cache::rememberForever('auth.unused_hash', fn () => Hash::make(Str::random(40)));
    }

    private function userPayload(User $user): array
    {
        $user->load('roles');

        return array_merge($user->toArray(), [
            'role' => $user->roles->first()?->name ?? 'admin',
            'permissions' => $user->getAllPermissions()->pluck('name'),
            'has_documents' => PersonalDocument::where('user_id', $user->id)->exists(),
        ]);
    }
}
