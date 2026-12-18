<?php
defined('ABSPATH') || exit;
// Home page modules. Personas and pain points: see docs/strategy.md section 1.
return [
    'hero' => [
        ['home/squishy-buns.webp', 'Squishy bun dumplings, item 8732'],
        ['home/doll-girl.webp', 'Child hugging a Baby Sweet Love baby doll'],
        ['home/squishy-cubes.webp', 'Maltose squish cubes, item 8668'],
        ['home/plush-pumpkin.webp', 'Pumpkin plush cutting set'],
    ],
    // Feature chips on the home category cards, keyed by sunseed_cat slug.
    'category_chips' => [
        'squishy-stress-toys' => ['ASMR crunchy', 'Slow-rising', 'Light-up'],
        'slime-sand-diy' => ['Starter + refill', 'STEM', 'Gift sets'],
        'plush-toys' => ['Touch sensor', 'Music', 'Role-play'],
        'baby-dolls' => ['Own brand', 'Playsets', '9-12.5 in'],
        'fashion-dolls' => ['13-17 in', '14-16 cm mini', 'Window box'],
    ],
    'featured_home' => ['8732', '8790', '8668', 'T328', 'T512', 'T202', '8805', 'T566'],
    'mosaic' => ['products/8732-1.webp', 'products/8668-1.webp', 'products/t512-1.webp', 'products/t328-1.webp', 'products/8790-1.webp', 'products/8805-1.webp'],
    'featured' => ['8732', '8790', '8668', 'T328', 'T512', 'T202', '8805', 'T566', 'BSL-STR', '91071', '3050', '8731'],
    'seasonal' => ['8683' => 'Easter', '8741' => 'Valentine', '8805' => 'Christmas'],
    'personas' => [
        ['title' => 'Importers & distributors',
         'pain' => 'You need a real factory, not a trader; documents that clear customs; and stable quality on every re-order.',
         'fixes' => ['One supplier for 5 categories, so you can consolidate squishy, sand, plush and dolls in one container',
                     'Item numbers, product sizes and carton data published per product for faster costing',
                     'BSCI, SQP, WCA and ISO programs; test reports provided on request for your market']],
        ['title' => 'Retail chain & hypermarket buyers',
         'pain' => 'Your supplier has to pass social audits, hit seasonal windows and deliver packaging that sells on shelf.',
         'fixes' => ['Audited factory with Walmart among our retail references',
                     'Seasonal programs: Easter eggs, Valentine squeeze toys, Christmas advent calendars',
                     'Own brands (Baby Sweet Love, Fun Star) or exclusive designs and packaging for your banner']],
        ['title' => 'Amazon, TikTok Shop & e-commerce brands',
         'pain' => 'Trends move in weeks. You need new, video-friendly products, private label and marketplace compliance.',
         'fixes' => ['ASMR, crunchy, slow-rising, light-up and mystery formats designed for short-form video',
                     'Starter kits plus refill packs that create natural bundles and repeat purchases',
                     'Private label packaging; compliance documents for marketplace listings on request']],
        ['title' => 'Gift, dollar, party & promo stores',
         'pain' => 'You buy on price per piece, need lots of variety and want displays that sell themselves at the counter.',
         'fixes' => ['12, 24 and 40-piece counter display boxes, blister cards and header bags',
                     'Assorted colors and designs in one display to keep the shelf fresh',
                     'Mix-and-match orders across the squishy and slime ranges']],
    ],
    'steps' => [
        ['Shortlist', 'Add items to your inquiry list or download a catalog and send item numbers.'],
        ['Quotation', 'We reply within one business day with prices, MOQ, carton data and lead time.'],
        ['Samples & testing', 'Approve samples, packaging and the test standards your market requires.'],
        ['Production & shipping', 'Mass production with inspection, then shipment under your agreed terms.'],
    ],
];
