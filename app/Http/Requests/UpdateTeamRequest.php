<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->id === $this->route('team')->capitaine_id || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'nom_equipe' => ['sometimes', 'string', 'max:255'],
            'ville' => ['sometimes', 'string', 'max:255'],
            'adresse' => ['sometimes', 'nullable', 'string', 'max:500'],
            'logo' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }
}
