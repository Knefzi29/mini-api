<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrajetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'point_rdv' => $this->point_rdv,
            'prix_place' => (float) $this->prix_place,
            'places_disponibles' => $this->places_disponibles,
            'date_depart' => $this->date_depart?->toIso8601String(),
            'disponible' => $this->disponible,
            'conducteur' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'ville' => new VilleResource($this->whenLoaded('ville')),
            'preferences' => PreferenceResource::collection($this->whenLoaded('preferences')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
