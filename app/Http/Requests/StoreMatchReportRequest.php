<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMatchReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isArbitre();
    }

    public function rules(): array
    {
        return [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'fair_play' => ['required', 'integer', 'min:1', 'max:5'],
            'respect_horaires' => ['required', 'integer', 'min:1', 'max:5'],
            'langage' => ['required', 'integer', 'min:1', 'max:5'],
            'absence_agressivite' => ['required', 'integer', 'min:1', 'max:5'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'fair_play.required' => 'La note de fair-play est obligatoire.',
            'fair_play.min' => 'La note de fair-play doit être entre 1 et 5.',
            'fair_play.max' => 'La note de fair-play doit être entre 1 et 5.',
            'respect_horaires.required' => 'La note de respect des horaires est obligatoire.',
            'respect_horaires.min' => 'La note de respect des horaires doit être entre 1 et 5.',
            'respect_horaires.max' => 'La note de respect des horaires doit être entre 1 et 5.',
            'langage.required' => 'La note de langage est obligatoire.',
            'langage.min' => 'La note de langage doit être entre 1 et 5.',
            'langage.max' => 'La note de langage doit être entre 1 et 5.',
            'absence_agressivite.required' => 'La note d\'absence d\'agressivité est obligatoire.',
            'absence_agressivite.min' => 'La note d\'absence d\'agressivité doit être entre 1 et 5.',
            'absence_agressivite.max' => 'La note d\'absence d\'agressivité doit être entre 1 et 5.',
            'commentaire.max' => 'Le commentaire ne doit pas dépasser 1000 caractères.',
        ];
    }
}
