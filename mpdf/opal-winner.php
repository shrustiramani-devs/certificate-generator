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

$year       = strtoupper($year);
$prize      = strtoupper($prize);
$category   = strtoupper($category);
$company    = strtoupper($company);
$project    = strtoupper($project);
$designer   = strtoupper($designer);
$dedication = strtoupper($dedication);
$subcategory = strtoupper($subcategory);
$discipline = strtoupper($discipline);
?>
<!DOCTYPE html>
<html lang="en" style="font-family: sourcesanspro;">
<head>
  <meta charset="utf-8">
  <title>OPAL Winner Certificate</title>
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .page-container {
        width: 100%;
        height:595.28pt;
    }
    @page {
        margin: 0mm;
        margin-header: 0mm;
        margin-footer: 0mm;
    }
    hr{
        margin:5px 0px 8px;
    }
  </style>
</head>
<body style="margin:0; padding:0; font-family:sourcesanspro;">
            <?php
        // echo '<table border="1" cellpadding="8" style="border-collapse:collapse; margin:10px 0; background:#fffbe6;">';
        // echo '<tr style="background:#ffd700;"><th>Key</th><th>Value</th></tr>';
        // foreach ($meta_values as $key => $value) {
        //     echo '<tr><td><strong>' . htmlspecialchars($key) . '</strong></td><td>' . htmlspecialchars(print_r($value, true)) . '</td></tr>';
        // }
        // echo '</table>'; 
    ?>
    <div class="page-container">
        <table width="841.89pt" height="595.28pt" cellpadding="0" cellspacing="0">
            <tr>
                <td width="77pt" style="padding:0; height:640pt; vertical-align:top; background: url('OPAL/certs_horizontal_bg.png') no-repeat; background-size: content; background-position:left center; background-image-resize:6;">
                </td>
                <td width="774pt;" style="width:774pt; padding:0px 0px 0px 20px; vertical-align:top; ">
                    <table style="width:774pt; border-collapse:collapse; border-spacing:0; vertical-align:top;">
                        <tr>
                          <td>
                            <table style="width:774pt; border-collapse:collapse; border-spacing:0; text-align:right; vertical-align:top; ">
                              <tr>
                                <td style="width:175.748pt; padding:75px 65pt 0px 0px; vertical-align:top; ">
                                    <div style="padding-top:0pt; text-align:center; ">
                                        <img src="OPAL/pdf-image-16.png" alt="Opal Award London" style="width:185pt; height:178pt; margin-bottom:0px; display:block; border:0;">
                                    </div>
                                </td>
                              </tr>
                            </table>
                            <table style="width:774pt; padding:0px 131pt 0px 0px; text-align:right;">
                              <tr>
                                <td style="width:175.748pt; vertical-align:top;color:#373434; font-size:23pt; line-height:0.6; font-weight:400; letter-spacing:0;">
                                    <?php echo htmlspecialchars($year); ?>
                                </td>
                              </tr>
                            </table>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding:0pt 62.362pt 0 32.599pt; vertical-align:top;">
                            <table style="width:666.142pt; border-collapse:collapse; border-spacing:0; margin-top:-20px;">
                              <tr>
                                <td style="padding:0; vertical-align:top; color:#cd9b04; font-size:25pt; line-height:1; font-weight:400; letter-spacing:0;">
                                    <?php echo htmlspecialchars($project); ?>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:5px 0 0 0; vertical-align:top; color:#373434; font-size:22pt; line-height:1; font-weight:400; letter-spacing:0;">
                                    <?php echo htmlspecialchars($company); ?>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:0 0 0 0; vertical-align:top; color:#373434; font-size:22pt; line-height:1; letter-spacing:0; font-family:sourcesansprolight;">
                                    <?php echo htmlspecialchars($designer); ?>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:68pt 185px 30pt 0px; vertical-align:top; color:#373434; font-size:19pt; line-height:19pt; font-weight:400; letter-spacing:0;">
                                    THE JURY PANEL OF THE OPAL AWARD CERTIFIES THAT THE PROJECT <span style="color:#cd9b04;"><?php echo htmlspecialchars($project); ?></span> IN CATEGORY OF <?php echo htmlspecialchars($category); ?>/<?php echo htmlspecialchars($subcategory); ?> HAS BEEN SELECTED AS A <span style="color:#cd9b04;"><?php echo htmlspecialchars($year); ?> WINNER</span>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:0; ">
                                  <table style="width:100%; vertical-align:bottom;">
                                    <tr>
                                      <td style="width:190pt; padding:0;text-align:center;">
                                        <img src="OPAL/pdf-image-17.jpg" alt="" style="width:105pt; height:38.265pt; margin-bottom:0pt; margin-left:auto; margin-right:auto; display:block; border:0;">
                                        <hr/>
                                        <div style="width:100%; padding-top:7pt; color:#373434; font-size:13pt; line-height:1.2; font-weight:400; text-align:center;">Hossien Farmani</div>
                                        <div style="width:100%; padding-top:7pt; color:#373434; font-size:13pt; line-height:1.2; font-weight:400; text-align:center;">Co-founder</div>
                                      </td>
                                      <td style="width:33px; padding:0;"></td>
                                      <td style="width:180pt; padding:0; text-align:center;">
                                        <img src="OPAL/pdf-image-18.jpg" alt="" style="width:105pt; height:38.265pt; margin-bottom:0pt; margin-left:auto; margin-right:auto; display:block; border:0;">
                                        <hr/>
                                        <div style="width:100%; padding-top:7pt; color:#373434; font-size:13pt; line-height:1.2; font-weight:400;">Jesper Thomsen</div>
                                        <div style="width:100%; padding-top:7pt; color:#373434; font-size:13pt; line-height:1.2; font-weight:400;">Co-founder</div>
                                      </td>
                                      <td style="width:125pt; padding:0; text-align:center;"></td>
                                      <td style="width:162.022pt; padding:0px 0px 0px 0px; vertical-align: bottom;text-align:center; line-height:35px;">
                                        <div style="padding-top:0px; color:#000000; font-size:19.5pt; line-height:1; font-weight:400; text-align:center; vertical-align: bottom;"><?php echo htmlspecialchars($year); ?> OPAL AWARD</div>
                                        <div style="padding-top:0; color:#ce9c04; font-size:12pt; line-height:1; font-weight:400; text-align:center; white-space:nowrap; vertical-align: bottom;">www.outstandingpropertyaward.com</div>
                                      </td>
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