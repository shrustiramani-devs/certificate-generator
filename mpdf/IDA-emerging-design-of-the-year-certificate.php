<?php
// Clean function to decode all HTML entities and special characters
function clean_meta($value) {
    $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Normalize special/full-width characters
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

    $value = str_replace(array_keys($replace), array_values($replace), $value);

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
    <div style="width:20cm; height:30cm;border:20px solid #c19359;">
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
                 <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px;">
                    <tr>
                       <td style="padding:30px;">
                          <table width="100%" cellpadding="0" cellspacing="0">
                             <tr>
                                <td width="100%" valign="middle">
                                   <img src="IDA-design-of-the-year-certificate/asset/ida_gold.png" alt="Award Logo" width="510px" height="650px"/>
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
                          <table width="100%" cellpadding="0" cellspacing="0" style=" text-align:center;">
                             <tr>
                                <td valign="top" style="padding-left:30px; padding-right:30px; padding-bottom:50px;">
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;">IDA <?php echo htmlspecialchars($year); ?></div>
                                   <div style="font-size:12pt; color:#46484b; font-weight:bold;"><?php //echo htmlspecialchars($category); ?> EMERGING ARCHITECTURAL DESIGN OF THE YEAR</div>
                                </td>
                             </tr>
                          </table>
                          <table width="100%" cellpadding="0" cellspacing="0" style=" text-align:center; padding-bottom:10px;">
                             <tr>
                                <td valign="top" style="width:33.3%; padding-left:30px; padding-bottom:30px; text-align:center;">
                                    <div style="font-size:10pt; color:#46484b; font-weight:bold;">WINNING DESIGNER</div>
                                    <div style="font-size:10pt; color:#46484b;"><?php echo htmlspecialchars($designer); ?></div>
                                </td>
                                <td valign="top" style="width:33.3%; padding-left:30px; padding-bottom:30px; text-align:center;">
                                   <div style="font-size:10pt; color:#46484b; font-weight:bold;">CATEGORY</div>
                                   <div style="font-size:10pt; color:#46484b;"><?php echo htmlspecialchars($category); ?></div>
                                </td>
                                <td valign="top" style="width:33.3%; padding-left:30px; padding-bottom:50px; text-align:center;">
                                   <div style="font-size:10pt; color:#46484b; font-weight:bold;">PROJECT NAME</div>
                                   <div style="font-size:10pt; color:#46484b;"><?php echo htmlspecialchars($project); ?></div>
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