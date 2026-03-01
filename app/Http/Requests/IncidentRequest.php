<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => 'required|min:3|max:200',
            'description' => 'nullable|string',
            'gravite' => 'required|in:1,2,3',
            'statut' => 'required|in:1,2,3',
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire',
            'titre.min' => 'Le titre doit faire au moins 3 caractères',
            'titre.max' => 'Le titre ne peut pas dépasser 200 caractères',
            'gravite.required' => 'La gravité est obligatoire',
            'gravite.in' => 'La gravité doit être Mineur, Majeur ou Critique',
            'statut.required' => 'Le statut est obligatoire',
            'statut.in' => 'Le statut doit être Ouvert, En cours ou Résolu',
        ];
    }
}
