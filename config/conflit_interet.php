<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Matricules habilités à consulter/gérer les conflits d'intérêt
    |--------------------------------------------------------------------------
    | Liste séparée par des virgules dans le .env
    */
    'matricules' => array_filter(
        array_map('trim', explode(',', env('CONFLIT_INTERET_MATRICULES', '')))
    ),
];
