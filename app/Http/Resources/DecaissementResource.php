<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DecaissementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'caisse' => $this->whenLoaded('caisse', fn() => $this->caisse?->current_solde),
            'wilaya' => $this->caisse?->wilaya?->name,
            'par' => $this->whenLoaded('user', fn() => $this->user?->name ?? 'Système'),
            'montant' => $this->montant,
            'designation' => $this->designation,
            'observation' => $this->observation,
            'lien_justificatif' => $this->whenLoaded('justificatif', fn() => $this->justificatif?->file_path ? asset('storage/' . $this->justificatif->file_path) : null),
            'type_justificatif' => $this->whenLoaded('justificatif', fn() => $this->justificatif?->type_justif ?? null),
            'etat_justificatif' => $this->whenLoaded('justificatif', fn() => $this->justificatif?->etat_justif ?? null),
            'date_creation' => $this->created_at->format('d/m/Y H:i'),
        ];
    }
}
