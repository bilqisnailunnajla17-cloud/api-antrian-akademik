<?php

namespace App\Http\Requests\Service;

use App\Models\Service;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manage-services');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $serviceParam = $this->route('service');
        $serviceId = $serviceParam instanceof Service ? $serviceParam->id : $serviceParam;

        return [
            'code' => ['sometimes', 'required', 'string', 'max:10', Rule::unique('services', 'code')->ignore($serviceId)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'estimated_duration' => ['nullable', 'integer', 'min:1', 'max:240'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
