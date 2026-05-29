<!DOCTYPE html>
<html>
<head>
    <title>Sample HTML Page</title>

<style>


*@media print {
    body { 
    
    }
}          

* { box-sizing: border-box; outline:none } 
div{
    position: relative;
    display: block;    
}
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}
body{
    text-transform: uppercase;
    font-family: gothambook;    
}
.wrap{
    width: 100%; 
    min-height: 100vh;
    overflow: visible;
    box-sizing: border-box;
    display: flex; /* Use flexbox for better control */
}
.leftSideStripe{
    width: 22%;
    background-color: #B80019;
    padding: 70px 40px;
    position: relative;
    min-height: 100vh; /* Ensure it's at least viewport height */
}
.rightSideContent{
    width: 55%;
    padding-top: 50px;
    padding-left: 40px;    
    padding-right: 10px;   
    text-align: left;
    position: relative;
    overflow: visible;
}
.contentCentered{
    text-align: center;
    margin: 0px auto;
}
.grey{
    color: #939598;    
}
.topWin{
    font-size: 38px;
    font-weight: bold;
    margin-bottom: 0px;
    margin-top: 10px; 
    color: #B80019;
    font-family: gothambookmedium;
}
.topTitle{
    font-size: 54px;
    font-weight: bold;
    line-height: 90%;
    margin-top: 40px;
    font-family: gothambookmedium;
    color: #000000;
}
.awardContent{
    margin-top: 80px;        
    display: block;
    position: relative;
    padding-bottom: 150px;
    overflow: visible;
}
p{
    margin: 0px;
}
.dataPaddLeft{
    padding-left: 50px;
    padding-right: 15px;
    color: #000000;
    font-size:16px;
    font-family: gothambookmedium;
}
.titleSmall{
    font-size: 20px;
    font-weight: bold;
    margin-top: 10px;
    font-family: gothambookmedium;
}
.award-signature{
    margin-top: 50px;
    width: 90%;
    position: relative;
    margin-bottom: 40px;
}
.signature{
    margin: 0px auto;
    text-align: center;    
}
.name{
    font-size: 11px;
}

</style>

</head>
<body>
<?php
// Extract meta data values for easy access
$meta_values = [];
foreach ($item_meta_data as $meta) {
    if (!empty($meta['key'])) {
        $meta_values[$meta['key']] = $meta['value'];
    } else {
        $meta_values[] = $meta['value'];
    }
}
?>
    <div class="wrap">

       <div class="leftSideStripe">
             <div class="tbl">
                <div class="tblBody">
                    <div class="tblTr" >
                        <div class="tblTd" style="vertical-align:top;">
                            <img src="GFA/assets/GFA_logo_black2.png" style="max-width: 100%; margin: 0 auto; display: block;">
                        </div>
                    </div>        
                    <div class="tblTr">
                        <div class="tblTd" style="vertical-align:bottom;">
                            <img src="GFA/assets/stamp-GFA-black_sm.png" style="max-width: 100%; margin: 0 auto; display: block;">
                        </div>
                    </div>     
                </div>
            </div>
        </div>     

        <div class="rightSideContent">                        
                        
            <p class="topTitle">GLOBAL<br />FOOTWEAR<br />AWARDS</p>
            <div style="clear: both;"></div>
            <div class="topWin">WINNER 2024</div>            

            <div class="awardContent">
                
                <p class="titleSmall">Award</p>
                <p class="dataPaddLeft">GLOBAL FOOTWEAR AWARDS 2024<br /> WINNER</p>
                <p class="titleSmall">DESIGN NAME</p>
                <p class="dataPaddLeft"><?php echo esc_html($meta_values['Title'] ? $meta_values['Title'] : 'Title Goes Here'); ?></p>
                <p class="titleSmall">COMPANY / UNIVERSITY</p>
                <p class="dataPaddLeft"><?php echo esc_html($meta_values['Organization'] ? $meta_values['Organization'] : 'Organization'); ?></p>
                <p class="titleSmall">Lead Designer</p>
                <p class="dataPaddLeft"><?php echo esc_html($meta_values['Lead Design'] ? $meta_values['Lead Design'] : 'Lead Design'); ?></p>
                <?php if (!empty($meta_values['Other Designers'])): ?>
                    <p class="titleSmall">Other Designers</p>
                    <p class="dataPaddLeft"><?php echo esc_html($meta_values['Other Designers'] ? $meta_values['Other Designers'] : 'Other Designers'); ?></p>
                <?php endif; ?>
                
                <!-- This text was hidden -->
                <p style="margin-top: 50px; text-transform: none; padding-right: 20px;">
                    The Jury panel of the Global Footwear Awards (GFA) certifies that<br /> 
                    <span style="font-weight:bold;"><?php echo esc_html($meta_values['Organization'] ? $meta_values['Organization'] : 'Organization'); ?></span> received this award for 
                    <span style="font-weight:bold;">"<?php echo esc_html($meta_values['Title'] ? $meta_values['Title'] : 'Title Goes Here'); ?>"</span> in the 
                    <span style="font-weight:bold;"><?php echo esc_html($meta_values['Category'] ? $meta_values['Category'] : 'Category'); ?></span> category.
                </p>

            </div>

            <div class="award-signature">
                <div style="width: 100%; overflow: hidden;">
                    <div style="width: 50%; float: left; padding-top: 2px;">
                        <div class="signature" style="margin-top: 10px;">
                            <img src="GFA/assets/signature-hossein.png" style="height: 56px;margin-right:200px;">
                        </div>
                        <div class="name">
                            <span class="name-1">Hossein Farmani</span> <span class="grey">Founder</span>
                            <img src="GFA/assets/blackDiamond.png" style="margin-left: 0px; width: 20px;">
                        </div>
                    </div>
                    <div style="width: 50%; float: left;">
                        <div class="signature">
                            <img src="GFA/assets/astrid_sign_bw_2.png" style="height: 66px;">
                        </div>
                        <div class="name"  style="text-align: center;">
                            <span class="name-1">Astrid Hebert</span> <span class="grey">Director</span>
                            <img src="GFA/assets/redDiamond.png" style="margin-left: 0px; width: 20px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>