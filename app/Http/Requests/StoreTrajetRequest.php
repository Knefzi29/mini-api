<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrajetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ville_id' => ['required', 'integer', 'exists:villes,id'],
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'point_rdv' => ['required', 'string', 'max:255'],
            'prix_place' => ['required', 'numeric', 'min:0'],
            'places_disponibles' => ['required', 'integer', 'min:1', 'max:8'],
            'date_depart' => ['required', 'date', 'after:now'],
            'disponible' => ['sometimes', 'boolean'],
            'preferences' => ['sometimes', 'array'],
            'preferences.*' => ['integer', 'exists:preferences,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'ville_id.required' => 'La ville est obligatoire.',
            'ville_id.exists' => 'La ville sélectionnée est introuvable.',
            'titre.required' => 'Le titre du trajet est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'point_rdv.required' => 'Le point de rendez-vous est obligatoire.',
            'prix_place.required' => 'Le prix par place est obligatoire.',
            'prix_place.numeric' => 'Le prix par place doit être un nombre.',
            'prix_place.min' => 'Le prix par place doit être positif.',
            'places_disponibles.required' => 'Le nombre de places disponibles est obligatoire.',
            'places_disponibles.integer' => 'Le nombre de places doit être un entier.',
            'places_disponibles.min' => 'Il doit y avoir au moins 1 place disponible.',
            'date_depart.required' => 'La date de départ est obligatoire.',
            'date_depart.after' => 'La date de départ doit être dans le futur.',
            'preferences.*.exists' => 'Une des préférences sélectionnées est invalide.',
        ];
    }
}
