<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string'],
            'login_as' => ['nullable', 'string', Rule::in([User::ROLE_MAHASISWA, User::ROLE_PETUGAS, User::ROLE_ADMIN])],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identifier.required' => 'NIM atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];
    }
}
