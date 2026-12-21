<?php

/*
|--------------------------------------------------------------------------
| Accessible content sections
|--------------------------------------------------------------------------
| Each key is stored in companies.allowed_sections. The super admin picks
| which of these a school can open. To add a new section, add an entry here
| and wrap its routes in the `section:<key>` middleware.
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
