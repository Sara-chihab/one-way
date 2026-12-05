<?php

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;

class ValidateIdentityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protégé par role:agent,admin + contrôle de station dans l’action
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:approve,reject'],
            'reason' => ['nullable', 'required_if:decision,reject', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return ['reason.required_if' => 'Indiquez le motif du refus.'];
    }
}
