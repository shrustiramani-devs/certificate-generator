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
$discipline  = clean_meta($meta_values['Discipline'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>OPAL Plaque</title>
<style>
    * { box-sizing: border-box; outline:none } 
    body {
       font-family: sourcesanspro;
    }
    @page {
        size: 77mm 22mm;
        margin: 0;
        background:#ffffff;
    }
    
    .sourceRegular {
        font-family: sourcesanspro;
    }
    
    .sourceLight {
        font-family: sourcesansprolight;
    }
    .parent{
        width:100%;
        padding:50px;   
        margin:0 auto;
    }
    table {
        border: 0px;
        text-align:center;
    }
    html, body, .parent, table {
        width: 77mm;
        height: 22mm;
        margin: 0;
        padding: 0;
        background:#ffffff;
         font-family: sourcesanspro;
    }
    table td{
        text-transform: uppercase;
    }
</style>
</head>
<body>
    <?php
        // echo '<table border="1" cellpadding="8" style="border-collapse:collapse; margin:10px 0; background:#fffbe6;">';
        // echo '<tr style="background:#ffd700;"><th>Key</th><th>Value</th></tr>';
        // foreach ($meta_values as $key => $value) {
        //     echo '<tr><td><strong>' . htmlspecialchars($key) . '</strong></td><td>' . htmlspecialchars(print_r($value, true)) . '</td></tr>';
        // }
        // echo '</table>'; 
    ?>
<div class="parent">
    <div >
        <table style="width: 77mm; height: 22mm; ">
          <tr>
            <td style="width: 77mm; height: 22mm;">
                <p style="font-size: 10px;"><?php echo $year; ?> opal award <?php echo $prize; ?></p>
                <!-- <p style="font-size: 10px;"><?php echo $category; ?>, <?php echo $subcategory; ?></p> -->
                 <p style="font-size: 10px;">
                    <?php 
                        echo $category;

                        if (!empty($subcategory)) {
                            echo ', ' . $subcategory;
                        }
                    ?>
                </p>
                <h2 style="font-size: 13px;"><?php echo $project; ?></h2>
                <p style="font-size: 10px;">
                    <?php if (!empty($company) && !empty($designer)): ?>
                        <?php echo $company; ?> / <?php echo $designer; ?>
                    <?php elseif (!empty($company)): ?>
                        <?php echo $company; ?>
                    <?php elseif (!empty($designer)): ?>
                        <?php echo $designer; ?>
                    <?php endif; ?>
                </p>
                <!--<p style="font-size: 10px;"><?php //echo $company; ?> / <?php //echo $designer; ?></p>-->
                <!--<p style="font-size: 10px; text-align:left;">presented to xxxxxxxx </p>-->
                <p style="font-size: 10px;"><?php if (!empty($dedication)): ?> Presented to <?php echo $dedication; ?> <?php endif; ?></p>
            </td>
          </tr>
        </table>
    </div>
</div>
</body>
</html>