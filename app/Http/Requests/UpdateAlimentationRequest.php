<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAlimentationRequest extends FormRequest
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
            'caisse_id' => ['sometimes', 'required', 'exists:caisses,id'],
            'montant'   => ['sometimes', 'required', 'numeric', 'min:0.01', 'decimal:0,2'],
        ];
    }

    public function messages(): array
    {
        return [
            'montant.min' => 'Le montant doit être supérieur à 0.',
        ];
    }
}
