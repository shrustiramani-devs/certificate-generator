<?php
declare(strict_types=1);

define('ADMIN_PASSWORD', 'cert2025!');  // Change before deployment
define('APP_ROOT', dirname(__DIR__));
define('OUTPUT_DIR', APP_ROOT . '/output');
define('TMP_DIR',    APP_ROOT . '/tmp');

// API endpoints per competition
const COMPETITION_APIS = [
    'IDA'   => 'https://www.idesignawards.com/submit/excellentawards-api.php',
    'IPA'   => 'https://photoawards.com/submit/excellentawards-api.php',
    'Top80' => 'https://asiatop80.com/submit/excellentawards-api.php',
    'GFA'   => 'https://www.globalfootwearawards.com/submit/excellentawards-api.php',
    'MIFA'  => 'https://www.moscowfotoawards.com/submit/excellentawards-api.php',
    'TIFA'  => 'https://www.tokyofotoawards.jp/submit/excellentawards-api.php',
    'BIFA'  => 'https://budapestfotoawards.com/submit/excellentawards-api.php',
    'LICC'  => 'https://licc.uk/submit/excellentawards-api.php',
    'OPAL'  => 'https://outstandingpropertyaward.com/submit/excellentawards-api_v2.php',
    'EPDA'  => 'https://www.productdesignaward.eu/submit/excellentawards-api_v2.php',
];

// Prize hierarchy per competition — highest rank = index 0
const PRIZE_HIERARCHY = [
    'IDA' => [
        'Design of the Year', 'Emerging Design of the Year',
        'Gold', 'Silver', 'Bronze', 'Honorable Mention',
    ],
    'IPA' => [
        'Photographer of the Year',
        '1st Place', '2nd Place', '3rd Place',
        'Jury Top 5', 'Honorable Mention', 'Official Selection',
    ],
    'Top80' => ['Top 80'],
    'GFA'   => ['Gold', 'Silver', 'Bronze', 'Honorable Mention'],
    'MIFA'  => ['Gold', 'Silver', 'Bronze', 'Honorable Mention'],
    'TIFA'  => [
        'Category Winner 1st Place', 'Category Winner 2nd Place',
        'Gold', 'Silver', 'Bronze', 'Honorable Mention',
    ],
    'BIFA'  => [
        'Category Winner 1st Place', 'Category Winner 2nd Place',
        'Gold', 'Silver', 'Bronze', 'Honorable Mention',
    ],
    'LICC'  => ['Best In', 'Finalist', 'Shortlist', 'Official Selection'],
    'OPAL'  => [
        'Design of the Year', 'Platinum',
        'Winner', 'Honorable Mention',
    ],
    'EPDA'  => ['Gold', 'Silver', 'Bronze', 'Honorable Mention'],
];

// Map competition + prize → certificate template type (matches your existing index.php types)
const CERTIFICATE_TEMPLATES = [
    'IDA' => [
        'Design of the Year'          => 'IDA-design-of-the-year-certificate',
        'Emerging Design of the Year' => 'IDA-emerging-design-of-the-year-certificate',
        'Gold'                        => 'IDA-gold-certificate',
        'Silver'                      => 'IDA-silver-certificate',
        'Bronze'                      => 'IDA-Bronze-Certificate',
        'Honorable Mention'           => 'IDA-honorable-mention-certificate',
    ],
    'IPA' => [
        'Photographer of the Year' => 'IPA-photographer-of-the-year',
        '1st Place'                => 'IPA-1st-subcategory-winner',
        '2nd Place'                => 'IPA-2nd-subcategory-winner',
        '3rd Place'                => 'IPA-3rd-subcategory-winner',
        'Jury Top 5'               => 'IPA-jury-top-5',
        'Honorable Mention'        => 'IPA-honorable-mention',
        'Official Selection'       => 'IPA-official-selection',
    ],
    'TIFA' => [
        'Category Winner 1st Place' => 'tifa-category-winner-1st-place',
        'Category Winner 2nd Place' => 'tifa-category-winner-2nd-place',
        'Gold'                      => 'tifa-gold',
        'Silver'                    => 'tifa-silver',
        'Bronze'                    => 'tifa-bronze',
        'Honorable Mention'         => 'tifa-honorable-mention',
    ],
    'BIFA' => [
        'Category Winner 1st Place' => 'bifa-category-winner-1st-place',
        'Category Winner 2nd Place' => 'bifa-category-winner-2nd-place',
        'Gold'                      => 'bifa-gold',
        'Silver'                    => 'bifa-silver',
        'Bronze'                    => 'bifa-bronze',
        'Honorable Mention'         => 'bifa-honorable-mention',
    ],
    'LICC' => [
        'Best In'            => 'licc-best-in',
        'Finalist'           => 'licc-finalist',
        'Shortlist'          => 'licc-shortlist',
        'Official Selection' => 'licc-official-selection',
    ],
    'OPAL' => [
        'Design of the Year' => 'opal-design-of-the-year',
        'Platinum'           => 'opal-platinum',
        'Winner'             => 'opal-winner',
        'Honorable Mention'  => 'opal-honorable-mention',
    ],
    'EPDA' => [
        'Gold'             => 'EPDA',
        'Silver'           => 'EPDA',
        'Bronze'           => 'EPDA',
        'Honorable Mention'=> 'EPDA',
    ],
    'GFA'   => ['Gold' => 'GFA', 'Silver' => 'GFA', 'Bronze' => 'GFA', 'Honorable Mention' => 'GFA'],
    'MIFA'  => ['Gold' => 'MIFA','Silver' => 'MIFA','Bronze' => 'MIFA','Honorable Mention' => 'MIFA'],
    'Top80' => ['Top 80' => 'Top80'],
];

// Opal landscape types (needed for mPDF format)
const OPAL_LANDSCAPE_TYPES = [
    'opal-winner', 'opal-platinum', 'opal-honorable-mention', 'opal-design-of-the-year',
];

// Custom plaque sizes [width mm, height mm]
const PLAQUE_FORMATS = [
    'ida-plaque-small' => [108, 26],
    'ida-plaque-large' => [128, 21],
    'bifa-plaque'      => [70,  15],
    'tifa-plaque'      => [70,  15],
    'opal-plaque'      => [77,  22],
    'ipa-plaque'       => [131, 33],
    'epda-plaque'      => [76,  50],
];
