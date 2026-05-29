<!DOCTYPE html>
<html>
<head>
    <title>Sample HTML Page</title>

    <style>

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
* { box-sizing: border-box; outline:none } 

@page { margin: 0px; }

body {
  color:#45474a;
  /*font-family:"helvetica neue", helvetica, arial, sans-serif; */
  font-family:barlowcondensed;
  font-size:12px;
  line-height:1.2;
  margin: 0px;
  text-transform: uppercase;
}

.head-img-container{
    margin: 0;
    padding:0;
    postition: absolute;
    top: 0;
    left: 0;    
}
.head-img-container img {
    height: 400px;
    width: 100%;
}

.wrap {
  max-width:100%;
  width:100%;
  background:#fff;
  position:relative;
}
.contentWrap{
    padding: 20px;
}
.footwrap {
    padding: 30px 50px 35px 50px;
    width: 100%; font-size: 9px;
}

.details {
    padding-bottom:20px!important;
}

.bold {
    font-weight: bold;
}
.italic{
    font-style: italic;
}

.gold {
  color: #b7b7b7; 
}
.company{
    color: $headColor;
    font-size: 20px;
}
.team {
    width: 100%;
    overflow: hidden;
}
.team.placeholders{
    width: 30%; 
    float: left;
}
.team.contents{
    width: 65%;
    float: left;
}
.award-type {
text-transform: uppercase;
}
h1.project-name {
  color: $headColor;
  font-size: $font_size_name
  font-weight:normal;
  margin-bottom: 6px;
  padding: 0px 110px;
}
.topPrize {
  color: #4D5251;
  font-size: $topLineTitleSize;
  font-weight:normal;
  margin-bottom: 6px;
  padding: 0px 110px;
  margin-top: 0px;
}
</style>
</head>
<body>
   <div class="head-img-container" style="text-align: center;">
    <img src="Top80/assets/asiatop80_old_24.png" style="width: 400px; margin-top: 55px; margin-bottom: 0px;"/>
</div>


<div class="wrap" style="text-align: center;">
    
    <div class="contentWrap">
    
        <div class="award-details">
    
        <h1 class="project-name" style="font-family: barlowcondensedmedium; margin-bottom: 0px;"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></h1>
        <!--<h1 class="topPrize" style="font-family: barlowcondensedmedium; color: #4D5251; margin-top: 0px;">TOP $subcat IN $country</h1>-->
        <h1 class="topPrize" style="font-family: barlowcondensedmedium; color: #4D5251; margin-top: 0px;">TOP FINE-DINING IN ASIA</h1>

    </div>

    <div style="position: relative; width: 100%; clear: both;">
        
        <p class="award-description" style="font-size: 24px;">THIS CERTIFICATE OF ACHIEVEMENT HAS BEEN PRESENTED TO <span style="color: #ED3539;"><br /><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?> </span><br /> IN THE CATEGORY OF <span style="color: #ED3539;"><br /><?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'Category'; ?></p>
        
    </div>
    
</div>

<div class="footwrap">
                <img src="Top80/assets/bottom_old_23.png" style="width: 100%;" />
</div>
</body>
</html>
