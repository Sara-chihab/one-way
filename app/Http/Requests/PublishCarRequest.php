<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublishCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role->value === 'loueur';
    }

    public function rules(): array
    {
        return [
            'station_id'     => ['required', 'exists:stations,id'],
            'brand'          => ['required', 'string', 'max:50'],
            'model'          => ['required', 'string', 'max:50'],
            'plate'          => ['required', 'string', 'max:20', 'unique:cars,plate'],
            'year'           => ['required', 'integer', 'between:1990,' . (date('Y') + 1)],
            'price_per_hour' => ['required', 'integer', 'min:100'],
            'rental_mode'    => ['required', 'in:ville,national'],
        ];
    }
}
