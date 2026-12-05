<?php

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;

class ReleaseKeysRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // État du véhicule constaté au départ (rayures, carburant, kilométrage…)
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
