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

$year       = $meta_values['Year']         ?? '2025';
$prize      = $meta_values['Prize']        ?? 'Winner';
$category   = $meta_values['Category']     ?? '';
$company    = $meta_values['Organization'] ?? '';
//$project    = $meta_values['Title']        ?? '';
$project     = clean_meta($meta_values['Title'] ?? '');
$designer   = $meta_values['Lead Design']  ?? '';
$dedication = $meta_values['Dedication']   ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>LICC Official Selection</title>
    <style>
    .page-container {
        width: 100%;
        height: 11.69in;
    }
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
      font-family: montserratlight;
    }
    .montserratRegular {
        font-family: montserrat;
        font-weight: normal;
    }
    </style>
</head>
<body>
    <div class="page-container">
        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
            <tr>
                <td style="width:100%; background: url('LICC/topPart.jpg') no-repeat; background-position:center center; background-image-resize:6; padding:65px 0px 413px 358px; vertical-align:text-top; line-height:24px;">
                    <div style="color:#c48b2d; font-size:16px; letter-spacing:6px; font-family: montserrat; font-weight: normal; text-transform:uppercase;">
                        Certificate of<br>achievement
                    </div>
                </td>
            </tr>
            <tr>
                <td style="padding:0px 0px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="302.5px" style="background:#f5f6f8; vertical-align:top;text-align:right; padding:0px 0px 30px;">
                                <img src="LICC/liccLogo.png" style="width:245px; height:57px; padding:0px 5px 0px; padding-bottom:465px;">
                                <img src="LICC/bottomLogo.png" style="width:185px; height:44px; padding-right:60px;">
                            </td>
                            <td style="padding:0px 0px 0px 55px; vertical-align:top;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="text-align:right; color:#fbc573; font-size:60pt; letter-spacing:30px; padding:0px 85px 55px 0px; vertical-align:text-top; line-height:40pt;">
                                            <?php echo htmlspecialchars($year); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color:#ce9537; font-size:14px; line-height:14px; padding-bottom:12px;">Award:</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:15px; line-height:15px; padding-bottom:52px; color:#444444;">
                                            OFFICIAL SELECTION
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color:#ce9537; font-size:14px; line-height:14px; padding-bottom:12px;">Presented by LICC to:</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:15px; line-height:15px; padding-bottom:47px; color:#444444;">
                                            <?php echo htmlspecialchars($designer); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color:#ce9537; font-size:14px; line-height:14px; padding-bottom:12px;">Title of Submission:</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:15px; line-height:15px; padding-bottom:52px; color:#444444;">
                                            <?php echo htmlspecialchars($project); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color:#ce9537; font-size:14px; line-height:14px; padding-bottom:12px;">Category:</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size:15px; line-height:15px; padding-bottom:55px; color:#444444;">
                                            <?php echo htmlspecialchars($category); ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width:435px; padding:0px 0px 0px; vertical-align:top;">
                                            <table cellpadding="0" cellspacing="0" style="width:100%;">
                                                <tr>
                                                    <td style="width:142px; text-align:left; color:#444444; font-size:8.25pt; padding:0px; vertical-align:top; line-height:10pt;">
                                                        <img src="LICC/alineSign.png" style="width:142px; height:48px; padding-bottom:3px;"><br/>
                                                        Aline Martins dos Anjos <br/>LICC Program Director
                                                    </td>
                                                    <td style="width:142px; text-align:left; color:#444444; font-size:8.25pt; padding:0px 20px 0px 0px; vertical-align:top; line-height:10pt;">
                                                        <img src="LICC/hosseinFarmani.jpg" style="width:142px; height:48px; padding-bottom:3px;"><br/>
                                                        Hossein Farmani <br/>Founder and President
                                                    </td>
                                                    <td style="text-align:left; color:#444444; font-size:8.25pt; padding:0px; vertical-align:bottom; line-height:10pt;">https://licc.uk/</td>
                                                </tr>
                                            </table>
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