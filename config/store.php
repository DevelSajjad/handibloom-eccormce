<?php

return [
    'name' => 'HandiBloom',

    /*
    | Promo codes mapped to their discount percentage (0.10 = 10% off).
    */
    'promos' => [
        'BLOOM10' => 0.10,
        'FIRSTBLOOM' => 0.15,
    ],

    'shipping' => [
        'free_threshold' => 999,
        'flat' => 60,
        'express' => 140,
        'cod_fee' => 40,
    ],

    'gift_wrap' => 60,

    'contact_topics' => [
        'An order I placed',
        'A commission or bulk order',
        'Visit the studio',
        'Wholesale',
        'Something else',
    ],

    'states' => [
        'Karnataka', 'Maharashtra', 'Delhi', 'Tamil Nadu', 'Telangana',
        'West Bengal', 'Gujarat', 'Rajasthan', 'Kerala', 'Punjab',
        'Uttar Pradesh', 'Other',
    ],
];
