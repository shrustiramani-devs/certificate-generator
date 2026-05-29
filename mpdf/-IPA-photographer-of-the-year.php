<!DOCTYPE html>
<html>
<head>
    <title>Certificate of Accomplishment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

    </style>
</head>
<body>
<?php
$meta_values = [];
foreach ($item_meta_data as $meta) {
    if (!empty($meta['key'])) {
        $meta_values[$meta['key']] = $meta['value'];
    } else {
        $meta_values[] = $meta['value'];
    }
}
?>
    <table width="100%" cellpadding="0" cellspacing="0">
         <tr>
            <td align="center">
               <!-- OUTER BORDER -->
               <table width="700" cellpadding="0" cellspacing="0" style="padding:20px 20px 0px 20px ;">
                  <tr>
                     <td align="center" style="padding:40px 40px 0px 40px; font-family:Arial;">
                        <table width="100%">
                           <tr>
                              <td align="center" style="font-size:18px; color:#7c7c7c;">
                                 CERTIFICATE of ACCOMPLISHMENT
                              </td>
                           </tr>
                        </table>
                        <table width="100%" style="padding-top:50px; padding-bottom:50px;">
                           <tr>
                              <td align="center">
                                 <img src="IPA-photographer-of-the-year/asset/ipa2025OSP.jpg">
                              </td>
                           </tr>
                        </table>
                        <table width="100%" style="text-align:center; font-family:Arial;">
                           <tr>
                              <td style="font-size:11pt; color:#d14a2a; font-style:italic;">
                                 Awards
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:12pt;">
                                 IPA {{YEAR}}, Honorable Mention
                              </td>
                           </tr>
                           <tr>
                              <td height="10"></td>
                           </tr>
                           <tr>
                              <td style="font-size:11pt; color:#d14a2a; font-style:italic;">
                                 Presented to:
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:12pt;">
                                 {{DEDICATION_NAME}}
                              </td>
                           </tr>
                           <tr>
                              <td height="10"></td>
                           </tr>
                           <tr>
                              <td style="font-size:11pt; color:#d14a2a; font-style:italic;">
                                 Title
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:12pt;">
                                 {{PROJECT_NAME}}
                              </td>
                           </tr>
                           <tr>
                              <td height="10"></td>
                           </tr>
                           <tr>
                              <td style="font-size:11pt; color:#d14a2a; font-style:italic;">
                                 Categories
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:16px;">
                                 {{CATEGORY}}
                              </td>
                           </tr>
                           <tr>
                              <td height="20"></td>
                           </tr>
                           <tr>
                              <td style="font-size:14pt;">
                                 <strong>Presented to {{DEDICATION_NAME}}</strong>
                              </td>
                           </tr>
                           <tr>
                              <td style="font-size:13pt;">
                                 {{DEDICATION_SUBLINE}}
                              </td>
                           </tr>
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" style="padding-top:30px; padding-bottom:100px;">
                           <tr>
                              <td width="50%" align="center">
                                 <img src="IPA-1st-subcategory-winner/asset/hosseinfarmani-emza-158.png" width="160"><br>
                                 <div style="font-size:12pt;">
                                    Hossein Farmani
                                 </div>
                                 <div style="font-size:11pt;">
                                    IPA President
                                 </div>
                              </td>
                              <td width="50%" align="center">
                                 <img src="IPA-1st-subcategory-winner/asset/susan-baraz-signatue-145.png" width="160"><br>
                                 <div style="font-size:12pt;">
                                    Hannah Lillethun
                                 </div>
                                 <div style="font-size:11pt;">
                                    Program Director
                                 </div>
                              </td>
                           </tr>
                        </table>
                        <table width="100%">
                           <tr>
                              <td align="center" style="font-size:11px; color:#7a7a7a;">
                                 PHOTOAWARDS.COM
                              </td>
                           </tr>
                        </table>
                     </td>
                  </tr>
               </table>
            </td>
         </tr>
      </table>
</body>
</html>