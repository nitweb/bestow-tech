<?php

return [

    /* First Super Admin, created by AdminSeeder. Set these in .env; never commit real values. */
    'seed' => [
        'name' => env('ADMIN_NAME', 'Super Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
