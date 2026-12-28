<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DisplayTicketResource extends JsonResource
{
    /**
     * Respons minimal untuk layar monitor TV publik tanpa membocorkan NIM mahasiswa (OWASP API3).
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'status' => $this->status,
            'service' => $this->whenLoaded('service', fn (): array => [
                'id' => $this->service->id,
                'code' => $this->service->code,
                'name' => $this->service->name,
            ]),
            'counter' => $this->whenLoaded('counter', fn (): ?array => $this->counter ? (new CounterResource($this->counter))->resolve($request) : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
