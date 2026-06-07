<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isCapitaine() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'equipe_domicile_id' => ['required', 'integer', 'exists:teams,id'],
            'equipe_exterieur_id' => ['required', 'integer', 'exists:teams,id', 'different:equipe_domicile_id'],
            'arbitre_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_match' => ['required', 'date', 'after:now'],
        ];
    }
}
