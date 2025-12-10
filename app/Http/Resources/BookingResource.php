<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
            'date' => $this->date->toDateString(),
            'time_slot' => $this->time_slot,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
