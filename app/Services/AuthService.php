<?php

namespace App\Services;

use Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        protected RateLimiterService $rateLimiter
    ) {
    }

    public function doLogin(LoginRequest $request): array
    {
        $ip = $request->ip();
        $maxAttemps = 5;
        $this->rateLimiter->check($ip, $maxAttemps);

        $user = User::query()->select('id', 'nama', 'email', 'password')
            ->where('email', $request->email)
            ->where('status', 'active')
            ->first();

        if (!$user || !Hash::check($request->password, $user['password'])) {
            $this->rateLimiter->hit($ip);

            Log::error('login failed: ', [
                'error' => 'The provided credentials are incorrect.',
                'email' => $request->email
            ]);

            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken(
            'be-inv-stock-api-token',
            expiresAt: now()->addHours(4)
        );

        $this->rateLimiter->hit($ip);

        return [
            'message' => 'Berhasil masuk!',
            'data' => [
                'nama' => $user['nama'],
                'email' => $user['email'],
                'token' => $token->plainTextToken,
                'expires_at' => $token->accessToken->expires_at,
                'expires_in' => 14400,
            ]
        ];
    }

    public function doLogout(Request $request): array
    {
        $request->user()->currentAccessToken()->delete();
        return [
            'message' => 'Berhasil logout!',
        ];
    }
}
