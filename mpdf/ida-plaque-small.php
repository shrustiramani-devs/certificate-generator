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

$e = static function ($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IDA Small Certificate</title>
<style>
    * { box-sizing: border-box; outline: none; }
    body {
        font-family: dejavucondensed;
    }
    @page {
        size: 108mm 26mm;
        margin: 0;
        background: #ffffff;
    }

    html, body, .parent, table {
        width: 108mm;
        height: 26mm;
        margin: 0;
        padding: 0;
        background: #ffffff;
        font-family: dejavucondensed;
    }

    table.plaque {
        width: 108mm;
        height: 26mm;
        border: 0;
        background: #ffffff url('plaquesImages/IDA-Plaque-trophies.png') no-repeat left top;
        background-size: 108mm 26mm;
        background-image-resize: 3;
    }

    td.left {
        padding-top: 60px;
        text-align: left;
        padding-left: 20px;
        font-weight: bold;
        line-height: 1;
        font-size: 32px;
        width: 115px;
        height: 26mm;
        vertical-align: top;
    }

    td.right {
        text-align: left;
        padding-left: 15px;
        padding-right: 15px;
        height: 26mm;
        vertical-align: middle;
        hyphens: none;
        word-break: normal;
        overflow-wrap: normal;
    }

    .project-title {
        font-size: 14px;
        font-weight: bold;
    }

    .meta-line {
        font-size: 9px;
        line-height: 1.25;
    }
</style>
</head>
<body>
<div class="parent">
    <table class="plaque" autosize="1" style="width:108mm; height:26mm;">
        <tr>
            <td class="left">
                <?php echo $e($year); ?>
            </td>
            <td class="right">
                <span class="project-title"><?php echo $e($project); ?></span><br>
                <span class="meta-line"><?php echo $e($company); ?></span><br>
                <span class="meta-line"><?php echo $e($designer); ?></span><br>
                <span class="meta-line">
                    <?php
                    echo $e($prize . ' in ' . $discipline);
                    if (!empty($subcategory)) {
                        echo ' / ' . $e($subcategory);
                    }
                    ?>
                </span>
                <?php if (!empty($dedication)): ?><br>
                <span class="meta-line">Presented to <?php echo $e($dedication); ?></span>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>
</body>
</html>