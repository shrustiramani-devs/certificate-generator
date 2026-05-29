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
  <meta charset="utf-8">
  <title>TIFA Category winner - 1st Place</title>
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        }
  </style>
</head>
<body style="margin: 0; padding: 0; background: #ffffff; font-family: helvetica, sans-serif; width:100%;  position: relative;">
   
    <div style=" width:250mm; position: absolute; rotate: -90; top:7mm; left: -29mm; font-size:410px; overflow: hidden; color:#f4f4f4; font-family: helvetica; font-weight:bold; line-height:1; letter-spacing:3px; z-index: 0;">
        <?php echo htmlspecialchars($year); ?>
    </div>
    <div style="position: absolute; z-index: 0; left:0px; top:0px; bottom:0px; right:0px; backgound:transperent;">
  <table cellpadding="0" cellspacing="0" border="0" style="width: 595.28pt; height: 841.89pt; position: relative;">
    <tr>
      <!--<td style="background: url('TIFA/assets/TIFA-Honorable-Mention.png') no-repeat; background-size: content; background-position: left top; background-image-resize: 6;">-->
        <td>
        <table cellpadding="0" cellspacing="0" border="0" style="width: 595.28pt; height: 841.89pt; ">
            <tr>
                <td style="width:100%; background: #16a4dd; color:#fff; font-family:helveticaoblique; font-size: 23pt; line-height: 23pt; padding:43px 0px 21px 0px; text-align: center;"> Certificate of Achievement</td>
            </tr>
            <tr>
                <td style="width:100%; text-align: center; padding:20px 0px 10px 0px;"><img src="TIFA/assets/tifaLogo.png" alt="" style="width:240px; height:212px;  margin-bottom:0pt; margin-left:auto; margin-right:auto; display:block; border:0;"></td>
            </tr>
              <tr>
                <td style="width:100%; height: 31.5pt; color: #16a4dd;  padding:0px 0px 57px 0px; font-family: helvetica, sans-serif; font-size: 31.5pt; line-height: 31.5pt;font-weight: bold; text-align: center; white-space: nowrap;">
                  <?php echo htmlspecialchars($year); ?> WINNER
                </td>
              </tr>
          <tr>
            <td style="height: 28.5pt; color: #000000; font-size: 24.5pt; line-height: 24.5pt; font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique2; padding:0px 0px 21px 0px;">
              <?php echo htmlspecialchars($designer); ?>
            </td>
          </tr>
          <tr>
            <td style="height: 3pt; padding:0px 0px 30px 0px;">
              <table cellpadding="0" cellspacing="0" border="0" align="center" style="width: 41.25pt; margin: 0 auto;">
                <tr>
                  <td style="width: 41.25pt; height: 3pt; background: #16a4dd; font-size: 0; line-height: 0;"></td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="height: 22pt; color: #2a2b2d; font-size: 22pt; line-height: 22pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 38px 0px;">
              1st Place Winner
            </td>
          </tr>
          <tr>
            <td style="height: 22pt; color: #2a2b2d; font-size: 22pt; line-height: 22pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 11px 0px;">
              Category
            </td>
          </tr>
          <tr>
            <td  style="height: 16.5pt; color: #2a2b2d; font-size: 16.5pt; line-height: 16.5pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 46px 0px;">
              <?php echo htmlspecialchars($category); ?>
            </td>
          </tr>
          <tr>
            <td style="height: 22pt; color: #2a2b2d; font-size: 22pt; line-height: 22pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 8px 0px;">
              Title
            </td>
          </tr>
          <tr>
            <td style="height: 16.5pt; color: #2a2b2d; font-size: 16.5pt; line-height: 16.5pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique;  padding:0px 0px 34px 0px;">
              <?php echo htmlspecialchars($project); ?>
            </td>
          </tr>
          <?php if (!empty($dedication)) { ?>
          <tr>
            <td style="height: 14pt; color: #2a2b2d; font-size: 14pt; line-height: 14pt;font-weight: normal; text-transform:uppercase; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 8px 0px;">
              Presented To <?php echo htmlspecialchars($dedication); ?>
            </td>
          </tr>
          <tr>
            <td style="height: 14pt; color: #2a2b2d; font-size: 14pt; line-height: 14pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique;  padding:0px 0px 37px 0px;">
              In recognition of outstanding contribution to this work.
            </td>
          </tr>
          <?php } ?>
          <tr>
            <td style="height: 15.5pt; color: #2a2b2d; font-size: 15.5pt; line-height: 15.5pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; text-transform:uppercase; letter-spacing: -0.8px; padding:0px 0px 59px 0px;">
              Awarded by the jury of Tokyo international foto awards
            </td>
          </tr>
          <tr>
              <td style="width:100%; vertical-align: middle;">
                <table cellpadding="0" cellspacing="0" style="width:100%; vertical-align: middle;">
                   <tr>
                      <td width="50%" align="left" style="padding:0px 0px 0px 163px; vertical-align: middle;">
                         <img src="TIFA/assets/hosseinFarmani.png" style="width:196px; height:72px; padding:0px 0px 4px 0px;">
                         <div style="font-size:13pt; font-weight: bold; font-family: helvetica, sans-serif; text-transform:uppercase; letter-spacing: 0.8px; line-height:1; padding:0px 0px 0px 6px;">Hossein Farmani</div>
                      </td>
                      <td width="50%" align="left" style="padding:0px 0px 0px 0px; vertical-align: middle;">
                         <img src="TIFA/assets/hannahLillethun.jpg" style="width:127px; height:72px; padding:0px 0px 4px 33px; ">
                         <div style="font-size:13pt; font-weight: bold; font-family: helvetica, sans-serif; text-transform:uppercase; letter-spacing: 0.8px; line-height:1; padding:0px 0px 0px 6px;">Hannah Lillethun</div>
                      </td>
                   </tr>
                </table>
              </td>
          </tr>
          <tr>
            <td style="color: #2a2b2b; font-size: 14pt; line-height: 14pt; font-weight: normal; text-align: center; white-space: nowrap; font-family: helvetica-light; padding:21px 0px 0px 0px; letter-spacing: -0.2px; ">
              www.tokyofotoawards.jp
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  </div>
</body>
</html>