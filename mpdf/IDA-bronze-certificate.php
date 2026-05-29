<?php
// Clean function to decode all HTML entities and special characters
function clean_meta($value) {

    if (is_array($value)) {
        return '';
    }

    $value = (string)$value;

    $value = html_entity_decode(
        $value,
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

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
        '&#038;' => '&'
    ];

    $value = str_replace(
        array_keys($replace),
        array_values($replace),
        $value
    );

    return trim($value);
}
// Extract meta data values for easy access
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

// Get product ID from order item using URL params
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

// Get dedication_subline from product ACF field
$dedication_sub = '';
if (!empty($item_product_id)) {
    $dedication_sub = get_field('dedication_subline', $item_product_id);
}

// Fallback to static text if ACF field is empty
if (empty($dedication_sub)) {
    $dedication_sub = 'In recognition of outstanding contribution to this project';
}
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
    </style>
</head>
<body>
    <div style="width:20cm; height:30cm;border:20px solid #E37E6C;">
        <?php
            // echo '<table border="1" cellpadding="8" style="border-collapse:collapse; margin:10px 0; background:#fffbe6;">';
            // echo '<tr style="background:#ffd700;"><th>Key</th><th>Value</th></tr>';
            // foreach ($meta_values as $key => $value) {
            //     echo '<tr><td><strong>' . htmlspecialchars($key) . '</strong></td><td>' . htmlspecialchars(print_r($value, true)) . '</td></tr>';
            // }
            // echo '</table>'; 
        ?>
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td align="center">
                 <!--<table width="100%" cellpadding="0" cellspacing="0" style="border:20px solid #E37E6C; padding:30px;">-->
                    <?php if ($is_html_preview): ?>
                    <table width="100%" cellpadding="0" cellspacing="0" style="border:20px solid #E37E6C; padding:6px;">
                    <?php else: ?>
                    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px;">
                    <?php endif; ?>
                    <tr>
                       <td style="padding:30px;">
                          <table width="100%" cellpadding="0" cellspacing="0">
                             <tr>
                                <td width="100%" valign="middle">
                                   <img src="IDA-bronze-certificate/asset/ida_bronze.png" alt="Award Logo" width="510px" height="650px"/>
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
                          <table width="100%" cellpadding="0" cellspacing="0" style="text-align:left;">
                             <tr>
                                <td width="50%" valign="top" style="padding-left:30px; padding-right:30px; padding-bottom:30px;">
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">AWARD</div>
                                   <div style="font-size:12pt; color:#46484b;">IDA <?php echo htmlspecialchars($year); ?>, <?php echo htmlspecialchars($prize); ?></div>
                                </td>
                                <td width="50%" valign="top" style="padding-bottom:30px;">
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">CATEGORY</div>
                                   <!--<div style="font-size:12pt; color:#46484b;"><?php echo htmlspecialchars($category); ?></div>-->
                                   <!-- <div style="font-size:12pt; color:#46484b; "><?php echo htmlspecialchars($category); ?> / <?php echo htmlspecialchars($subcategory); ?></div> -->
                                    <div style="font-size:12pt; color:#46484b;">
                                       <?php 
                                          echo htmlspecialchars($discipline);

                                          if (!empty($subcategory)) {
                                                echo ' / ' . htmlspecialchars($subcategory);
                                          }
                                       ?>
                                    </div>
                                </td>
                             </tr>
                             <tr>
                                <td valign="top" style="padding-left:30px; padding-right:30px; padding-bottom:30px;">
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">WINNING COMPANY</div>
                                   <div style="font-size:12pt; color:#46484b;"><?php echo $company; ?></div>
                                </td>
                                <td valign="top" style="padding-bottom:30px;">
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">PROJECT NAME</div>
                                   <div style="font-size:12pt; color:#46484b;"><?php echo htmlspecialchars($project); ?></div>
                                </td>
                             </tr>
                             <tr>
                                <td valign="top" style="padding-left:30px; padding-right:30px;">
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">WINNING DESIGNER</div>
                                   <div style="font-size:12pt; color:#46484b;"><?php echo htmlspecialchars($designer); ?></div>
                                </td>
    
                                <td valign="top">
                                   <?php if (!empty($dedication)) { ?>
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">PRESENTED TO</div>
                                   <div style="font-size:12pt; color:#46484b;"><?php echo htmlspecialchars($dedication); ?></div>
                                   <!--<div style="font-size:9pt; color:#46484b; margin-top:4px;">{{DEDICATION_SUB}}</div>-->
                                   <div style="font-size:9pt; color:#46484b; margin-top:4px;"><?php echo htmlspecialchars($dedication_sub); ?></div>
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