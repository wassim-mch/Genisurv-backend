<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEncaissementRequest extends FormRequest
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
            'caisse_id' => 'required|exists:caisses,id',
            'user_id' => 'required|exists:users,id',
            'montant' => 'required|numeric|min:1',
            "rapport" => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'caisse_id.required' => 'La caisse est obligatoire.',
            'caisse_id.exists' => 'La caisse sélectionnée est invalide.',
            'user_id.required' => 'L\'utilisateur est obligatoire.',
            'user_id.exists' => 'L\'utilisateur sélectionné est invalide.',
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant doit être au moins 0.',
            'rapport.max' => 'Le rapport ne doit pas dépasser 255 caractères.',
        ];
    }
}
