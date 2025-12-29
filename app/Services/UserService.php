<?php

namespace App\Services;

use App\Enum\Status;
use App\Models\User;
use Hash;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Str;

class UserService
{
    public function getUsers(Request $request): LengthAwarePaginator
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $limit = $request->query('limit') ?? 10;
        $orderBy = $request->query('order_by');

        $query = User::select([
            'id',
            'nama',
            'email',
            'status',
            'role',
            'created_at'
        ])
            ->searchByNameAndEmail($search)
            ->filterByStatus($status)
            ->orderByParam($orderBy);

        return $query->paginate($limit);
    }

    public function getSelectUsers(Request $request)
    {
        $search = $request->query('search');
        $limit = $request->query('limit');

        $query = User::select([
            'id',
            'nama',
            'email',
        ])
            ->searchByNameAndEmail($search)
            ->filterByStatus(Status::ACTIVE->value);

        return $query->simplePaginate($limit);
    }

    public function getProfile(Request $request): array
    {
        $user = $request->user();
        return [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
            'status' => $user['status'],
        ];
    }

    public function doStore($request): array
    {
        $user = User::create($request);

        return [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
            'status' => $user['status'],
        ];
    }

    public function doUpdate($request, string $id): array
    {
        try {
            $user = User::select(['id', 'nama'])->findOrFail($id);
            $user->update($request);

            return [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role'],
                'status' => $user['status'],
            ];
        } catch (ModelNotFoundException $e) {
            Log::warning('User not found', ['id' => $id]);
            abort(404, 'User not found');
        }
    }

    public function doUpdatePassword($request, string $id): array
    {
        try {
            $user = User::select(['id', 'nama'])->findOrFail($id);
            $user->update($request);

            return [
                'id' => $user['id'],
                'nama' => $user['nama'],
            ];
        } catch (ModelNotFoundException $e) {
            Log::warning('User not found', ['id' => $id]);
            abort(404, 'User not found');
        }
    }

    public function doResetPassword(string $id): array
    {
        try {
            $user = User::select(['id', 'nama'])->findOrFail($id);
            $newPassword = Str::random(12);
            $user->update(['password' => Hash::make($newPassword)]);

            return [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'new_password' => $newPassword,
            ];
        } catch (ModelNotFoundException $e) {
            Log::warning('User not found', ['id' => $id]);
            abort(404, 'User not found');
        }
    }

    public function getOneById(string $id): User
    {
        try {
            return User::select([
                'id',
                'nama',
                'email',
                'role',
                'status'
            ])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            Log::warning('User not found', ['id' => $id]);
            abort(404, 'User not found');
        }
    }

    public function deleteUser(Request $request, $id)
    {
        try {
            $user = User::select(['id', 'nama'])->findOrFail($id);
            if ($user['id'] == $request->user()->id) {
                abort(403, 'Unable to delete self user data!');
            }

            $user->delete();
            return $user['nama'];
        } catch (ModelNotFoundException $e) {
            Log::warning('User not found', ['id' => $id]);
            abort(404, 'User not found');
        }
    }
}
