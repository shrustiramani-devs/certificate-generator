<?php
function clean_meta($value) {
    $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $value = str_replace(['＆', '&amp;', '&#038;', '&'], '&', $value);
    return $value;
}
$meta_values = [];
foreach ($item_meta_data as $meta) {
    if (!empty($meta['key'])) {
        $meta_values[$meta['key']] = $meta['value'];
    } else {
        $meta_values[] = $meta['value'];
    }
}

$year       = $meta_values['Year']         ?? '2022';
$prize      = $meta_values['Prize']        ?? 'Winner';
$category   = $meta_values['Category']     ?? '';
//$company    = $meta_values['Organization'] ?? '';
$company    = clean_meta($meta_values['Organization'] ?? '');
//$project    = $meta_values['Title']        ?? '';
$project     = clean_meta($meta_values['Title'] ?? '');
$designer   = $meta_values['Lead Design']  ?? '';
$dedication = $meta_values['Dedication']   ?? '';
$subcategory = $meta_values['Sub Category']   ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EPDA Plaque</title>
    <style>
        * {
            box-sizing: border-box;
            outline: none;
        }

        @page {
            size: 76mm 50mm;
            margin: 3mm;
            /* background:#f0a500; */
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: avenirnext;     
        }

        .parent {
            background: #ffffff;
            width: 70mm;
            height: 44mm;
            padding: 2mm;
        }
    </style>
</head>
<body>
    <div class="parent">
        <table style="width:100%; height: 44mm; border-collapse: collapse; font-family: avenirnext; overflow: wrap; hyphens: none;">
            <tbody>
                <tr>
                    <td style="width:100%;">
                        <table style="border-collapse: collapse; font-family: avenirnext;">
                            <tbody>
                                <tr>
                                    <td>
                                        <img src="plaquesImages/epdaLogoFinal.png" alt="EPDA LOGO" style="width:75px;height:66px;">
                                    </td>
                                    <td style="width:190.57px; text-align:right; font-size:8pt; vertical-align:top; padding:0px 0px 0px 10px;">
                                        <?php if (!empty($dedication)): ?>
                                                Presented to <?php echo $dedication; ?><br/>
                                                In recognition of outstanding<br/>
                                                contribution to this project.
                                            <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top; font-size:12pt; font-weight:bold; letter-spacing:0.5px; font-family: avenirnext; padding:5px 0px 5px 0px;" colspan="2">
                                        <?php echo $project; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top; font-size:8.5pt; padding:0;" colspan="2">
                                        <?php echo $designer; ?><br/>
                                        <?php echo $company; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="vertical-align:top; font-size:10pt; padding:0;" colspan="2">
                                        <?php echo $year; ?> <?php echo $prize; ?><br/>
                                        <?php
                                            echo htmlspecialchars($category);

                                            if (!empty($subcategory)) {
                                                echo ' / ' . htmlspecialchars($subcategory);
                                            }
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>