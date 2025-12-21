<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Auth\LoginRequest;

class AuthController extends Controller
{

    public function __construct(
        protected AuthService $authService
    ) {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        Log::info('attemp login: ', ['email' => $request->email]);

        $result = $this->authService->doLogin($request->validated());
        Log::info('login success: ', ['email' => $request->email]);
        return response()->json([
            'message' => 'Berhasil logout!',
            'data' => $result
        ], 200);
    }

    public function logout(Request $request)
    {
        Log::info('attemp logout: ', ['email' => $request->user()->email]);

        $this->authService->doLogout($request);
        Log::info('logout success', );
        return response()->json([
            'message' => 'Berhasil logout!'
        ], 200);
    }
}
