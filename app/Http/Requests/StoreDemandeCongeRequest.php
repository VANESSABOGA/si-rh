<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemandeCongeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->agent !== null;
    }

    public function rules(): array
    {
        return [
            'type_conge_id' => ['required', 'integer', Rule::exists('types_conges', 'id')->where('actif', true)],
            'date_debut'    => ['required', 'date', 'after_or_equal:today'],
            'date_fin'      => ['required', 'date', 'after_or_equal:date_debut'],
            'motif'         => ['nullable', 'string', 'max:1000'],
            'piece_jointe'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'type_conge_id.required' => 'Veuillez choisir un type de congé.',
            'type_conge_id.exists'   => 'Ce type de congé est invalide ou inactif.',
            'date_debut.required'    => 'La date de début est obligatoire.',
            'date_debut.after_or_equal' => 'La date de début doit être aujourd\'hui ou plus tard.',
            'date_fin.required'      => 'La date de fin est obligatoire.',
            'date_fin.after_or_equal' => 'La date de fin doit être après ou égale à la date de début.',
            'piece_jointe.mimes'     => 'La pièce jointe doit être un PDF ou une image.',
            'piece_jointe.max'       => 'La pièce jointe ne doit pas dépasser 5 Mo.',
        ];
    }
}
