<?php

namespace App\Services;

use App\Enum\Status;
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
        $maxAttemps = 10;
        $this->rateLimiter->check($ip, $maxAttemps);

        $email = $request->validated('email');
        $password = $request->validated('password');

        $user = User::query()->select('id', 'nama', 'email', 'password', 'role')
            ->where('email', $email)
            ->where('status', Status::ACTIVE->value)
            ->first();

        if (!$user || !Hash::check($password, $user['password'])) {
            $this->rateLimiter->hit($ip);

            Log::error('login failed: ', [
                'error' => 'The provided credentials are incorrect.',
                'email' => $email
            ]);

            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken(
            'be-inv-stock-api-token',
            abilities:[$user->role],
            expiresAt: now()->addHours(4)
        );

        $this->rateLimiter->hit($ip);

        return [
            'data' => [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'token' => $token->plainTextToken,
                'expires_at' => $token->accessToken->expires_at,
                'expires_in' => 14400,
            ]
        ];
    }

    public function doLogout(Request $request): void
    {
        $request->user()->currentAccessToken()->delete();
    }
}
