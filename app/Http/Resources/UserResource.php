<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'role' => ucfirst($this->role),
            'status' => ucfirst($this->status),
            'joined_at' => $this->created_at->format('d-m-Y H:i:s'),

        ];
    }
}