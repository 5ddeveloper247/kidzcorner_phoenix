<?php

/*
|--------------------------------------------------------------------------
| Accessible content sections (legacy reference)
|--------------------------------------------------------------------------
| Live licenses are stored in the `licenses` table and assigned to schools
| via `company_license`. Keep route middleware keys (`section:micet`) in
| sync with `licenses.key` when adding a pack.
*/

return [
    'isteam' => [
        'label' => 'iSTEAM',
        'url'   => '/ISTEAM',
    ],
    'micet' => [
        'label' => 'MICET',
        'url'   => '/micet',
    ],
    'applet' => [
        'label' => 'Applet',
        'url'   => '/applet',
    ],
    'phonics_l1' => [
        'label' => 'Phonics L1',
        'url'   => '/phonics/l1',
    ],
    'phonics_l2' => [
        'label' => 'Phonics L2',
        'url'   => '/phonics/l2',
    ],
];
