<?php

/* Starting delivery zones. After seeding, charges are edited in the admin panel. */
return [

    'zones' => [
        'inside' => ['name' => 'Inside Dhaka', 'charge' => 70],
        'nearby' => ['name' => 'Nearby Dhaka', 'charge' => 100],
        'outside' => ['name' => 'Outside Dhaka', 'charge' => 130],
    ],

    // Districts not listed here are "outside".
    'districts' => [
        'Dhaka' => 'inside',
        'Gazipur' => 'nearby', 'Narayanganj' => 'nearby', 'Manikganj' => 'nearby', 'Munshiganj' => 'nearby', 'Narsingdi' => 'nearby',
    ],

];
