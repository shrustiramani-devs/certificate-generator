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
<html>
<head>
    <title>Certificate of Accomplishment</title>
    <style>
        .page-container {
            width: 100%;
            height: 11.69in;
            width:20cm; height:30cm;
            border: 20px solid #bfc5c8;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .body {
          font-family: lato;
        }
        .dejavuO {
            font-family: dejavuoblique;
        }
        .montserratLight {
            font-family: montserratlight;
        }
        .montserratThin {
            font-family: montserratthin;
        }
        .montserratRegular {
            font-family: montserrat;
            font-weight: normal;
        }
        .montserratBold {
            font-family: montserrat;
            font-weight: bold;
        }
    </style>
</head>
<body>
   <div class="page-container">
    <?php
        // echo '<table border="1" cellpadding="8" style="border-collapse:collapse; margin:10px 0; background:#fffbe6;">';
        // echo '<tr style="background:#ffd700;"><th>Key</th><th>Value</th></tr>';
        // foreach ($meta_values as $key => $value) {
        //     echo '<tr><td><strong>' . htmlspecialchars($key) . '</strong></td><td>' . htmlspecialchars(print_r($value, true)) . '</td></tr>';
        // }
        // echo '</table>'; 
    ?>
    
    <table width="100%" cellpadding="0" cellspacing="0">
         <tr>
            <td align="center">
               <table class="body" width="100%" cellpadding="0" cellspacing="0" style="padding:20px 20px 0px 20px;">
                  <tr>
                     <td align="center" style="padding:40px 40px 0px 40px; font-family:Arial;">
                        <table width="100%">
                           <tr>
                              <td align="center" style="font-size:18px; color:#7c7c7c;">
                                 CERTIFICATE of ACCOMPLISHMENT
                              </td>
                           </tr>
                        </table>
                        <!--<table width="100%" cellpadding="0" cellspacing="0" style="padding-top:50px; padding-bottom:50px; border:none;">-->
                        <!--   <tr>-->
                        <!--        <td style="width:90mm; height:110mm; padding: 0;  background: url('IPA-official-selection/asset/leftPart.jpg') no-repeat; background-size: content; backgound-position:left center; background-image-resize:6;">-->
                        <!--        </td>-->
                        <!--        <td style="width:90mm; height:110mm; padding: 110px 0px 0px 30px; vertical-align: top; color:#574934; background: url('IPA-official-selection/asset/rightPart.jpg') no-repeat; background-size: cover; backgound-position:left center; background-image-resize:6; text-align:left; line-height:1;">-->
                        <!--            <div class="montserratThin" style="font-size:52px;"><?php echo htmlspecialchars($year); ?></div>-->
                        <!--            <div class="body" style="font-size:38px; text-transform: uppercase; font-weight:bold;">official</div>-->
                        <!--            <div class="body" style="font-size:38px; text-transform: uppercase; font-weight:bold;">selection</div>-->
                        <!--            <div class="body" style="font-size:17px; letter-spacing:0.5px; text-transform: uppercase;">Professional</div>-->
                        <!--        </td>-->
                        <!--   </tr>-->
                        <!--</table>-->
                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:50px; padding-bottom:50px; border:none;">

                            <?php if ($is_html_preview): ?>
                            <!-- HTML BROWSER MODE: use position:absolute overlay -->
                            <tr>
                                <td style="width:50%; padding:0; vertical-align:top;">
                                    <img src="IPA-official-selection/asset/leftPart.jpg" 
                                         style="width:100%; height:auto; display:block;" width="100%" />
                                </td>
                                <td style="width:50%; padding:0; vertical-align:top; position:relative;">
                                    <div style="position:relative; display:inline-block; width:100%;">
                                        <img src="IPA-official-selection/asset/rightPart.jpg" 
                                             style="width:100%; height:auto; display:block;" width="100%" />
                                        <div style="position:absolute; top:33%; left:14%; color:#574934; text-align:left; line-height:1;">
                                            <div class="montserratThin" style="font-size:42px; line-height:1.1;">
                                                <?php echo htmlspecialchars($year); ?>
                                            </div>
                                            <div class="body" style="font-size:30px; text-transform:uppercase; font-weight:bold; line-height:1.1;">
                                                official
                                            </div>
                                            <div class="body" style="font-size:30px; text-transform:uppercase; font-weight:bold; line-height:1.1;">
                                                selection
                                            </div>
                                            <div class="body" style="font-size:13px; letter-spacing:0.5px; text-transform:uppercase;">
                                                Professional
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        
                            <?php else: ?>
                            <!-- PDF/mPDF MODE: use CSS background (mPDF handles background-image-resize) -->
                            <tr>
                                <td style="width:90mm; height:110mm; padding:0; background:url('IPA-official-selection/asset/leftPart.jpg') no-repeat; background-size:content; background-position:left center; background-image-resize:6;">
                                </td>
                                <td style="width:90mm; height:110mm; padding:110px 0px 0px 30px; vertical-align:top; color:#574934; background:url('IPA-official-selection/asset/rightPart.jpg') no-repeat; background-size:cover; background-position:left center; background-image-resize:6; text-align:left; line-height:1;">
                                    <div class="montserratThin" style="font-size:52px;"><?php echo htmlspecialchars($year); ?></div>
                                    <div class="body" style="font-size:38px; text-transform:uppercase; font-weight:bold;">official</div>
                                    <div class="body" style="font-size:38px; text-transform:uppercase; font-weight:bold;">selection</div>
                                    <div class="body" style="font-size:17px; letter-spacing:0.5px; text-transform:uppercase;">Professional</div>
                                </td>
                            </tr>
                        
                            <?php endif; ?>
                        
                        </table>
                        <table width="100%" style="text-align:center; ">
                           <tr>
                              <td class="dejavuO" style="font-size:11pt; color:#d14a2a; ">
                                 Awards
                              </td>
                           </tr>
                           <tr>
                              <td  style="font-size:12pt;">
                                 IPA <?php echo htmlspecialchars($year); ?>, <?php //echo htmlspecialchars($prize); ?>
                                 Official Selection
                              </td>
                           </tr>
                           <tr>
                              <td height="10"></td>
                           </tr>
                           <tr>
                              <td class="dejavuO" style="font-size:11pt; color:#d14a2a; ">
                                 Awarded to
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:12pt;">
                                 <?php echo htmlspecialchars($designer); ?>
                              </td>
                           </tr>
                           <tr>
                              <td height="10"></td>
                           </tr>
                           <tr>
                              <td class="dejavuO" style="font-size:11pt; color:#d14a2a; ">
                                 Title
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:12pt;">
                                 <?php echo htmlspecialchars($project); ?>
                              </td>
                           </tr>
                           <tr>
                              <td height="10"></td>
                           </tr>
                           <tr>
                              <td class="dejavuO" style="font-size:11pt; color:#d14a2a; ">
                                 Categories
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:16px;">
                                 <?php 
                                    echo htmlspecialchars($category);

                                    if (!empty($subcategory)) {
                                       echo ' / ' . htmlspecialchars($subcategory);
                                    }
                                 ?>
                              </td>
                           </tr>
                           <?php if (!empty($dedication)) { ?>
                           <tr>
                              <td height="20"></td>
                           </tr>
                           <tr>
                              <td style="font-size:14pt;">
                                 <strong>Presented to <?php echo htmlspecialchars($dedication); ?></strong>
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:13pt;">
                                 In recognition of outstanding contribution to this work.
                              </td>
                           </tr>
                           <?php } ?>
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:30px; padding-bottom:100px;">
                           <tr>
                              <td width="50%" align="center">
                                 <img src="IPA-1st-subcategory-winner/asset/hosseinfarmani-emza-158.png" width="160"><br>
                                 <div style="font-size:12pt;">Hossein Farmani</div>
                                 <div style="font-size:11pt;">IPA President</div>
                              </td>
                              <td width="50%" align="center">
                                 <img src="IPA/images/susan-baraz-signatue-145.png" width="160"><br>
                                 <div style="font-size:12pt;">Susan Baraz</div>
                                 <div style="font-size:11pt;">Chair of the Jury Committee</div>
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