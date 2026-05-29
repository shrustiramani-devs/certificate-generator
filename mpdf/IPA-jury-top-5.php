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
<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!--    <title>Certificate of Accomplishment</title>-->
<!--    <style>-->
<!--        .page-container {-->
<!--            width: 100%;-->
<!--            height: 11.69in;-->
<!--        }-->
<!--        * {-->
<!--            margin: 0;-->
<!--            padding: 0;-->
<!--            box-sizing: border-box;-->
<!--        }-->
<!--        .body {-->
<!--          font-family: lato;-->
<!--        }-->
<!--        .dejavuO {-->
<!--            font-family: dejavuoblique;-->
<!--        }-->
<!--        .montserratLight {-->
<!--            font-family: montserratlight;-->
<!--        }-->
<!--        .montserratThin {-->
<!--            font-family: montserratthin;-->
<!--        }-->
<!--        .montserratRegular {-->
<!--            font-family: montserrat;-->
<!--            font-weight: normal;-->
<!--        }-->
<!--        .montserratBold {-->
<!--            font-family: montserrat;-->
<!--            font-weight: bold;-->
<!--        }-->
<!--    </style>-->
<!--</head>-->
<!--<body>-->
<!--    <div class="page-container">-->
<!--    <table width="100%" cellpadding="0" cellspacing="0">-->
<!--         <tr>-->
<!--            <td align="center">-->
<!--               <table class="body" width="100%" cellpadding="0" cellspacing="0" style="padding:20px 20px 0px 20px;">-->
<!--                  <tr>-->
<!--                     <td align="center" style="padding:40px 40px 0px 40px; font-family:Arial;">-->
<!--                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:15px; padding-bottom:100px; border:none;">-->
<!--                           <tr>-->
<!--                                <td style="width:90mm; height:110mm; padding: 0;  background: url('IPA-jury-top-5/asset/juryLeft.jpg') no-repeat; background-size: content; backgound-position:left center; background-image-resize:6;">-->
<!--                                </td>-->
<!--                                <td style="width:90mm; height:110mm; padding: 130px 0px 0px 30px; vertical-align: top; color:#77787c; background: url('IPA-jury-top-5/asset/juryRight.jpg') no-repeat; background-size: cover; backgound-position:left center; background-image-resize:6; text-align:left; line-height:1;">-->
<!--                                    <div class="body" style="font-size:60px; text-transform: uppercase; font-family: latolight; font-weight:normal;">jury</div>-->
<!--                                    <div class="body" style="font-size:60px; text-transform: uppercase; font-family: latolight; font-weight:normal;">Top5</div>-->
<!--                                    <div class="body" style="font-size:22px; letter-spacing:2.5px; text-transform: uppercase;  font-family: montserrat; font-weight: normal;">selection</div>-->
<!--                                </td>-->
<!--                           </tr>-->
<!--                        </table>-->
<!--                        <table width="100%" cellpadding="0" cellspacing="0"  style="text-align:center; ">-->
<!--                           <tr>-->
<!--                              <td style="font-size:15pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:5px;">-->
<!--                                AWARDED TO:-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:15pt;">-->
<!--                                 Abdelrahman Alkahlout-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                            <td style="height: 3pt; padding:35px 0px;">-->
<!--                              <table cellpadding="0" cellspacing="0" border="0" align="center" style="wwidth: 432px; margin: 0 auto;">-->
<!--                                <tr>-->
<!--                                  <td style="width: 432px; height: 1pt; background: #9eabb0; font-size: 0; line-height: 0;"></td>-->
<!--                                </tr>-->
<!--                              </table>-->
<!--                            </td>-->
<!--                          </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:15pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:5px;">-->
<!--                                 TITLE:-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:15pt; padding:0px 0px 35px; ">-->
<!--                                 “Gaza Facing Genocide: Unbreakable Suffering”-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:15pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:15px;">-->
<!--                                 SELECTED BY:-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:15pt; padding:0px 0px 35px; ">-->
<!--                                 Michael Zajakowski-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:12pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:0px;">-->
<!--                                PRESENTED TO {{DEDICATION_NAME}}-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                           <tr>-->
<!--                              <td style="font-size:10pt;">-->
<!--                                 In recognition of outstanding contribution to this project.-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                        </table>-->
<!--                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:50px; padding-bottom:10px;">-->
<!--                           <tr>-->
<!--                              <td align="left" style="width:190px;">-->
<!--                                 <img src="IPA-jury-top-5/asset/hosseinFarmani.jpg" width="160"><br>-->
<!--                                 <hr style="height:1px; margin:5px 0px;"/>-->
<!--                                 <div style="font-size:9pt;">Hossein Farmani, Founder</div>-->
<!--                                 <div style="font-size:9pt;">International Photography Awards</div>-->
<!--                                 <div style="font-size:9pt; font-weight:bold;">www.photoawards.com</div>-->
<!--                              </td>-->
<!--                              <td align="right">-->
<!--                                 <img src="IPA-jury-top-5/asset/ipaLogoFt.jpg" width="160"><br>-->
<!--                              </td>-->
<!--                           </tr>-->
<!--                        </table>-->
<!--                     </td>-->
<!--                  </tr>-->
<!--               </table>-->
<!--            </td>-->
<!--         </tr>-->
<!--      </table>-->
<!--      </div>-->
<!--</body>-->
<!--</html>-->

<!DOCTYPE html>
<html>
<head>
    <title>Certificate of Accomplishment</title>
    <style>
        .page-container {
            width: 100%;
            height: 11.69in;
            width:20cm; height:30cm;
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
    <table width="100%" cellpadding="0" cellspacing="0">
         <tr>
            <td align="center">
               <table class="body" width="100%" cellpadding="0" cellspacing="0" style="padding:20px 20px 0px 20px;">
                  <tr>
                     <td align="center" style="padding:40px 40px 0px 40px; font-family:Arial;">
                        <!--<table width="100%" cellpadding="0" cellspacing="0" style="padding-top:15px; padding-bottom:100px; border:none;">-->
                        <!--   <tr>-->
                        <!--        <td style="width:90mm; height:110mm; padding: 0; background: url('IPA-jury-top-5/asset/juryLeft.jpg') no-repeat; background-size: content; background-position:left center; background-image-resize:6;">-->
                        <!--        </td>-->
                        <!--        <td style="width:90mm; height:110mm; padding: 130px 0px 0px 30px; vertical-align: top; color:#77787c; background: url('IPA-jury-top-5/asset/juryRight.jpg') no-repeat; background-size: cover; background-position:left center; background-image-resize:6; text-align:left; line-height:1;">-->
                        <!--            <div class="body" style="font-size:60px; text-transform: uppercase; font-family: latolight; font-weight:normal;">jury</div>-->
                        <!--            <div class="body" style="font-size:60px; text-transform: uppercase; font-family: latolight; font-weight:normal;">Top5</div>-->
                        <!--            <div class="body" style="font-size:22px; letter-spacing:2.5px; text-transform: uppercase; font-family: montserrat; font-weight: normal;">selection</div>-->
                        <!--        </td>-->
                        <!--   </tr>-->
                        <!--</table>-->
                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:15px; padding-bottom:100px; border:none;">

                            <?php if ($is_html_preview): ?>
                            <!-- HTML BROWSER MODE: use position:absolute overlay -->
                            <tr>
                                <td style="width:50%; padding:0; vertical-align:top;">
                                    <img src="IPA-jury-top-5/asset/juryLeft.jpg" 
                                         style="width:100%; height:auto; display:block;" width="100%" />
                                </td>
                                <td style="width:50%; padding:0; vertical-align:top; position:relative;">
                                    <div style="position:relative; display:inline-block; width:100%;">
                                        <img src="IPA-jury-top-5/asset/juryRight.jpg" 
                                             style="width:100%; height:auto; display:block;" width="100%" />
                                        <div style="position:absolute; top:35%; left:14%; color:#77787c; text-align:left; line-height:1;">
                                            <div class="body" style="font-size:48px; text-transform:uppercase; font-family:latolight; font-weight:normal; line-height:1.1;">
                                                jury
                                            </div>
                                            <div class="body" style="font-size:48px; text-transform:uppercase; font-family:latolight; font-weight:normal; line-height:1.1;">
                                                Top5
                                            </div>
                                            <div class="body" style="font-size:18px; letter-spacing:2.5px; text-transform:uppercase; font-family:montserrat; font-weight:normal;">
                                                selection
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        
                            <?php else: ?>
                            <!-- PDF/mPDF MODE: use CSS background (mPDF handles background-image-resize) -->
                            <tr>
                                <td style="width:90mm; height:110mm; padding:0; background:url('IPA-jury-top-5/asset/juryLeft.jpg') no-repeat; background-size:content; background-position:left center; background-image-resize:6;">
                                </td>
                                <td style="width:90mm; height:110mm; padding:130px 0px 0px 30px; vertical-align:top; color:#77787c; background:url('IPA-jury-top-5/asset/juryRight.jpg') no-repeat; background-size:cover; background-position:left center; background-image-resize:6; text-align:left; line-height:1;">
                                    <div class="body" style="font-size:60px; text-transform:uppercase; font-family:latolight; font-weight:normal;">jury</div>
                                    <div class="body" style="font-size:60px; text-transform:uppercase; font-family:latolight; font-weight:normal;">Top5</div>
                                    <div class="body" style="font-size:22px; letter-spacing:2.5px; text-transform:uppercase; font-family:montserrat; font-weight:normal;">selection</div>
                                </td>
                            </tr>
                        
                            <?php endif; ?>
                        
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" style="text-align:center; ">
                           <tr>
                              <td style="font-size:15pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:5px;">
                                AWARDED TO:
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:15pt;">
                                 <?php echo htmlspecialchars($designer); ?>
                              </td>
                           </tr>
                           <tr>
                            <td style="height: 3pt; padding:35px 0px;">
                              <table cellpadding="0" cellspacing="0" border="0" align="center" style="width: 432px; margin: 0 auto;">
                                <tr>
                                  <td style="width: 432px; height: 1pt; background: #9eabb0; font-size: 0; line-height: 0;"></td>
                                </tr>
                              </table>
                            </td>
                          </tr>
                           <tr>
                              <td style="font-size:15pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:5px;">
                                 TITLE:
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:15pt; padding:0px 0px 35px;">
                                 “<?php echo htmlspecialchars($project); ?>”
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:15pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:15px;">
                                 SELECTED BY:
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:15pt; padding:0px 0px 35px;">
                                 <!--Michael Zajakowski-->
                                 <?php echo htmlspecialchars($company ?? 'Michael Zajakowski'); ?>
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:12pt; color:#000; text-transform: uppercase; font-weight:bold; padding-bottom:0px;">
                                <?php if (!empty($dedication)) { ?>
                                PRESENTED TO <?php echo htmlspecialchars($dedication); ?>
                                <?php } ?>
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:10pt;">
                                 <?php if (!empty($dedication)) { ?>
                                 In recognition of outstanding contribution to this work.
                                 <?php } ?>
                              </td>
                           </tr>
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:50px; padding-bottom:10px;">
                           <tr>
                              <td align="left" style="width:190px;">
                                 <img src="IPA-jury-top-5/asset/hosseinFarmani.jpg" width="160"><br>
                                 <hr style="height:1px; margin:5px 0px;"/>
                                 <div style="font-size:9pt;">Hossein Farmani, Founder</div>
                                 <div style="font-size:9pt;">International Photography Awards</div>
                                 <div style="font-size:9pt; font-weight:bold;">www.photoawards.com</div>
                              </td>
                              <td align="right">
                                 <img src="IPA-jury-top-5/asset/ipaLogoFt.jpg" width="160"><br>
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