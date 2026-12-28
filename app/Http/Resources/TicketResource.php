<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'student_nim' => $this->student_nim,
            'status' => $this->status,
            'service_id' => $this->service_id,
            'counter_id' => $this->counter_id,
            'service' => $this->whenLoaded('service', fn (): array => (new ServiceResource($this->service))->resolve($request)),
            'counter' => $this->whenLoaded('counter', fn (): ?array => $this->counter ? (new CounterResource($this->counter))->resolve($request) : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
