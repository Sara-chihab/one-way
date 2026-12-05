<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IdentityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protégé par role:client
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('phone')) {
            $this->merge(['phone' => preg_replace('/[\s.\-]/', '', (string) $this->input('phone'))]);
        }
    }

    public function rules(): array
    {
        $user = $this->user();
        $has = fn (string $type) => $user->identityDocuments()->where('type', $type)->exists();

        $scan = ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];

        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'regex:' . config('oneway.phone_regex')],
            'cin' => [Rule::requiredIf(! $has('cin')), ...$scan],
            'permis' => [Rule::requiredIf(! $has('permis')), ...$scan],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Numéro invalide. Exemple : 06 00 00 00 00.',
            'cin.required' => 'Ajoutez le scan de la CIN.',
            'permis.required' => 'Ajoutez le scan du permis.',
            'cin.mimes' => 'La CIN doit être une image (jpg, png) ou un PDF.',
            'permis.mimes' => 'Le permis doit être une image (jpg, png) ou un PDF.',
        ];
    }
}
