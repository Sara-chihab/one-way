<?php

namespace App\Domain\Fleet\Actions;

use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Car;
use App\Models\User;

class PublishCar
{
    /**
     * Crée l'annonce d'une voiture. Elle reste en validation tant que
     * l'agent n'a pas vérifié ses documents.
     */
    public function __invoke(User $owner, array $data): Car
    {
        return Car::create([
            'owner_id'       => $owner->id,
            'station_id'     => $data['station_id'],
            'brand'          => $data['brand'],
            'model'          => $data['model'],
            'plate'          => $data['plate'],
            'year'           => $data['year'],
            'price_per_hour' => $data['price_per_hour'], // en centimes
            'rental_mode'    => $data['rental_mode'],    // 'ville' ou 'national'
            'status'         => CarStatus::Validation,
        ]);
    }
}
