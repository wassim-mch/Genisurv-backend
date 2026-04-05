<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWilayaRequest extends FormRequest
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
            'name' => 'required|string|min:2|max:100|unique:wilayas,name',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la wilaya est obligatoire.',
            'name.unique'   => 'Cette wilaya existe déjà.',
            'name.min'      => 'Le nom doit contenir au moins 2 caractères.',
            'name.max'      => 'Le nom ne doit pas dépasser 100 caractères.',
        ];
    }
}
