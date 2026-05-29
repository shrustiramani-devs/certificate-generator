<!DOCTYPE html>
<html>
<head>
    <title>My First Web Page</title>

    <style>

    /** { box-sizing: border-box; outline:none } */

    @page { margin: 0px; }

     body{
      margin:0;
      padding:0;
      font-family: helvetica;
      /*background-color:#CDDEE8;*/
     }

   .content{
    background-image: url('TIFA/assets/cert_2024_bg.png'); 
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center center;
    width: 100%;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.centered{
    width: 90%;
    max-width: 1200px; /* Adjust as needed */
    margin: 0 auto;
    text-align: center;
    padding: 5%;
}

/* Remove min-width/min-height from .content */
    
     .table_style {
      font-family:Arial;
      background:#ffffff;
      border:12px solid #a9a9a9;
      padding:15px;
      margin-top:15px;
      margin-bottom:15px;
     }

     .top_text{
      text-align:center;
      color:#696969;
      font-size:20px;
      font-weight:bold
     }
     .row{
      text-align:center;
      font-family:Arial;
      font-size:18px;
      color:#000000;
      font-weight:bold;
      padding-top:35px;
      padding-bottom:35px;
     }
     
     .award_text{color: #16A4DD;font-size:42px;font-family: helvetica;font-weight: bold;margin-bottom: 64px;'}
     
     .winner_text{color:#000000;font-family:Roboto-Italic;font-style:italic;font-weight:normal;font-size:38px;}
     
     .small_text_italic {color:#2A2B2D;font-size:32px;font-style: italic;font-family: helveticaneuelight}
     
     .category,.title{margin-top: 54px;}
     
     
     .small_text {color:#696969;font-size:22px;}

     .large_text {color:#696969;font-size:26px; }

     .red_text {color:#2A2B2D;font-size:22px;font-style:italic;font-family: helveticaneuelight}

     .signature {font-size:16px;color:#000000;font-weight:bold;}

     .url_text {text-decoration:none;color:#000000;font-size:15px;}

     .ExternalClass * {line-height: 100%} 
     
     .wrap { max-width:100%; height: 4000px; width:100%; background:#CDDEE8; }
  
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
    <div class="content">
        <div class="centered">
              <p class='award_text'> 2024 WINNER </p> 
                    <p style="margin-bottom: 16px;" class="winner_text"><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Lead Design'; ?></p>

                    <div style="width: 55px; border-bottom: 4px solid #16A4DD; min-height: 4px; display: block; margin: 0 auto;"></div>
                    
                   

                    <p class='small_text_italic category'>&nbsp;<?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Prize'; ?> Winner</p>

                    </br>

                    <p class='small_text_italic category'>Category <br /><span class="red_text"><?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'Category'; ?></span></p>
                    
                    <p class='small_text_italic title'>Title<br /><span class="red_text"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title'; ?></span></p>
        </div>
        
    </div>

</body>
</html>