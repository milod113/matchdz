<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitScoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isArbitre();
    }

    public function rules(): array
    {
        return [
            'score_domicile' => ['required', 'integer', 'min:0'],
            'score_exterieur' => ['required', 'integer', 'min:0'],
        ];
    }
}
