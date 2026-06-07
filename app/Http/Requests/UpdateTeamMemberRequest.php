<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'position' => ['sometimes', 'nullable', 'string', 'max:50'],
            'jersey_number' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:999'],
            'status' => ['sometimes', 'in:pending,active,rejected'],
        ];
    }
}
