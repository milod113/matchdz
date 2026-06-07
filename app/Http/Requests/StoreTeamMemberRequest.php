<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['nullable', 'string', 'max:50'],
            'jersey_number' => ['nullable', 'integer', 'min:1', 'max:999'],
            'status' => ['nullable', 'in:pending,active,rejected'],
        ];
    }
}
