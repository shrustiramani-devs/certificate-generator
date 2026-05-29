<?php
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TIFA Certificate</title>
<style>
    * { box-sizing: border-box; outline:none } 
    body {
       font-family: dejavucondensed;
    }
    @page {
        size: 70mm 15mm;
        margin: 0;
        background:#ffffff;
    }
    html, body, .parent, table {
        width: 70mm;
        height: 15mm;
        margin: 0;
        padding: 0;
        background:#ffffff;
         font-family: dejavucondensed;
    }
    /*.parent{*/
    /*    width:100%;*/
    /*    padding:50px;   */
    /*    margin:0 auto;*/
    /*}*/
    table {
        width: 70mm;
        height: 15mm;
        border: 0px;
        overflow: wrap;
    }
    .left {
        padding-top:40px;
        text-align: left;
        font-weight: bold;
        line-height: 0.01;
        font-size:13px;
        width:18.89mm;
        height: 15mm;
        padding-left:27px;
        background: url('plaquesImages/tifaLogo.jpg') no-repeat;
        background-size: 18.89mm 15mm;
        background-position:left top;
        background-image-resize:6;
    }
    .right {
        width:51.11mm;
        text-align:center;
        padding-left:7px;
        padding-right:7px;
        height: 15mm;
        hyphens: none;
    }
</style>
</head>
<body>
<div class="parent">
    <table style="width: 70mm; height: 15mm;">
      <tr>
        <td class="left">
          <?php echo $year; ?>
        </td>
        <td class="right" style="line-height:1.3;">
            <h1 style="font-size: 9px;"><?php echo $project; ?></h1>
            <p style="font-size: 8px;"><?php echo $designer; ?> <br/><?php echo $prize; ?> in <?php echo $category; ?></p>
            <!--<p style="font-size: 8px; text-align:left;">presented to xxxxxxxx </p>-->
            <p style="font-size: 8px;"><?php if (!empty($dedication)): ?>Presented to <?php echo $dedication; ?><?php endif; ?>
        </td>
      </tr>
    </table>
</div>
</body>
</html>