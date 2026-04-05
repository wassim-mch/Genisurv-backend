<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:8'],
            'role_id'    => ['required', 'exists:roles,id'],
            'wilaya_id'  => ['nullable', 'exists:wilayas,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Le nom est obligatoire.',
            'name.max'            => 'Le nom ne doit pas dépasser 255 caractères.',
            'email.required'      => 'L\'email est obligatoire.',
            'email.email'         => 'L\'email doit être une adresse valide.',
            'email.unique'        => 'Cet email est déjà utilisé.',
            'password.required'   => 'Le mot de passe est obligatoire.',
            'password.min'        => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role_id.required'    => 'Le rôle est obligatoire.',
            'role_id.exists'      => 'Le rôle sélectionné est invalide.',
            'wilaya_id.exists'    => 'La wilaya sélectionnée est invalide.',
        ];
    }
}