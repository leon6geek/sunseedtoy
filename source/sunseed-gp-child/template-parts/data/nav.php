<?php
defined('ABSPATH') || exit;
// Primary navigation (rendered once in header.php). Paths are Keep URLs from docs/IA_LOCK.md.
return [
    'main' => [
        ['All products', '/products/'],
        ['Squishy', '/products/squishy-stress-toys/'],
        ['Sand & DIY', '/products/slime-sand-diy/'],
        ['Plush', '/products/plush-toys/'],
        ['Dolls', '/products/baby-dolls/'],
        ['OEM / ODM', '/oem-odm/'],
        ['Factory', '/about/'],
        ['Catalogs', '/catalogs/'],
    ],
    'footer_buyers' => [
        ['OEM & private label', '/oem-odm/'],
        ['Download catalogs', '/catalogs/'],
        ['Wholesale FAQ', '/faq/'],
        ['Sourcing guides', '/guides/'],
        ['Trade shows', '/trade-shows/'],
        ['Factory & certifications', '/about/'],
    ],
];
