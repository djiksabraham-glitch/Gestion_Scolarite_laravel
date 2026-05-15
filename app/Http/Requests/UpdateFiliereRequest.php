<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFiliereRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('filiere')->id;

        return [
            'code' => 'required|string|max:50|unique:filieres,code,' . $id,
            'nom_filiere' => 'required|string|max:255|unique:filieres,nom_filiere,' . $id,
        ];
    }
}
