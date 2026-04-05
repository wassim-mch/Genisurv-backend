<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WilayaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'nom'           => $this->name,
            'caisse'        => $this->whenLoaded('caisse', fn() => [
                'id'                    => $this->caisse?->id,
                'solde_actuel'          => number_format($this->caisse?->current_solde ?? 0, 2, ',', ' '),
                'total_encaissements'   => number_format($this->caisse?->total_encaissements ?? 0, 2, ',', ' '),
                'total_alimentations'   => number_format($this->caisse?->total_alimentations ?? 0, 2, ',', ' '),
                'total_decaissements'   => number_format($this->caisse?->total_decaissements ?? 0, 2, ',', ' '),
            ]),
            'gestionnaire'   => [
                'id'   => $this->user?->id,
                'nom'  => $this->user?->name ?? 'Inconnu',
            ],
            'date_creation'     => $this->created_at->format('d/m/Y H:i'),
            'date_modification' => $this->updated_at?->format('d/m/Y H:i'),
        ];
    }
}