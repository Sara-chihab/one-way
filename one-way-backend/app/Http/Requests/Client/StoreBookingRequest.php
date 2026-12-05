<?php

namespace App\Http\Requests\Client;

use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'pickup_station_id' => ['required', 'integer', 'exists:stations,id'],
            'return_station_id' => ['required', 'integer', 'exists:stations,id'],
            'duration_value' => ['required', 'integer', 'min:1', 'max:720'],
            'duration_unit' => ['required', Rule::enum(DurationUnit::class)],
            'payment_option' => ['required', Rule::enum(PaymentOption::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'car_id.required' => 'Choisissez une voiture.',
            'return_station_id.required' => 'Choisissez la station de dépose.',
            'duration_value.min' => 'La durée minimale est de 1.',
        ];
    }
}
