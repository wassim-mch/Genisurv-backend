<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'nom'             => $this->name,
            'email'           => $this->email,
            'email_verification'  => $this->email_verified_at?true:false,
            'role'            => $this->whenLoaded('role', fn() => $this->role?->name),
            'permissions'     => $this->whenLoaded('role', fn() => $this->role?->permissions?->pluck('name')),
            'wilaya'          => $this->whenLoaded('wilaya', fn() => $this->wilaya?->name),
            'caisse_id'          => $this->whenLoaded('wilaya', fn() => $this->wilaya?->caisse?->id),
            'date_creation'   => $this->created_at->format('d/m/Y H:i'),
            'date_modification' => $this->updated_at?->format('d/m/Y H:i'),
        ];
    }
}