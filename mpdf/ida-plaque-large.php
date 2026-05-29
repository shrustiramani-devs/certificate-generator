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
$company    = $meta_values['Organization'] ?? '';
//$project    = $meta_values['Title']        ?? '';
$project     = clean_meta($meta_values['Title'] ?? '');
$designer   = $meta_values['Lead Design']  ?? '';
$dedication = $meta_values['Dedication']   ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>IDA Large Certificate</title>
<style>
    * { box-sizing: border-box; outline:none } 
    body {
       font-family: dejavucondensed;
    }
    @page {
        size: 128mm 21mm;
        margin: 0;
        background:#ffffff;
    }
    
    html, body, .parent, table {
        width: 128mm;
        height: 21mm;
        margin: 0;
        padding: 0;
        background:#ffffff;
         font-family: dejavucondensed;
    }
    /*.parent{*/
    /*    width:100%;*/
    /*    padding:50px;   */
    /*    margin:0 auto;*/
    /*}*/
  table {
    width: 128mm;
    height: 21mm;
    border: 0px;
    background: url('plaquesImages/IDA-Plaque-trophies.png') no-repeat;
    background-size: 128mm 21mm;
    background-position:left top;
    background-image-resize:3;
    overflow: wrap;
  }
  .left {
    padding-top:60px;
    text-align: left;
    padding-left:14px;
    font-weight: bold;
    line-height: 0.01;
    font-size:30px;
    width:100px;
    height: 21mm;
  }
  .right {
    text-align:left;
    padding-left:18px;
    height: 21mm;
    hyphens: none;
  }
</style>
</head>
<body>
<div class="parent">
    <table style="width: 128mm; height: 21mm;">
      <tr>
        <td class="left">
          <?php echo $year; ?>
        </td>
        <td class="right">
          <h1 style="font-size: 14px; text-align:left;"><?php echo $project; ?></h1>
          <p style="font-size: 9px; text-align:left;"><?php echo $company; ?></p>
          <p style="font-size: 9px; text-align:left;"><?php echo $designer; ?></p>
          <p style="font-size: 9px; text-align:left;"><?php echo $prize; ?> in <?php echo $category; ?></p>
          <!--<p style="font-size: 9px; text-align:left;">presented to xxxxxxxx </p>-->
          <?php if (!empty($dedication)): ?>
          <p style="font-size: 9px; text-align:left;">Presented to <?php echo $dedication; ?></p>
          <?php endif; ?>
        </td>
      </tr>
    </table>
</div>
</body>
</html>