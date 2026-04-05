<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlimentationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
    {
        return [
            'caisse_id' => ['required', 'exists:caisses,id'],
            'montant'   => ['required', 'numeric', 'min:1', 'decimal:0,2'],
        ];
    }

    public function messages(): array
    {
        return [
            'caisse_id.required' => 'La caisse est obligatoire.',
            'caisse_id.exists'   => 'Cette caisse n\'existe pas.',
            'montant.required'   => 'Le montant est obligatoire.',
            'montant.numeric'    => 'Le montant doit être un nombre.',
            'montant.min'        => 'Le montant doit être supérieur à 0.',
        ];
    }
}
