<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDecaissementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'caisse_id' => 'sometimes|exists:caisses,id',
            'user_id' => 'sometimes|exists:users,id',
            'montant' => 'sometimes|numeric|min:0',
            'designation' => 'sometimes|string|max:255',
            'observation' => 'sometimes|string',
            'file_path' => 'sometimes|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:40960',
            'type_justif' => 'sometimes|in:facture,reçu,autre',
        ];
    }

    public function messages(): array
    {
        return [
            'caisse_id.exists' => 'La caisse sélectionnée est invalide.',
            'user_id.exists' => 'L\'utilisateur sélectionné est invalide.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant doit être au moins 0.',
            'designation.string' => 'La désignation doit être une chaîne de caractères.',
            'designation.max' => 'La désignation ne doit pas dépasser 255 caractères.',
            'observation.string' => 'L\'observation doit être une chaîne de caractères.',
            'file_path.file' => 'Le justificatif doit être un fichier.',
            'file_path.mimes' => 'Le justificatif doit être au format jpg, jpeg, png ou pdf.',
            'file_path.max' => 'Le justificatif ne doit pas dépasser 40 Mo.',
            'type_justif.in' => 'Le type de justificatif doit être facturé, reçu ou autre.',
        ];
    }
}
