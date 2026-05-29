<?php
ob_start();

// Load WordPress
require_once __DIR__ . '/../wp-load.php';

// Check if vendor/autoload.php exists
$autoloadPath = __DIR__ . "/vendor/autoload.php";
if (!file_exists($autoloadPath)) {
    die('mPDF library not installed. Please run: composer install');
}

require $autoloadPath;

// Get the base directory for images
$baseDir = realpath(__DIR__);

// =============================================
// PREVIEW MODE 
// =============================================
$preview_token = isset($_GET['token']) ? sanitize_text_field($_GET['token']) : '';
$preview_mode  = false;
$type          = isset($_GET['type']) ? $_GET['type'] : '';

// If this is a preview request with valid token
if ($preview_token) {
    $preview_data = get_transient('cert_preview_' . $preview_token);
    if ($preview_data) {
        $preview_mode = true;
        
        // Set type from preview data
        $type = $preview_data['type'];
        
        // Build meta data from preview data
        $item_meta_data = [
            ['key' => 'Year',         'value' => $preview_data['year']         ?? date('Y')],
            ['key' => 'Prize',        'value' => $preview_data['prize']        ?? 'Winner'],
            ['key' => 'Category',     'value' => $preview_data['category']     ?? ''],
            ['key' => 'Sub Category',  'value' => $preview_data['subcategory']  ?? ''], 
            ['key' => 'Organization', 'value' => $preview_data['organization'] ?? ''],
            ['key' => 'Title',        'value' => $preview_data['title']        ?? ''],
            ['key' => 'Lead Design',  'value' => $preview_data['receiver']     ?? ''],
            ['key' => 'Dedication',   'value' => $preview_data['dedication']   ?? ''],
            ['key' => 'Discipline', 'value' => $preview_data['discipline'] ?? ''],
        ];
        
        $product_id   = $preview_data['product_id'] ?? 0;
        $order        = null;
        $item         = null;
        $product_name = '';
        
        $template_data = [
            'order'          => $order,
            'item'           => $item,
            'item_meta_data' => $item_meta_data,
            'product_name'   => $product_name,
            'product_id'     => $product_id,
        ];
    } else {
        die('Preview expired or not found. Please try again.');
    }
}

// =============================================
// NORMAL MODE - Only if not preview mode
// =============================================
if (!$preview_mode) {
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $item_id  = isset($_GET['item_id'])  ? intval($_GET['item_id'])  : 0;

    if (!$order_id || !$item_id) {
        die('Missing order_id or item_id parameters');
    }

    if (!class_exists('WooCommerce')) {
        die('WooCommerce is not active');
    }

    $order = wc_get_order($order_id);
    if (!$order) {
        die('Order not found');
    }

    $item = $order->get_item($item_id);
    if (!$item) {
        die('Order item not found');
    }

    // Get item meta data
    $item_meta_data = [];
    $possible_keys = ['plaque_info', '_plaque_info', 'plaque-text', 'plaque', 'custom_text'];
    $plaque_info = '';

    foreach ($possible_keys as $k) {
        $val = $item->get_meta($k, true);
        if ($val) {
            $plaque_info = maybe_serialize($val);
            break;
        }
    }

    if (empty($plaque_info)) {
        $meta_data = $item->get_meta_data();
        $exclude_keys = [
            '_product_id', '_variation_id', '_line_subtotal', '_line_total',
            '_qty', 'Tax class', '_reduced_stock'
        ];
        
        foreach ($meta_data as $md) {
            $k = isset($md->key) ? $md->key : '';
            $v = isset($md->value) ? $md->value : '';
            if (empty($k) && empty($v)) continue;
            if (in_array($k, $exclude_keys, true)) continue;
            
            if ($k === '' && $v) {
                $item_meta_data[] = ['key' => '', 'value' => (string) $v];
            } elseif ($k && $v) {
                $item_meta_data[] = ['key' => $k, 'value' => $v];
            }
        }
    } else {
        $item_meta_data[] = ['key' => 'plaque_info', 'value' => $plaque_info];
    }

    $product_id   = $item->get_product_id();
    $product      = wc_get_product($product_id);
    $product_name = $product ? $product->get_name() : '';
    
    $type = isset($_GET['type']) ? $_GET['type'] : '';

    $template_data = [
        'order'          => $order,
        'item'           => $item,
        'item_meta_data' => $item_meta_data,
        'product_name'   => $product_name,
        'product_id'     => $product_id,
    ];
}

// =============================================
// CHECK IF OPAL CERTIFICATE (NEEDS LANDSCAPE)
// =============================================
// Set globally — used by templates to detect HTML preview vs PDF mode
$is_html_preview = false; // Changed to false since we're doing PDF preview
$is_opal_certificate = false;
$opal_landscape_types = [
    'opal-winner',
    'opal-platinum', 
    'opal-honorable-mention',
    'opal-design-of-the-year'
];

if (in_array($type, $opal_landscape_types)) {
    $is_opal_certificate = true;
}

// For debugging - remove in production
error_log("=== CERTIFICATE DEBUG ===");
error_log("Preview Mode: " . ($preview_mode ? 'YES' : 'NO'));
error_log("Type: " . $type);
error_log("Is Opal Certificate: " . ($is_opal_certificate ? 'YES' : 'NO'));
// Custom plaque sizes [width mm, height mm]
$plaque_formats = [
    'ida-plaque-small'         => [108, 26],
    'ida-plaque-large'         => [128, 21],
    'bifa-plaque'              => [70,  15],
    'tifa-plaque'              => [70,  15],
    'opal-plaque'              => [77,  22],
    'ipa-plaque'               => [131, 33],
    'epda-plaque'              => [76,  50],
];

$is_custom_plaque = isset($plaque_formats[$type]);
$certificate_format       = [200, 300]; // 20cm × 30cm (Portrait)
$opal_certificate_format  = [300, 200]; // 30cm × 20cm (Landscape)


$mpdfConfig = [
    'mode'          => 'utf-8',
    // 'format'        => $is_custom_plaque ? $plaque_formats[$type] : ($is_opal_certificate ? 'A4-L' : 'A4'),
    // 'orientation'   => $is_custom_plaque ? 'P' : ($is_opal_certificate ? 'L' : 'P'),
    'autoScriptToLang' => true,
    'autoLangToFont'   => true,
    'useAdobeCJK'      => true,
    'format'        => $is_custom_plaque
        ? $plaque_formats[$type]
        : ($is_opal_certificate ? $opal_certificate_format : $certificate_format),

    'margin_left'   => 0,
    'margin_right'  => 0,
    'margin_top'    => 0,
    'margin_bottom' => 0,
    'margin_header' => 0,
    'margin_footer' => 0,
    'tempDir'       => __DIR__ . '/tmp',
    'img_dpi'       => 96,
    'fontDir'       => [__DIR__ . '/'],
    'fontdata'      => [
        'helvetica' => [
            'R' => 'Helvetica-Regular.ttf',
            'B' => 'Helvetica-bold.ttf',
        ],
        'helvetica-light' => [
            'R' => 'helvetica-light.ttf',
        ],
        'helveticaoblique' => [
            'R' => 'Helvetica-Light Oblique.ttf',
        ],
        'helveticaneuelightitalic' => [
            'R' => 'HelveticaNeue-LightItalic.ttf',
        ],
        'helveticaoblique2' => [
            'R' => 'Helvetica_Oblique.ttf',
        ],
        'dejavuoblique' => [
            'R' => 'dejavu-sans.oblique.ttf',
        ],
        'dejavucondensed' => [
            'R' => 'DejaVuSansCondensed.ttf',
            'B' => 'dejavu-sans.condensed-bold.ttf',
        ],
        'montserrat' => [
            'R' => 'Montserrat-Regular.ttf',
            'B' => 'Montserrat-Bold.ttf',
        ],
        'montserratlight' => [
            'R' => 'Montserrat-Light.ttf',
        ],
        'montserratthin' => [
            'R' => 'Montserrat-Thin.ttf',
        ],
        'lato' => [
            'R' => 'Lato-Regular.ttf',
            'B' => 'Lato-Bold.ttf',
        ],
        'latolight' => [
            'R' => 'Lato-Light.ttf',
        ],
        'sourcesanspro' => [
            'R' => 'source-sans-pro.regular.ttf',
        ],
        'sourcesansprolight' => [
            'R' => 'source-sans-pro.light.ttf',
        ],
        'notosansitalic' => [
            'R' => 'NotoSans-Italic.ttf',
        ],
        'georgiai' => [
            'R' => 'georgiai.ttf',
        ],
        'avenirnext' => [
            'R' => 'avenir-next-regular.ttf',
            'B' => 'avenir-next-bold.ttf',
        ],
    ],
];

// Set default font
if (str_contains($type, 'EPDA')) {
    $mpdfConfig['default_font'] = 'helveticabold';
} elseif (str_contains($type, 'IDA')) {
    $mpdfConfig['default_font'] = 'dejavucondensedbold';
} elseif (str_contains($type, 'IPA')) {
    $mpdfConfig['default_font'] = 'latoRegular';
} else {
    $mpdfConfig['default_font'] = 'helveticabold';
}

// Create tmp directory if it doesn't exist
if (!file_exists($mpdfConfig['tempDir'])) {
    mkdir($mpdfConfig['tempDir'], 0755, true);
}

// Create mPDF instance
$mpdf = new \Mpdf\Mpdf($mpdfConfig);
$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont   = true;
$mpdf->useAdobeCJK      = true;
$mpdf->SHYlang     = '';
$mpdf->SHYleftmin  = 999;
$mpdf->SHYrightmin = 999; 


// =============================================
// RENDER TEMPLATE
// =============================================
ob_start();
extract($template_data);

// Include the correct template
if ($type === 'EPDA') { include __DIR__ . '/EPDA.php'; }
elseif ($type === 'IDA-silver') { include __DIR__ . '/IDA-silver.php'; }
elseif ($type === 'IDA-bronze') { include __DIR__ . '/IDA-bronze.php'; }
elseif ($type === 'IDA-gold') { include __DIR__ . '/IDA-gold.php'; }
elseif ($type === 'IDA-hm') { include __DIR__ . '/IDA-hm.php'; }
elseif ($type === 'IPA') { include __DIR__ . '/IPA.php'; }
elseif ($type === 'Top80') { include __DIR__ . '/Top80.php'; }
elseif ($type === 'GFA') { include __DIR__ . '/GFA.php'; }
elseif ($type === 'MIFA') { include __DIR__ . '/MIFA.php'; }
elseif ($type === 'TIFA') { include __DIR__ . '/TIFA.php'; }
elseif ($type === 'LICC') { include __DIR__ . '/LICC.php'; }
elseif ($type === 'OPAL') { include __DIR__ . '/OPAL.php'; }
elseif ($type === 'IDA-Bronze-Certificate') { include __DIR__ . '/IDA-bronze-certificate.php'; }
elseif ($type === 'IDA-design-of-the-year-certificate') { include __DIR__ . '/IDA-design-of-the-year-certificate.php'; }
elseif ($type === 'IDA-emerging-design-of-the-year-certificate') { include __DIR__ . '/IDA-emerging-design-of-the-year-certificate.php'; }
elseif ($type === 'IDA-gold-certificate') { include __DIR__ . '/IDA-gold-certificate.php'; }
elseif ($type === 'IDA-honorable-mention-certificate') { include __DIR__ . '/IDA-honorable-mention-certificate.php'; }
elseif ($type === 'IDA-silver-certificate') { include __DIR__ . '/IDA-silver-certificate.php'; }
elseif ($type === 'IPA-1st-subcategory-winner') { include __DIR__ . '/IPA-1st-subcategory-winner.php'; }
elseif ($type === 'IPA-2nd-subcategory-winner') { include __DIR__ . '/IPA-2nd-subcategory-winner.php'; }
elseif ($type === 'IPA-3rd-subcategory-winner') { include __DIR__ . '/IPA-3rd-subcategory-winner.php'; }
elseif ($type === 'IPA-honorable-mention') { include __DIR__ . '/IPA-honorable-mention.php'; }
elseif ($type === 'IPA-jury-top-5') { include __DIR__ . '/IPA-jury-top-5.php'; }
elseif ($type === 'IPA-official-selection') { include __DIR__ . '/IPA-official-selection.php'; }
elseif ($type === 'IPA-photographer-of-the-year') { include __DIR__ . '/IPA-photographer-of-the-year.php'; }
elseif ($type === 'opal-winner') { include __DIR__ . '/opal-winner.php'; }
elseif ($type === 'opal-platinum') { include __DIR__ . '/opal-platinum.php'; }
elseif ($type === 'opal-honorable-mention') { include __DIR__ . '/opal-honorable-mention.php'; }
elseif ($type === 'opal-design-of-the-year') { include __DIR__ . '/opal-design-of-the-year.php'; }
elseif ($type === 'tifa-honorable-mention') { include __DIR__ . '/tifa-honorable-mention.php'; }
elseif ($type === 'tifa-bronze') { include __DIR__ . '/tifa-bronze.php'; }
elseif ($type === 'tifa-silver') { include __DIR__ . '/tifa-silver.php'; }
elseif ($type === 'tifa-gold') { include __DIR__ . '/tifa-gold.php'; }
elseif ($type === 'tifa-category-winner-1st-place') { include __DIR__ . '/tifa-category-winner-1st-place.php'; }
elseif ($type === 'tifa-category-winner-2nd-place') { include __DIR__ . '/tifa-category-winner-2nd-place.php'; }
elseif ($type === 'bifa-honorable-mention') { include __DIR__ . '/bifa-honorable-mention.php'; }
elseif ($type === 'bifa-bronze') { include __DIR__ . '/bifa-bronze.php'; }
elseif ($type === 'bifa-silver') { include __DIR__ . '/bifa-silver.php'; }
elseif ($type === 'bifa-gold') { include __DIR__ . '/bifa-gold.php'; }
elseif ($type === 'bifa-category-winner-1st-place') { include __DIR__ . '/bifa-category-winner-1st-place.php'; }
elseif ($type === 'bifa-category-winner-2nd-place') { include __DIR__ . '/bifa-category-winner-2nd-place.php'; }
elseif ($type === 'licc-finalist') { include __DIR__ . '/licc-finalist.php'; }
elseif ($type === 'licc-best-in') { include __DIR__ . '/licc-best-in.php'; }
elseif ($type === 'licc-shortlist') { include __DIR__ . '/licc-shortlist.php'; }
elseif ($type === 'licc-official-selection') { include __DIR__ . '/licc-official-selection.php'; }
elseif ($type === 'epda-plaque') { include __DIR__ . '/epda-plaque.php'; }
elseif ($type === 'ida-plaque-small') { include __DIR__ . '/ida-plaque-small.php'; }
elseif ($type === 'ida-plaque-large') { include __DIR__ . '/ida-plaque-large.php'; }
elseif ($type === 'opal-plaque') { include __DIR__ . '/opal-plaque.php'; }
elseif ($type === 'ipa-plaque') { include __DIR__ . '/ipa-plaque.php'; }
elseif ($type === 'bifa-plaque') { include __DIR__ . '/bifa-plaque.php'; }
elseif ($type === 'tifa-plaque') { include __DIR__ . '/tifa-plaque.php'; }
elseif ($type === 'lucie-plaque') { include __DIR__ . '/lucie-plaque.php'; }

$html = ob_get_clean();

// =============================================
// ADD PREVIEW WATERMARK TO PDF (if preview mode)
// =============================================
if ($preview_mode) {
    // Add watermark to HTML before PDF generation
    // $watermark_html = '<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg); 
    //                     font-size: 60px; color: rgba(255, 0, 0, 0.15); white-space: nowrap; 
    //                     font-weight: bold; z-index: 99999; pointer-events: none; 
    //                     font-family: Arial, sans-serif; letter-spacing: 5px;">
    //                     PREVIEW ONLY
    //                   </div>';
    

    //$html = str_ireplace('</body>', $watermark_html . '</body>', $html);

    // Use mPDF built-in watermark - most reliable method
    $mpdf->SetWatermarkText('PREVIEW ONLY');
    $mpdf->watermark_font   = 'helvetica';
    $mpdf->watermarkTextAlpha = 0.08;  // 0.05=very light, 0.15=darker
    $mpdf->showWatermarkText = true;

}

// =============================================
// OUTPUT
// =============================================

// =============================================
// BUILD FILENAME (used by both preview + normal)
// =============================================
$entry_id_val = '';
$prize_val    = '';
foreach ($item_meta_data as $meta) {
    $key_lower = strtolower($meta['key'] ?? '');
    if (in_array($key_lower, ['entry id', 'entry_id', 'entryid'])) {
        $entry_id_val = $meta['value'];
    }
    if ($key_lower === 'prize') {
        $prize_val = $meta['value'];
    }
}

$product_category = '';
if (!empty($product_id)) {
    $terms = wp_get_post_terms($product_id, 'product_cat', ['orderby' => 'parent', 'order' => 'ASC']);
    if (!is_wp_error($terms) && !empty($terms)) {
        $exclude_cats = ['uncategorized', 'certificates', 'trophies', 'plaques'];
        foreach ($terms as $term) {
            $slug = strtolower($term->slug);
            if (!in_array($slug, $exclude_cats)) {
                $product_category = strtoupper($term->name);
                if (in_array($slug, ['ida','ipa','opal','epda','tifa','bifa','licc','gfa','mifa','top80','lucie'])) {
                    break;
                }
            }
        }
    }
}

if (empty($product_category)) {
    if      (str_starts_with($type, 'IDA'))   $product_category = 'IDA';
    elseif  (str_starts_with($type, 'IPA'))   $product_category = 'IPA';
    elseif  (str_starts_with($type, 'opal'))  $product_category = 'OPAL';
    elseif  (str_starts_with($type, 'EPDA'))  $product_category = 'EPDA';
    elseif  (str_starts_with($type, 'tifa'))  $product_category = 'TIFA';
    elseif  (str_starts_with($type, 'bifa'))  $product_category = 'BIFA';
    elseif  (str_starts_with($type, 'licc'))  $product_category = 'LICC';
    elseif  (str_starts_with($type, 'Top80')) $product_category = 'TOP80';
    elseif  (str_starts_with($type, 'GFA'))   $product_category = 'GFA';
    elseif  (str_starts_with($type, 'MIFA'))  $product_category = 'MIFA';
    else    $product_category = strtoupper($type);
}

if (!function_exists('sanitize_filename_part')) {
    function sanitize_filename_part($str) {
        $str = preg_replace('/[^a-zA-Z0-9\-_]/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }
}




// Check if this is a preview request - generate PDF instead of HTML
if ($preview_token) {
    // PDF preview mode
    $photoawards_types = [
        'IPA-1st-subcategory-winner',
        'IPA-2nd-subcategory-winner',
        'IPA-3rd-subcategory-winner',
        'IPA-honorable-mention',
        'IPA-official-selection',
        'IPA-photographer-of-the-year',
        'IPA'
    ];

    if (in_array($type, $photoawards_types)) {
        $footerHTML = '
        <table class="body" width="100%" style="padding-bottom:30px;">
            <tr>
                <td align="center" style="font-size:11px; color:#7a7a7a; font-weight: bold;">
                    PHOTOAWARDS.COM
                </td>
            </tr>
        </table>';
        $mpdf->SetHTMLFooter($footerHTML);
    }

    try {
        $mpdf->WriteHTML($html);
        
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        
        // Output PDF with preview indicator in filename
        // $filename = 'Certificate_Preview_' . $preview_token . '.pdf';
        // $mpdf->Output($filename, 'I');
            $parts = array_filter([
        'PREVIEW',
        date('Ymd'),
        sanitize_filename_part($product_category),
        sanitize_filename_part($entry_id_val),
        sanitize_filename_part($prize_val),
        sanitize_filename_part($type),
    ]);
    $filename = implode('-', $parts) . '.pdf';
    $mpdf->Output($filename, 'I');
    
        exit;
    } catch (Exception $e) {
        die('Error generating preview PDF: ' . $e->getMessage());
    }
} 
// Normal PDF generation (non-preview)
else {
    $photoawards_types = [
        'IPA-1st-subcategory-winner',
        'IPA-2nd-subcategory-winner',
        'IPA-3rd-subcategory-winner',
        'IPA-honorable-mention',
        'IPA-official-selection',
        'IPA-photographer-of-the-year',
        'IPA'
    ];

    if (in_array($type, $photoawards_types)) {
        $footerHTML = '
        <table class="body" width="100%" style="padding-bottom:30px;">
            <tr>
                <td align="center" style="font-size:11px; color:#7a7a7a; font-weight: bold;">
                    PHOTOAWARDS.COM
                </td>
            </tr>
        </table>';
        $mpdf->SetHTMLFooter($footerHTML);
    }

    try {
        $mpdf->WriteHTML($html);
        
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        
        //$mpdf->Output('Award_Certificate.pdf', 'I');
        // Extract entry_id from meta data
    $parts = array_filter([
        date('Ymd'),
        sanitize_filename_part($product_category),
        sanitize_filename_part($order ? $order->get_order_number() : '0'),
        sanitize_filename_part($entry_id_val),
        sanitize_filename_part($prize_val),
        sanitize_filename_part($type),
    ]);
    $filename = implode('-', $parts) . '.pdf';
    $mpdf->Output($filename, 'I');
    } catch (Exception $e) {
        die('Error generating PDF: ' . $e->getMessage());
    }
}

// Debug logging
if (isset($_GET['debug']) || isset($_GET['token'])) {
    error_log("=== CERTIFICATE DEBUG ===");
    error_log("GET params: " . print_r($_GET, true));
    
    if (isset($_GET['token'])) {
        $token = sanitize_text_field($_GET['token']);
        $preview_data = get_transient('cert_preview_' . $token);
        error_log("Preview data for token {$token}: " . print_r($preview_data, true));
    }
}
?>
