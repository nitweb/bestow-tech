<?php

/*
 * Site settings that can be changed under Admin > Site settings. The values here are the
 * starting ones, taken from the approved design. Format: key => [label, type, default].
 */
return [

    'groups' => [
        'Contact' => [
            'phone_primary' => ['Main phone', 'text', env('SITE_PHONE', '01309000146')],
            'phone_secondary' => ['Second phone', 'text', env('SITE_PHONE_ALT', '01905406450')],
            'email' => ['Contact email', 'email', env('SITE_EMAIL', 'info@bestowtechbd.com')],
            'hours_open' => ['Opening hours', 'text', 'Mon–Sat: 11 AM – 8 PM'],
            'hours_closed' => ['Closed day', 'text', 'Sunday: Closed'],
        ],
        'Branches' => [
            'branch1_name' => ['First branch name', 'text', 'Principal Branch'],
            'branch1_address' => ['First branch address', 'text', '207/2, Begum Rokeya Sharani, Taltola, Agargaon, Dhaka-1207'],
            'branch2_name' => ['Second branch name', 'text', 'IDB Branch'],
            'branch2_address' => ['Second branch address', 'text', 'Shop 223/7 (2nd Floor), BCS Computer City, IDB Bhaban, Agargaon, Dhaka-1207'],
        ],
        'Header and footer' => [
            'promo_label' => ['Mobile top bar promotion', 'text', 'Winter Upgrade Week'],
            'promo_link' => ['Promotion link', 'link', '/campaign'],
            'footer_about' => ['Footer introduction', 'textarea', 'Computers, components, software and gadgets from our Agargaon showrooms, delivered across Bangladesh.'],
            'footer_note' => ['Footer note (optional)', 'text', ''],
        ],
        'Search engines' => [
            'home_title' => ['Home page search title (optional)', 'text', ''],
            'home_description' => ['Home page search description (optional)', 'textarea', ''],
            'google_verification' => ['Google Search Console verification code (optional)', 'text', ''],
        ],
        'Social media' => [
            'facebook_url' => ['Facebook page address', 'url', ''],
            'youtube_url' => ['YouTube channel address', 'url', ''],
            'instagram_url' => ['Instagram address', 'url', ''],
        ],
    ],

    /* Uploaded under the same screen. */
    'logo' => 'https://bestowtechbd.com/wp-content/uploads/2021/12/BestowTech-Logo.png',

];
