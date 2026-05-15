<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClasseRequest extends FormRequest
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
        'nom_classe' => 'required|string|max:255',
        'code_classe' => 'required|string|max:50|unique:classes,code_classe,' . $this->id_classe . ',id_classe',
        'filiere_id' => 'required|exists:filieres,id',
        'sous_niveau_id' => 'required|exists:sous_niveaux,id_sousNiveau',
        'annee_academique_id' => 'required|exists:annee_academiques,id_annee_ac',
        'nombre_inscrits' => 'nullable|integer|min:0',
    ];
    }
}
