<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Specialite;

class StoreMedecinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Mettre false si vous voulez restreindre l'accès
    }

    public function rules(): array
    {
        return [
            'specialite'    => ['required', 'string', Rule::in(Specialite::LISTE)],
            'numero_ordre'  => ['nullable', 'string', 'max:255'],
            'bureau'        => ['nullable', 'string', 'max:255'],
            'tarif'         => ['nullable', 'numeric', 'min:0'],
            'disponible'    => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'specialite.required' => 'La spécialité est obligatoire.',
            'specialite.in'       => 'La spécialité choisie est invalide.',
            'tarif.numeric'       => 'Le tarif doit être un nombre.',
        ];
    }
}