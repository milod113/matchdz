<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMatchRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isCapitaine() && $this->user()->team !== null;
    }

    public function rules(): array
    {
        return [
            'equipe_receveuse_id' => ['required', 'integer', 'exists:teams,id'],
            'date_proposee' => ['nullable', 'date', 'after:now'],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'equipe_receveuse_id.exists' => 'L\'équipe destinataire n\'existe pas.',
            'date_proposee.after' => 'La date proposée doit être dans le futur.',
        ];
    }
}
