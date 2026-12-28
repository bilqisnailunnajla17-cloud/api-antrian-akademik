<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TakeTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();
        $isStaff = $user instanceof User && $user->hasRole(User::ROLE_PETUGAS, User::ROLE_ADMIN);

        return [
            'service_id' => ['required', 'integer', 'exists:services,id'],
            // Mahasiswa selalu memakai NIM dari token; petugas/admin wajib mengisi student_nim bila membantu di loket.
            'student_nim' => $isStaff
                ? ['required', 'string', 'max:30']
                : ['nullable', 'string', 'max:30'],
        ];
    }
}
