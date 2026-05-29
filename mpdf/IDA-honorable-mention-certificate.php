<?php
function clean_meta($value) {
    $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $replace = [
        '＂' => '"',
        '＆' => '&',
        '–' => '-',
        '—' => '-',
        '‘' => "'",
        '’' => "'",
        '“' => '"',
        '”' => '"',
        '&amp;' => '&',
        '&#038;' => '&',
        "\xc2\xa0" => ' ',
    ];

    $value = str_replace(array_keys($replace), array_values($replace), $value);
    $value = preg_replace('/[\x{200B}\x{00AD}\x{FEFF}]/u', '', $value);

    return trim($value);
}

$meta_values = [];
foreach ($item_meta_data as $meta) {
    if (!empty($meta['key'])) {
        $meta_values[$meta['key']] = $meta['value'];
    } else {
        $meta_values[] = $meta['value'];
    }
}

$year        = clean_meta($meta_values['Year'] ?? '2025');
$prize       = clean_meta($meta_values['Prize'] ?? 'Winner');
$category    = clean_meta($meta_values['Category'] ?? '');
$company     = clean_meta($meta_values['Organization'] ?? '');
$project     = clean_meta($meta_values['Title'] ?? '');
$designer    = clean_meta($meta_values['Lead Design'] ?? '');
$dedication  = clean_meta($meta_values['Dedication'] ?? '');
$subcategory = clean_meta($meta_values['Sub Category'] ?? '');
$discipline  = clean_meta($meta_values['Discipline'] ?? '');

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$item_id  = isset($_GET['item_id'])  ? intval($_GET['item_id'])  : 0;

$item_product_id = 0;
if ($order_id && $item_id) {
    $order = wc_get_order($order_id);
    if ($order) {
        $item = $order->get_item($item_id);
        if ($item) {
            $item_product_id = $item->get_product_id();
        }
    }
}

$dedication_sub = '';
if (!empty($item_product_id)) {
    $dedication_sub = get_field('dedication_subline', $item_product_id);
}

if (empty($dedication_sub)) {
    $dedication_sub = 'In recognition of outstanding contribution to this project';
}

$e = static function ($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: dejavucondensed;
        }
        .meta-cell {
            font-size: 12pt;
            color: #46484b;
            hyphens: none;
            word-break: normal;
            overflow-wrap: normal;
        }
        .meta-label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div style="width:20cm; height:30cm; border:20px solid #b7c09b;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <?php if ($is_html_preview): ?>
                <table width="100%" cellpadding="0" cellspacing="0" style="border:20px solid #b7c09b; padding:6px;">
                <?php else: ?>
                <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px;">
                <?php endif; ?>
                <tr>
                    <td style="padding:30px;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td width="100%" valign="middle">
                                    <img src="IDA-honorable-mention-certificate/asset/ida_honourable.png" alt="Award Logo" width="510px" height="650px"/>
                                </td>
                            </tr>
                        </table>
                        <table width="100%" height="30" style="padding-bottom:70px;">
                            <tr><td></td></tr>
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-bottom:50px;">
                            <tr>
                                <td style="border:1px solid #cccccc; border-bottom:0px; min-width:100%;"></td>
                            </tr>
                        </table>
                        <table width="100%" height="25">
                            <tr><td></td></tr>
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" autosize="1" style="text-align:left;">
                            <tr>
                                <td width="50%" valign="top" class="meta-cell" style="padding-left:30px; padding-right:30px; padding-bottom:30px;">
                                    <span class="meta-label">AWARD</span><br>
                                    <span>IDA <?php echo $e($year); ?>, <?php echo $e($prize); ?></span>
                                </td>
                                <td width="50%" valign="top" class="meta-cell" style="padding-bottom:30px;">
                                    <span class="meta-label">CATEGORY</span><br>
                                    <span>
                                        <?php
                                        echo $e($discipline);
                                        if (!empty($subcategory)) {
                                            echo ' / ' . $e($subcategory);
                                        }
                                        ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" class="meta-cell" style="padding-left:30px; padding-right:30px; padding-bottom:30px;">
                                    <span class="meta-label">WINNING COMPANY</span><br>
                                    <span><?php echo $e($company); ?></span>
                                </td>
                                <td valign="top" class="meta-cell" style="padding-bottom:30px;">
                                    <span class="meta-label">PROJECT NAME</span><br>
                                    <span><?php echo $e($project); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" class="meta-cell" style="padding-left:30px; padding-right:30px;">
                                    <span class="meta-label">WINNING DESIGNER</span><br>
                                    <span><?php echo $e($designer); ?></span>
                                </td>
                                <td valign="top" class="meta-cell">
                                    <?php if (!empty($dedication)) { ?>
                                    <span class="meta-label">PRESENTED TO</span><br>
                                    <span><?php echo $e($dedication); ?></span><br>
                                    <span style="font-size:9pt;"><?php echo $e($dedication_sub); ?></span>
                                    <?php } ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                </table>
            </td>
        </tr>
    </table>
    </div>
</body>
</html>