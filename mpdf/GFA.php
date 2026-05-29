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
<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1.0">-->
<!--    <title>Sample HTML Page</title>-->
<!--    <style>-->
<!--        * { box-sizing: border-box; margin: 0; padding: 0; }-->
<!--        body {-->
<!--            font-family: Times New Roman;-->
<!--            text-transform: uppercase;-->
<!--            margin: 0;-->
<!--            padding: 0;-->
<!--        }-->
<!--        table {-->
<!--            width: 100%;-->
<!--            border-spacing: 0;-->
<!--            border-collapse: collapse;-->
<!--        }-->
<!--        th, td {-->
<!--            padding: 10px;-->
<!--            text-align: left;-->
<!--            font-size: 16px;-->
<!--        }-->
<!--        .wrap {-->
<!--            display: table;-->
<!--            width: 100%;-->
<!--            height: 100%;-->
<!--        }-->
<!--        .leftSideStripe {-->
<!--            width: 22%;-->
<!--            background-color: #B80019;-->
<!--            padding: 40px;-->
<!--            text-align: center;-->
<!--            vertical-align: top;-->
<!--        }-->
<!--        .rightSideContent {-->
<!--            width: 78%;-->
<!--            padding: 50px 40px;-->
<!--            text-align: left;-->
<!--        }-->
<!--        .topTitle {-->
<!--            font-size: 54px;-->
<!--            font-weight: bold;-->
<!--            color: #B80019;-->
<!--            margin-top: 40px;-->
<!--        }-->
<!--        .topWin {-->
<!--            font-size: 38px;-->
<!--            font-weight: bold;-->
<!--            color: #B80019;-->
<!--            margin-top: 10px;-->
<!--        }-->
<!--        .titleSmall {-->
<!--            font-size: 20px;-->
<!--            font-weight: bold;-->
<!--            margin-top: 10px;-->
<!--        }-->
<!--        .dataPaddLeft {-->
<!--            padding-left: 50px;-->
<!--            color: #000000;-->
<!--            font-size: 16px;-->
<!--        }-->
<!--        .signatureSection {-->
<!--            margin-top: 50px;-->
<!--            display: flex;-->
<!--            justify-content: space-between;-->
<!--        }-->
<!--        .signature {-->
<!--            text-align: center;-->
<!--        }-->
<!--        .signature img {-->
<!--            height: 56px;-->
<!--        }-->
<!--        .name {-->
<!--            text-align: center;-->
<!--            font-size: 11px;-->
<!--        }-->
<!--        .name span {-->
<!--            font-weight: bold;-->
<!--        }-->
<!--        .grey {-->
<!--            color: #939598;-->
<!--        }-->
<!--    </style>-->
<!--</head>-->
<!--<body>-->
<!--    <table class="wrap">-->
<!--        <tr>-->
            <!-- Left side for logos -->
<!--            <td class="leftSideStripe" style="width: 15%; background-color: #B80019; padding: 40px; text-align: center;">-->
<!--                <table>-->
<!--                    <tr>-->
<!--                        <td>-->
<!--                            <img src="GFA/assets/GFA_logo_black2.png" style="width: 200px; display: block; margin: 0 auto;" alt="GFA Logo">-->
<!--                        </td>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td style="margin-top: auto; margin-bottom: 40px;">-->
<!--                            <img src="GFA/assets/stamp-GFA-black_sm.png" style="width:200px; display: block; margin: 0 auto;" alt="Stamp">-->
<!--                        </td>-->
<!--                    </tr>-->
<!--                </table>-->
<!--            </td>-->

            <!-- Right side content -->
<!--            <td class="rightSideContent" style="width: 85%; padding: 50px 40px; text-align: left;">-->
<!--                <p class="topTitle" style="font-size: 54px; font-weight: bold; color: #B80019; margin-top: 40px;">GLOBAL<br />FOOTWEAR<br />AWARDS</p>-->
<!--                <p class="topWin" style="font-size: 38px; font-weight: bold; color: #B80019; margin-top: 10px;">WINNER 2024</p>-->

                <!-- Table to hold the data -->
<!--                <table>-->
<!--                    <tr>-->
<!--                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">Award</th>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;">GLOBAL FOOTWEAR AWARDS 2024<br /> WINNER</td>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">DESIGN NAME</th>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;">TITLE GOES HERE</td>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">COMPANY / UNIVERSITY</th>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;">NAME GOES HERE</td>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">Lead Designer</th>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;">NAME HERE</td>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">Other Designers</th>-->
<!--                    </tr>-->
<!--                    <tr>-->
<!--                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;">DESIGN TEAM</td>-->
<!--                    </tr>-->
<!--                </table>-->

<!--                <p style="margin-top: 50px; text-transform: none; padding-right: 20px;">-->
<!--                    The Jury panel of the Global Footwear Awards (GFA) certifies that<br /> -->
<!--                    <span style="font-weight:bold;">COMPANY NAME</span> received this award for -->
<!--                    <span style="font-weight:bold;">"TITLE"</span> in the -->
<!--                    <span style="font-weight:bold;">CATEGORY</span> category.-->
<!--                </p>-->

<!--                <table style="margin-top: 50px; width: 100%; table-layout: fixed;">-->
<!--                    <tr>-->
<!--                        <td class="signature" style="text-align: center; width: 50%;">-->
<!--                            <img src="GFA/assets/signature-hossein.png" style="height: 56px;" alt="Hossein Signature">-->
<!--                            <div class="name" style="font-size: 11px; text-align: center;">-->
<!--                                Hossein Farmani <span class="grey" style="color: #939598;">Founder</span>-->
<!--                                <img src="GFA/assets/blackDiamond.png" style="width: 20px;" alt="Black Diamond">-->
<!--                            </div>-->
<!--                        </td>-->
<!--                        <td class="signature" style="text-align: center; width: 50%;">-->
<!--                            <img src="GFA/assets/astrid_sign_bw_2.png" style="height: 66px;" alt="Astrid Signature">-->
<!--                            <div class="name" style="font-size: 11px; text-align: center;">-->
<!--                                Astrid Hebert <span class="grey" style="color: #939598;">Director</span>-->
<!--                                <img src="GFA/assets/redDiamond.png" style="width: 20px;" alt="Red Diamond">-->
<!--                            </div>-->
<!--                        </td>-->
<!--                    </tr>-->
<!--                </table>-->
<!--            </td>-->
<!--        </tr>-->
<!--    </table>-->
<!--</body>-->
<!--</html>-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFA Winner Certificate</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Times New Roman;
            text-transform: uppercase;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-spacing: 0;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            font-size: 16px;
        }
        .wrap {
            display: table;
            width: 100%;
            height: 100%;
        }
        .leftSideStripe {
            width: 22%;
            background-color: #B80019;
            padding: 40px;
            text-align: center;
            vertical-align: top;
        }
        .rightSideContent {
            width: 78%;
            padding: 50px 40px;
            text-align: left;
        }
        .topTitle {
            font-size: 54px;
            font-weight: bold;
            color: #B80019;
            margin-top: 40px;
        }
        .topWin {
            font-size: 38px;
            font-weight: bold;
            color: #B80019;
            margin-top: 10px;
        }
        .titleSmall {
            font-size: 20px;
            font-weight: bold;
            margin-top: 10px;
        }
        .dataPaddLeft {
            padding-left: 50px;
            color: #000000;
            font-size: 16px;
        }
        .signatureSection {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            text-align: center;
        }
        .signature img {
            height: 56px;
        }
        .name {
            text-align: center;
            font-size: 11px;
        }
        .name span {
            font-weight: bold;
        }
        .grey {
            color: #939598;
        }
    </style>
</head>
<body>
    <table class="wrap">
        <tr>
            <!-- Left side for logos -->
            <td class="leftSideStripe" style="width: 15%; background-color: #B80019; padding: 40px; text-align: center;">
                <table>
                    <tr>
                        <td>
                            <img src="GFA/assets/GFA_logo_black2.png" style="width: 200px; display: block; margin: 0 auto;" alt="GFA Logo">
                        </td>
                    </tr>
                    <tr>
                        <td style="margin-top: auto; margin-bottom: 40px;">
                            <img src="GFA/assets/stamp-GFA-black_sm.png" style="width:200px; display: block; margin: 0 auto;" alt="Stamp">
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Right side content -->
            <td class="rightSideContent" style="width: 85%; padding: 50px 40px; text-align: left;">
                <p class="topTitle" style="font-size: 54px; font-weight: bold; color: #B80019; margin-top: 40px;">GLOBAL<br />FOOTWEAR<br />AWARDS</p>
                <p class="topWin" style="font-size: 38px; font-weight: bold; color: #B80019; margin-top: 10px;"><?php //echo htmlspecialchars($prize); ?>WINNER <?php echo htmlspecialchars($year); ?></p>

                <!-- Table to hold the data -->
                <table>
                    <tr>
                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">Award</th>
                    </tr>
                    <tr>
                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;">GLOBAL FOOTWEAR AWARDS <?php echo htmlspecialchars($year); ?><br /> <?php //echo htmlspecialchars($prize); ?>WINNER</td>
                    </tr>
                    <tr>
                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">DESIGN NAME</th>
                    </tr>
                    <tr>
                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;"><?php echo htmlspecialchars($project); ?></td>
                    </tr>
                    <tr>
                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">COMPANY / UNIVERSITY</th>
                    </tr>
                    <tr>
                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;"><?php echo htmlspecialchars($company); ?></td>
                    </tr>
                    <tr>
                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">Lead Designer</th>
                    </tr>
                    <tr>
                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;"><?php echo htmlspecialchars($designer); ?></td>
                    </tr>
                    <tr>
                        <th class="titleSmall" style="font-size: 20px; font-weight: bold; margin-top: 10px;">Other Designers</th>
                    </tr>
                    <tr>
                        <td class="dataPaddLeft" style="padding-left: 50px; color: #000000; font-size: 16px;"><?php //echo htmlspecialchars($meta_values['Other Designers'] ?? ''); ?><?php echo htmlspecialchars($designer); ?></td>
                    </tr>
                </table>

                <p style="margin-top: 50px; text-transform: none; padding-right: 20px;">
                    The Jury panel of the Global Footwear Awards (GFA) certifies that<br /> 
                    <span style="font-weight:bold;"><?php echo htmlspecialchars($company); ?></span> received this award for 
                    <span style="font-weight:bold;">"<?php echo htmlspecialchars($project); ?>"</span> in the 
                    <span style="font-weight:bold;"><?php echo htmlspecialchars($category); ?></span> category.
                </p>

                <table style="margin-top: 50px; width: 100%; table-layout: fixed;">
                    <tr>
                        <td class="signature" style="text-align: center; width: 50%;">
                            <img src="GFA/assets/signature-hossein.png" style="height: 56px;" alt="Hossein Signature">
                            <div class="name" style="font-size: 11px; text-align: center;">
                                Hossein Farmani <span class="grey" style="color: #939598;">Founder</span>
                                <img src="GFA/assets/blackDiamond.png" style="width: 20px;" alt="Black Diamond">
                            </div>
                        </td>
                        <td class="signature" style="text-align: center; width: 50%;">
                            <img src="GFA/assets/astrid_sign_bw_2.png" style="height: 66px;" alt="Astrid Signature">
                            <div class="name" style="font-size: 11px; text-align: center;">
                                Astrid Hebert <span class="grey" style="color: #939598;">Director</span>
                                <img src="GFA/assets/redDiamond.png" style="width: 20px;" alt="Red Diamond">
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>