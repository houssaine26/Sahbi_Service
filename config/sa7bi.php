<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Service Statuses
    |--------------------------------------------------------------------------
    | All possible statuses for a service/mission.
    | Keys are stored in the DB; values are French display labels.
    */
    'service_statuses' => [
        'pending'   => 'En attente',
        'ongoing'   => 'En cours',
        'completed' => 'Terminé',
        'cancelled' => 'Annulé',
    ],

    /*
    |--------------------------------------------------------------------------
    | Prestataire Availability
    |--------------------------------------------------------------------------
    */
    'prestataire_availabilities' => [
        'available'   => 'Disponible',
        'busy'        => 'Occupé',
        'unavailable' => 'Indisponible',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'services'     => 10,
        'prestataires' => 12,
        'clients'      => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    */
    'storage' => [
        'services_images' => 'services_images',
    ],

    /*
    |--------------------------------------------------------------------------
    | App Info
    |--------------------------------------------------------------------------
    */
    'app_name'    => 'Sa7bi Service',
    'app_version' => '2.0',
    'app_tagline' => 'Gestion des Missions',

];
