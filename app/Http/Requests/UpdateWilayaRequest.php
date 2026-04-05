<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWilayaRequest extends FormRequest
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
            'name' => 'required|string|min:2|max:100|unique:wilayas,name,' . $this->wilaya->id,
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Ce nom de wilaya existe déjà.',
        ];
    }
}
