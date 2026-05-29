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
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>BIFA Silver</title>
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        }
  </style>
</head>
<body style="margin: 0; padding: 0; background: #ffffff; font-family: helvetica, sans-serif; width:100%;  position: relative;">
    <div style="text-align:justify; position: absolute; rotate: -90; bottom:-5mm;  width:300mm; left: -38mm; font-size:500px; overflow: hidden; color:#ede9e8; font-family: helvetica; font-weight:bold; line-height:1; letter-spacing:3px; z-index: 0;">
        <?php echo htmlspecialchars($year); ?>
    </div>
    <div style="position: absolute; z-index: 0; left:0px; top:0px; bottom:0px; right:0px; backgound:transperent;">
  <table cellpadding="0" cellspacing="0" border="0" style="width: 595.28pt; height: 841.89pt; position: relative;">
    <tr>
      <!--<td style="background: url('TIFA/assets/TIFA-Honorable-Mention.png') no-repeat; background-size: content; background-position: left top; background-image-resize: 6;">-->
        <td>
        <table cellpadding="0" cellspacing="0" border="0" style="width: 595.28pt; height: 841.89pt; ">
            <tr>
                <td style="width:100%; background: #e6c871; color:#fff; font-family:helveticaoblique; font-size: 23pt; line-height: 23pt; padding:43px 0px 21px 0px; text-align: center;">Certificate of Achievement</td>
            </tr>
            <tr>
                <td style="width:100%; text-align: center; padding:30px 0px 20px 0px;"><img src="BIFA/assets/bifaLogo.png" alt="" style="width:234px; height:190px;  margin-bottom:0pt; margin-left:auto; margin-right:auto; display:block; border:0;"></td>
            </tr>
              <tr>
                <td style="width:100%; height: 31.5pt; color: #e6c871;  padding:0px 0px 70px 0px; font-family: helvetica, sans-serif; font-size: 31.5pt; line-height: 31.5pt;font-weight: bold; text-align: center; white-space: nowrap;">
                  <?php echo htmlspecialchars($year); ?> WINNER
                </td>
              </tr>
              <tr>
            <td style="height: 24pt; color: #2a2b2d; font-size: 24pt; line-height: 24pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 58px 0px;">
              Silver Winner
            </td>
          </tr>
          <tr>
            <td style="height: 28.5pt; color: #000000; font-size: 28.5pt; line-height: 28.5pt; font-weight: normal; text-align: center; white-space: nowrap; font-family:notosansitalic; padding:0px 0px 25px 0px;">
              <?php echo htmlspecialchars($designer); ?>
            </td>
          </tr>
          <tr>
            <td style="height: 3pt; padding:0px 0px 60px 0px;">
              <table cellpadding="0" cellspacing="0" border="0" align="center" style="width: 41.25pt; margin: 0 auto;">
                <tr>
                  <td style="width: 41.25pt; height: 3pt; background: #e6c871; font-size: 0; line-height: 0;"></td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="height: 24pt; color: #2a2b2d; font-size: 24pt; line-height: 24pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 8px 0px;">
              Category
            </td>
          </tr>
          <tr>
            <td  style="height: 16.5pt; color: #2a2b2d; font-size: 16.5pt; line-height: 16.5pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 45px 0px;">
              <?php echo htmlspecialchars($category); ?>
            </td>
          </tr>
          <tr>
            <td style="height: 24pt; color: #2a2b2d; font-size: 24pt; line-height: 24pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; padding:0px 0px 8px 0px;">
              Title
            </td>
          </tr>
          <tr>
            <td style="height: 16.5pt; color: #2a2b2d; font-size: 16.5pt; line-height: 16.5pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique;  padding:0px 0px 60px 0px;">
                <?php echo htmlspecialchars($project); ?>
            </td>
          </tr>
          <tr>
            <td style="height: 16.5pt; color: #2a2b2d; font-size: 16.5pt; line-height: 16.5pt;font-weight: normal; text-align: center; white-space: nowrap; font-family:helveticaoblique; text-transform:uppercase; letter-spacing: -0.2px; padding:0px 0px 40px 0px;">
              Awarded by the jury of Budapest international foto awards
            </td>
          </tr>
          <tr>
            <td style="padding:0px 0px 0px 0px; vertical-align: middle; text-align:center;">
             <img src="BIFA/assets/hosseinFarmani.png" style="width:196px; height:72px; padding:0px 0px 7px 0px;">
             <div style="font-size:13pt; font-weight: normal; font-family: helvetica-light; text-transform:uppercase; letter-spacing: 1px; line-height:1;">Hossein Farmani</div>
            </td>
          </tr>
          <tr>
            <td style="color: #2a2b2b; font-size: 12pt; line-height: 12pt; font-weight: normal; text-align: center; white-space: nowrap; font-family: helvetica-light; padding:7px 0px 0px 0px; letter-spacing: -0.2px; ">
              budapestfotoawards.com
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  </div>
</body>
</html>