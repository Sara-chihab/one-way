<?php

return [
    // 1 jour de location = 10 h facturées (règle du prototype)
    'hours_per_day' => 10,

    // Acompte du prépaiement en ligne (30 %)
    'deposit_rate' => 0.30,

    // Part reversée au loueur (règle 70/30, CommissionService appartient à B)
    'owner_share' => 0.70,

    // Durée maximale d’une réservation, en heures (30 jours de 24 h)
    'max_duration_hours' => 720,

    // Disque PRIVÉ pour CIN, permis, carte grise, assurance
    'documents_disk' => env('ONEWAY_DOCUMENTS_DISK', 'local'),

    // Numéros marocains : 06 00 00 00 00, 0600000000, +212600000000
    'phone_regex' => '/^(?:\+212|0)[5-7]\d{8}$/',

    // Seuils de l’état des stations (dashboard admin)
    'station_thresholds' => [
        'saturated_occupancy'    => 85, // % de remplissage
        'almost_empty_free_cars' => 1,  // voitures libres <= 1
    ],
];
