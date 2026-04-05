<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EncaissementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'solde' => $this->whenLoaded('caisse', fn() => $this->caisse?->current_solde),
            'wilaya' => $this->caisse?->wilaya?->name,
            'par' => $this->user?->name,
            'montant' => number_format($this->montant, 2, ',', ' '),
            'rapport' => $this->rapport,
            'date_creation' => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}