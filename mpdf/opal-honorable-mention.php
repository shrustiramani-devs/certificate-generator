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
  <title>Honorable Mention Certificate</title>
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
  </style>
</head>
<body style="margin:0; padding:0; font-family:sourcesanspro;">
    
    <div class="page-container">
                <?php
            // echo '<table border="1" cellpadding="8" style="border-collapse:collapse; margin:10px 0; background:#fffbe6;">';
            // echo '<tr style="background:#ffd700;"><th>Key</th><th>Value</th></tr>';
            // foreach ($meta_values as $key => $value) {
            //     echo '<tr><td><strong>' . htmlspecialchars($key) . '</strong></td><td>' . htmlspecialchars(print_r($value, true)) . '</td></tr>';
            // }
            // echo '</table>'; 
        ?>
        <table width="841.89pt" height="595.28pt" cellpadding="0" cellspacing="0">
            <tr>
                <td width="86pt" style="padding:0; height:625pt; vertical-align:bottom; background: url('OPAL/pdf-image-20.png') no-repeat; background-size: content; background-position:left center; background-image-resize:6;">
                </td>
                <td width="762pt;" style="width:762pt; padding:0;">
                    <table style="width:762pt; border-collapse:collapse; border-spacing:0; ">
                        <tr>
                          <td style="height:220.321pt; vertical-align:top;">
                            <table style="width:762pt; border-collapse:collapse; border-spacing:0; text-align:right; margin-top:15px;">
                              <tr>
                                <td style="width:175.748pt; padding:0px 65pt 0px 0px; vertical-align:top; ">
                                    <div style="padding-top:53.858pt; text-align:center; ">
                                        <img src="OPAL/pdf-image-16.png" alt="Opal Award London" style="width:175.748pt; height:166.463pt; margin-bottom:0px; display:block; border:0;">
                                    </div>
                                </td>
                              </tr>
                            </table>
                            <table style="width:762pt; padding:0px 130pt 0px 0px; text-align:right;">
                              <tr>
                                <td style="width:175.748pt; vertical-align:top;color:#373434; font-size:23pt; line-height:0.9; font-weight:400; letter-spacing:0;">
                                    <?php echo htmlspecialchars($year); ?>
                                </td>
                              </tr>
                            </table>
                          </td>
                        </tr>
                        <tr>
                          <td style="padding:0pt 62.362pt 0 32.599pt; vertical-align:top;">
                            <table style="width:666.142pt; border-collapse:collapse; border-spacing:0; margin-top:-55px;">
                              <tr>
                                <td style="padding:0; vertical-align:top; color:#cd9b04; font-size:25pt; line-height:1; font-weight:400; letter-spacing:0;">
                                    <?php echo htmlspecialchars($project); ?>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:6.107pt 0 0 0; vertical-align:top; color:#373434; font-size:22pt; line-height:1; font-weight:400; letter-spacing:0;">
                                    <?php echo htmlspecialchars($company); ?>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:0 0 0 0; vertical-align:top; color:#373434; font-size:22pt; line-height:1; letter-spacing:0; font-family:sourcesansprolight;">
                                    <?php echo htmlspecialchars($designer); ?>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:60pt 200px 30pt 0px; vertical-align:top; color:#373434; font-size:18pt; line-height:18pt; font-weight:400; letter-spacing:0;">
                                    THE JURY PANEL OF THE OPAL AWARD CERTIFIES THAT THE PROJECT <span style="color:#cd9b04;"><?php echo htmlspecialchars($project); ?></span> IN THE CATEGORY OF <?php echo htmlspecialchars($category); ?><span style="color:#cd9b04;">/</span><?php echo htmlspecialchars($subcategory); ?>  HAS BEEN SELECTED AS A <span style="color:#cd9b04;"><?php echo htmlspecialchars($year); ?> HONORABLE MENTION </span>
                                </td>
                              </tr>
                              <tr>
                                <td style="padding:0; vertical-align:top;">
                                  <table style="width:100%; ">
                                    <tr>
                                      <td style="width:180pt; padding:0; vertical-align:top; text-align:center;">
                                        <img src="OPAL/pdf-image-17.jpg" alt="" style="width:105pt; height:38.265pt; margin-left:37.5pt; margin-bottom:-2.741pt; display:block; border:0;">
                                        <hr/>
                                        <div style="width:100%; padding-top:7pt; color:#373434; font-size:12pt; line-height:1; font-weight:400; text-align:center;">Hossien Farmani</div>
                                        <div style="width:100%; padding-top:1.5pt; color:#373434; font-size:12pt; line-height:1; font-weight:400; text-align:center;">Co-founder</div>
                                      </td>
                                      <td style="width:22.5pt; padding:0; vertical-align:top;"></td>
                                      <td style="width:180pt; padding:0; vertical-align:top; text-align:center;">
                                        <img src="OPAL/pdf-image-18.jpg" alt="" style="width:105pt; height:38.265pt; margin-left:15pt; margin-bottom:-2.741pt; display:block; border:0;">
                                        <hr/>
                                        <div style="width:100%; padding-top:7pt; color:#373434; font-size:12pt; line-height:1; font-weight:400;">Jesper Thomsen</div>
                                        <div style="width:100%; padding-top:1.5pt; color:#373434; font-size:12pt; line-height:1; font-weight:400;">Co-founder</div>
                                      </td>
                                      <td style="width:121.62pt; padding:0; vertical-align:top;"></td>
                                      <td style="width:162.022pt; padding:0px 0px 30px 0px; vertical-align:bottom; text-align:center;">
                                        <div style="padding-top:0px; color:#000000; font-size:19.5pt; line-height:1; font-weight:400; text-align:center;"><?php echo htmlspecialchars($year); ?> OPAL AWARD</div>
                                        <div style="padding-top:0; color:#ce9c04; font-size:12pt; line-height:1; font-weight:400; text-align:center; white-space:nowrap;">www.outstandingpropertyaward.com</div>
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