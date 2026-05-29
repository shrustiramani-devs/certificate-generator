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
<title>IPA Certificate</title>
<style>
    * { box-sizing: border-box; outline:none } 
    body {
       font-family: dejavucondensed;
    }
    .parent{
        width:100%;
        padding:50px;   
        margin:0 auto;
    }
    @page {
        size: 131mm 33mm;
        margin: 0;
        background:#ffffff;
    }
    html, body, .parent, table {
        width: 131mm;
        height: 33mm;
        margin: 0;
        padding: 0;
        background:#ffffff;
         font-family: dejavucondensed;
    }
    table td{
        hyphens: none;
    }
</style>
</head>
<body>
<div class="parent">
    <div style="width: 131mm; height: 33mm;margin:0 auto; ">
    <table style="width:131mm; height:33mm; border:none; border-spacing: 0px; border-collapse:collapse; overflow: wrap;">
        <tr>
            <td style="height:33mm; font-family: dejavucondensed; padding-top:65px; padding-right:0px; padding-left:60px; text-align: left; font-weight: bold; line-height: 0.01; font-size:26px; width:158px;  background: url('plaquesImages/ipaLogoBig.jpg') no-repeat;
        background-size: content; background-position:left center; background-image-resize: 5;"><?php echo $year; ?></td>
            <td style="height:33mm;text-align:left; padding-left:10px;">
                <h1 style="font-size: 14pt; line-height:1 font-family: dejavucondensed; font-weight: bold; "><?php echo $project; ?></h1>
                <!--<p style="font-size: 11pt; font-family: dejavucondensed;"><?php echo $company; ?>, <?php echo $designer; ?> <br/><?php echo $prize; ?></p>-->
                
                <p style="font-size: 11pt; font-family: dejavucondensed;">
                    <?php if (!empty($company) && !empty($designer)): ?>
                        <?php echo $company; ?>, <?php echo $designer; ?>
                    <?php elseif (!empty($company)): ?>
                        <?php echo $company; ?>
                    <?php elseif (!empty($designer)): ?>
                        <?php echo $designer; ?>
                    <?php endif; ?>
                    <?php if (!empty($prize)): ?><br/><?php echo $prize; ?><?php endif; ?>
                </p>
                <p style="font-size: 11pt; font-family: dejavucondensed; text-align:left;"><?php if (!empty($dedication)): ?>Presented to <?php echo $dedication; ?> <?php endif; ?></p>
        
            </td>
        </tr>
    </table>
    </div>
</div>
</body>
</html>

