<?php

namespace App\Http\Requests\User;

use App\Enum\Status;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $emailRule = [
            'required',
            'max:100',
            Rule::unique('users')->whereNull('deleted_at')
        ];

        $userId = $this->route('id');
        if ($userId) {
            $userExist = User::select(['id', 'email'])->where('id', $userId)->first();
            if (!$userExist) {
                return [];
            }

            $emailRule = [
                'required',
                'max:100',
                Rule::unique('users')
                    ->ignore($userId)
                    ->whereNull('deleted_at')
            ];

            return [
                'nama' => ['required', 'max:100'],
                'email' => $emailRule,
                'role' => ['required', 'in:admin'],
                'status' => [
                    'required',
                    'max:10',
                    Rule::in(array_column(Status::cases(), 'value'))
                ],
            ];
        } else {
            return [
                'nama' => ['required', 'max:100'],
                'email' => $emailRule,
                'role' => ['required', 'in:admin'],
                'password' => ['required', 'max:255',],
                'password_confirm' => ['required', 'max:255', 'same:password'],
                'status' => [
                    'required',
                    'max:10',
                    Rule::in(array_column(Status::cases(), 'value'))
                ],
            ];
        }
    }
}
