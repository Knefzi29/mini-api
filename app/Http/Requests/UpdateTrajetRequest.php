<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrajetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ville_id' => ['sometimes', 'integer', 'exists:villes,id'],
            'titre' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'point_rdv' => ['sometimes', 'string', 'max:255'],
            'prix_place' => ['sometimes', 'numeric', 'min:0'],
            'places_disponibles' => ['sometimes', 'integer', 'min:1', 'max:8'],
            'date_depart' => ['sometimes', 'date', 'after:now'],
            'disponible' => ['sometimes', 'boolean'],
            'preferences' => ['sometimes', 'array'],
            'preferences.*' => ['integer', 'exists:preferences,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ville_id.exists' => 'La ville sélectionnée est introuvable.',
            'prix_place.numeric' => 'Le prix par place doit être un nombre.',
            'prix_place.min' => 'Le prix par place doit être positif.',
            'places_disponibles.integer' => 'Le nombre de places doit être un entier.',
            'places_disponibles.min' => 'Il doit y avoir au moins 1 place disponible.',
            'date_depart.after' => 'La date de départ doit être dans le futur.',
            'preferences.*.exists' => 'Une des préférences sélectionnées est invalide.',
        ];
    }
}
