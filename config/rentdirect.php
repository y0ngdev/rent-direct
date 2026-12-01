<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Campus Location
    |--------------------------------------------------------------------------
    |
    | Approximate coordinates of the FUTA campus in Akure. Listing distances
    | are measured in a straight line from this point.
    |
    */

    'campus' => [
        'latitude' => 7.3043,
        'longitude' => 5.1370,
    ],

    /*
    |--------------------------------------------------------------------------
    | Map Bounds
    |--------------------------------------------------------------------------
    |
    | Listings must be pinned inside this box, which covers Akure.
    |
    */

    'bounds' => [
        'latitude' => [7.15, 7.45],
        'longitude' => [5.00, 5.35],
    ],

    'max_photos' => 8,

    'max_saved_searches' => 10,

];
