<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:player_identity,captain_identity'],
            'document_front' => ['nullable', 'string', 'max:255'],
            'document_back' => ['nullable', 'string', 'max:255'],
            'selfie_photo' => ['nullable', 'string', 'max:255'],
        ];
    }
}
