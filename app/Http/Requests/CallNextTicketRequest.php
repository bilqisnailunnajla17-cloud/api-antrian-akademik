<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CallNextTicketRequest extends FormRequest
{
    /**
     * Modul 08: hanya petugas/admin yang lolos TicketPolicy::callNext() sebelum validasi input.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('callNext', Ticket::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'counter_id' => ['required', 'integer', 'exists:counters,id'],
        ];
    }
}
