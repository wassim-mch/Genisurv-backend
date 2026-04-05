<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CaisseResource extends JsonResource
{
    /**
     
Transform the resource into an array.*
@return array<string, mixed>*/
public function toArray(Request $request): array{
    return ['id'                    => $this->id,'wilaya'                => $this->whenLoaded('wilaya', fn() => $this->wilaya?->name),'gestionnaire' => $this->wilaya?->user?->name ?? 'Inconnu','solde_actuel'          => (float) $this->current_solde,'total_encaissements'   => (float) $this->total_encaissements,'total_alimentations'   => (float) $this->total_alimentations,'total_decaissements'   => (float) $this->total_decaissements,];}
}