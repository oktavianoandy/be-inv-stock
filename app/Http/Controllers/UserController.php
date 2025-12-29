<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UserPasswordRequest;
use App\Http\Requests\User\UserRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{

    public function __construct(
        protected UserService $userService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('attemp to get users data', ['query_params' => $request->query()]);

        $result = $this->userService->getUsers($request);
        Log::info('get users data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function select(Request $request): JsonResponse
    {
        Log::info('attemp to get select users data', ['query_params' => $request->query()]);

        $result = $this->userService->getSelectUsers($request);
        Log::info('get select users data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function profile(Request $request): JsonResponse
    {
        Log::info('attemp to get user profile');

        $result = $this->userService->getProfile($request);
        Log::info('get user profile success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): JsonResponse
    {
        Log::info('attemp to store a user', ['input' => $request->validated()]);

        $result = $this->userService->doStore($request->validated());
        Log::info('store a user success');
        return response()->json([
            'message' => "Data {$request->kode_produk} saved successfully!",
            'data' => $result
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        Log::info('attemp to get one user data', ['id' => $id]);

        $result = $this->userService->getOneById($id);
        Log::info('get one user data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id): JsonResponse
    {
        Log::info('attemp to update a user', ['input' => $request->validated(), 'id' => $id]);

        $result = $this->userService->doUpdate($request->validated(), $id);
        Log::info('update a user success');
        return response()->json([
            'message' => "Data {$result['nama']} updated successfully!",
            'data' => $result
        ], 200);
    }

    public function updatePassword(UserPasswordRequest $request, string $id): JsonResponse
    {
        Log::info('attemp to update a user password', ['input' => $request->validated(), 'id' => $id]);

        $result = $this->userService->doUpdatePassword($request->validated(), $id);
        Log::info('update a user password success');
        return response()->json([
            'message' => "Data Password for {$result['nama']} updated successfully!",
        ], 200);
    }

    public function resetPassword(string $id): JsonResponse
    {
        Log::info('attemp to reset user password data', ['id' => $id]);

        $result = $this->userService->doResetPassword($id);
        Log::info('reset user password data success');
        return response()->json([
            'message' => "Password for {$result['nama']} reseted successfully!",
            'data' => $result
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        Log::info('attemp to delete one user data', ['id' => $id]);

        $result = $this->userService->deleteUser($request, $id);
        Log::info('delete one user data success');
        return response()->json([
            'message' => "Data {$result} deleted successfully!",
        ], 200);
    }
}
