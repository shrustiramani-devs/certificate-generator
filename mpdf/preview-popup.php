<?php
/**
 * Certificate Preview Popup
 * Reads data from WP transient, mimics index.php HTML output
 */

require_once __DIR__ . '/../wp-load.php';

$token = isset($_GET['token']) ? sanitize_text_field($_GET['token']) : '';
if (empty($token)) {
    die('Invalid preview request.');
}

$data = get_transient('cert_preview_' . $token);
if (!$data) {
    die('Preview expired or not found. Please try again.');
}

$type       = $data['type'];
$product_id = $data['product_id'] ?? 0;

$item_meta_data = [
    ['key' => 'Year',         'value' => $data['year']         ?? date('Y')],
    ['key' => 'Prize',        'value' => $data['prize']        ?? 'Winner'],
    ['key' => 'Category',     'value' => $data['category']     ?? ''],
    ['key' => 'Organization', 'value' => $data['organization'] ?? ''],
    ['key' => 'Title',        'value' => $data['title']        ?? ''],
    ['key' => 'Lead Design',  'value' => $data['receiver']     ?? ''],
    ['key' => 'Dedication',   'value' => $data['dedication']   ?? ''],
];

$order        = null;
$item         = null;
$product_name = '';

ob_start();

if ($type === 'EPDA')                              { include __DIR__ . '/EPDA.php'; }
elseif ($type === 'IDA-silver')                    { include __DIR__ . '/IDA-silver.php'; }
elseif ($type === 'IDA-bronze')                    { include __DIR__ . '/IDA-bronze.php'; }
elseif ($type === 'IDA-gold')                      { include __DIR__ . '/IDA-gold.php'; }
elseif ($type === 'IDA-hm')                        { include __DIR__ . '/IDA-hm.php'; }
elseif ($type === 'IPA')                           { include __DIR__ . '/IPA.php'; }
elseif ($type === 'Top80')                         { include __DIR__ . '/Top80.php'; }
elseif ($type === 'GFA')                           { include __DIR__ . '/GFA.php'; }
elseif ($type === 'MIFA')                          { include __DIR__ . '/MIFA.php'; }
elseif ($type === 'TIFA')                          { include __DIR__ . '/TIFA.php'; }
elseif ($type === 'LICC')                          { include __DIR__ . '/LICC.php'; }
elseif ($type === 'OPAL')                          { include __DIR__ . '/OPAL.php'; }
elseif ($type === 'IDA-Bronze-Certificate')        { include __DIR__ . '/IDA-bronze-certificate.php'; }
elseif ($type === 'IDA-design-of-the-year-certificate')  { include __DIR__ . '/IDA-design-of-the-year-certificate.php'; }
elseif ($type === 'IDA-gold-certificate')          { include __DIR__ . '/IDA-gold-certificate.php'; }
elseif ($type === 'IDA-honorable-mention-certificate')   { include __DIR__ . '/IDA-honorable-mention-certificate.php'; }
elseif ($type === 'IDA-silver-certificate')        { include __DIR__ . '/IDA-silver-certificate.php'; }
elseif ($type === 'IPA-1st-subcategory-winner')    { include __DIR__ . '/IPA-1st-subcategory-winner.php'; }
elseif ($type === 'IPA-2nd-subcategory-winner')    { include __DIR__ . '/IPA-2nd-subcategory-winner.php'; }
elseif ($type === 'IPA-3rd-subcategory-winner')    { include __DIR__ . '/IPA-3rd-subcategory-winner.php'; }
elseif ($type === 'IPA-honorable-mention')         { include __DIR__ . '/IPA-honorable-mention.php'; }
elseif ($type === 'IPA-jury-top-5')                { include __DIR__ . '/IPA-jury-top-5.php'; }
elseif ($type === 'IPA-official-selection')        { include __DIR__ . '/IPA-official-selection.php'; }
elseif ($type === 'IPA-photographer-of-the-year')  { include __DIR__ . '/IPA-photographer-of-the-year.php'; }
elseif ($type === 'opal-winner')                   { include __DIR__ . '/opal-winner.php'; }
elseif ($type === 'opal-platinum')                 { include __DIR__ . '/opal-platinum.php'; }
elseif ($type === 'opal-honorable-mention')        { include __DIR__ . '/opal-honorable-mention.php'; }
elseif ($type === 'epda-plaque')                   { include __DIR__ . '/epda-plaque.php'; }
elseif ($type === 'ida-plaque-small')              { include __DIR__ . '/ida-plaque-small.php'; }
elseif ($type === 'ida-plaque-large')              { include __DIR__ . '/ida-plaque-large.php'; }
elseif ($type === 'opal-plaque')                   { include __DIR__ . '/opal-plaque.php'; }
elseif ($type === 'ipa-plaque')                    { include __DIR__ . '/ipa-plaque.php'; }
else {
    $tpl = __DIR__ . '/' . $type . '.php';
    if (file_exists($tpl)) {
        include $tpl;
    } else {
        ob_end_clean();
        die('Template not found: ' . htmlspecialchars($type));
    }
}

$html = ob_get_clean();

// ─────────────────────────────────────────────────────────────────────────────
// KEY FIX: Rewrite all relative asset paths to absolute URLs so the browser
// can load images/fonts/CSS that the certificate templates reference by
// relative path (designed for mPDF's filesystem access, not browser HTTP).
// ─────────────────────────────────────────────────────────────────────────────
function rewrite_paths_for_browser($html, $base_url) {
    // Ensure base_url has no trailing slash
    $base_url = rtrim($base_url, '/');

    // 1. src="..." and src='...'  (images)
    $html = preg_replace_callback(
        '/\bsrc=(["\'])(?!https?:\/\/|\/\/|data:)([^"\']+)\1/i',
        function ($m) use ($base_url) {
            $path = ltrim($m[2], './');  // strip leading ./ so it doesn't double-slash
            return 'src=' . $m[1] . $base_url . '/' . $path . $m[1];
        },
        $html
    );

    // 2. href="..." for <link rel="stylesheet"> (skip anchor # links)
    $html = preg_replace_callback(
        '/\bhref=(["\'])(?!https?:\/\/|\/\/|#)([^"\']+\.css[^"\']*)\1/i',
        function ($m) use ($base_url) {
            $path = ltrim($m[2], './');
            return 'href=' . $m[1] . $base_url . '/' . $path . $m[1];
        },
        $html
    );

    // 3. CSS url(...) — background-image, @font-face src, etc.
    //    Handles: url('path'), url("path"), url(path)  — skips http/data/# already-absolute
    $html = preg_replace_callback(
        '/url\((["\']?)(?!https?:\/\/|\/\/|data:|#)([^"\')\s]+)\1\)/i',
        function ($m) use ($base_url) {
            $quote = $m[1];
            $path  = ltrim($m[2], './');
            return 'url(' . $quote . $base_url . '/' . $path . $quote . ')';
        },
        $html
    );

    return $html;
}

// The URL that maps to the /mpdf/ directory on this server
$mpdf_base_url = get_site_url() . '/mpdf';

$html = rewrite_paths_for_browser($html, $mpdf_base_url);

// ─────────────────────────────────────────────────────────────────────────────
// Inject preview CSS + watermark
// ─────────────────────────────────────────────────────────────────────────────
$preview_css = '
<style>
    *, *::before, *::after {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    html, body {
        width: 794px !important;
        height: 1123px !important;
        max-height: 1123px !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        background: #fff;
    }
    #cert-preview-watermark {
        position: fixed;
        top: 50%; left: 50%;
        transform: rotate(-45deg) translate(-50%, -50%);
        font-size: 90px;
        color: rgba(200,0,0,0.07);
        white-space: nowrap;
        font-weight: bold;
        pointer-events: none;
        z-index: 99999;
        font-family: Arial, sans-serif;
        letter-spacing: 5px;
    }
    @media print {
        @page { size: A4 portrait; margin: 0; }
        html, body {
            width: 210mm !important;
            height: 297mm !important;
            overflow: hidden !important;
        }
        #cert-preview-watermark { display: none !important; }
    }
</style>';

$watermark_div = '<div id="cert-preview-watermark">PREVIEW ONLYyy</div>';

if (stripos($html, '</head>') !== false) {
    $html = str_ireplace('</head>', $preview_css . '</head>', $html);
} else {
    $html = $preview_css . $html;
}

if (stripos($html, '<body') !== false) {
    $html = preg_replace('/(<body[^>]*>)/i', '$1' . $watermark_div, $html);
} else {
    $html = $watermark_div . $html;
}

header('Content-Type: text/html; charset=utf-8');
echo $html;