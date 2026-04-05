<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['sometimes', 'string', 'max:255'],
            'email'     => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $this->user?->id],
            'role_id'   => ['sometimes', 'exists:roles,id'],
            'wilaya_id' => ['nullable', 'exists:wilayas,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.max'         => 'Le nom ne doit pas dépasser 255 caractères.',
            'email.email'      => 'L\'email doit être une adresse valide.',
            'email.unique'     => 'Cet email est déjà utilisé.',
            'role_id.exists'   => 'Le rôle sélectionné est invalide.',
            'wilaya_id.exists' => 'La wilaya sélectionnée est invalide.',
        ];
    }
}