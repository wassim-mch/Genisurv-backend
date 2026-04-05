<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlimentationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'wilaya' => $this->caisse?->wilaya?->name,
            'par' => $this->user?->name ?? 'Système',
            'montant'     => (float) $this->montant,
            'date_creation'  => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}