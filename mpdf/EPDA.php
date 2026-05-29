<!DOCTYPE html>
<html>
<head>
<style>

* { box-sizing: border-box; outline:none } 

.award-signature {
  margin-top:50px;
}

.details {
    padding-bottom:20px!important;
}

table {
  border-collapse: collapse;
  border-spacing: 0;
}


body {
    font-family: helvetica;
    color:#444;
    font-size:14px;
    line-height:1.2;
}
h1, h2 {
    font-family: helvetica;
}
p {
    font-family: helvetica;
}
.wrap {
  max-width:90%;
  width:90%;
  background:#fff;
  margin:0 auto;
}

.gold {
  color: #2a2b2d;
}

.black {
  color: #000;
}

.bg-image {
  text-align:center;
  padding:0px 0;
}

.bg-image img {
  width:100%;
  margin:0 auto;
}

.gold .bg-image {
  background:#ED2654;
}

.silver {
  color: #2a2b2d   /*#FFD700*/;
}

.silver .bg-image {
  background:#C0C0C0;
}

.bronze {
  color: #2a2b2d /*#8b4513*/;
}

.bronze .bg-image {
  background:#8b4513;
}

.platinum {
  color: #2a2b2d /*#b7b7b7*/;
}

.platinum .bg-image {
  background:#b7b7b7;
 }

.hmention {
  color: #2cc0ce; /* #c1a221; */
}

.hmention .bg-image {
  background:#2cc0ce;
  height:600px;
}

.header {
  text-align:center;
  padding:35px 30px 30px 30px;
  font-size:15px;
  text-transform: uppercase;
  letter-spacing: 0px;
  line-height:1;
  color:#231f20;
  font-weight:bold;
}

h1.award-type {
  font-size:20pt;
  text-transform:uppercase;
  
  margin-top:30px;
  margin-bottom:10px;
  line-height:1;
  color:#050708;
}

h2.project-name {
  font-size:16pt;
  width:90%;
  margin-top:5px;
  margin-bottom:10px;
  
  color:#050708;
}

h2.company-name, h2.designer-name {
  font-size:13pt;
  width:90%;
  margin-top:5px;
  
  color:#050708;
}

p.award-description {
  margin-top:30px;
  max-width:80%;
  line-height:22px;
  color:#050708;
}

p.award-description strong {
  font-weight:bold;
  color:#050708;
}

.award-signature {
  width:400px;
  margin-top:30px; 
  margin-bottom:10px;
  padding-top: 20px;
  color:#050708;
}

.award-signature .details {
  border-top:1px solid #45474a; 
  padding-top:15px;
  color:#050708;
}

.award-signature .details span.name {
 margin-top:10px;
 display: inline-block;
 color:#46484b;
}

.award-signature .details span.url {
 display: inline-block;
 font-weight: bold;
 color:#46484b;
}

.footer {
  margin-top:0px;
}

.footer img {
  float:right;
  width:200px;
}

.logo-color {
  width:200px;
}
.dedication-sub{
    display:block;   
    line-height:1;
}
/* Regular */
.regular {
    font-family: montserrat;
    font-weight: normal;
}

/* Bold */
.bold {
    font-family: montserrat;
    font-weight: bold;
}

/* Semi Bold */
.semibold {
    font-family: montserratsemibold;
}

/* Light */
.light {
    font-family: montserratlight;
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
// DEBUG: Print all meta values as table
// echo '<table border="1" cellpadding="8" style="border-collapse:collapse; margin:10px 0; background:#fffbe6;">';
// echo '<tr style="background:#ffd700;"><th>Key</th><th>Value</th></tr>';
// foreach ($meta_values as $key => $value) {
//     echo '<tr><td><strong>' . htmlspecialchars($key) . '</strong></td><td>' . htmlspecialchars(print_r($value, true)) . '</td></tr>';
// }
// echo '</table>';

?>
<div class="wrap" style="height: 950px;">
  <div class="header">Celebrating the best in Product Design</div>
  <div class="bg-image">
    <img src="EDPA/asset/logo.png"/>
  </div>
  <h1 class="award-type"><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Designer Name'; ?></h1>
  <h2 class="project-name"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></h2>
  <!--<h2 class="company-name">2025 Gold - European Product Design Award</h2>-->
  <h2 class="company-name"><?php echo $meta_values['Year'] ?? date('Y'); ?> <?php echo $meta_values['Prize'] ?? 'Winner'; ?></h2>
  <!--<p class="award-description">-->
  <!--The EPDA jury committee certifies that the project <strong><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></strong> designed by <strong><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Designer Name'; ?></strong> of <strong><?php echo (isset($meta_values['Organization']) && !empty($meta_values['Organization'])) ? $meta_values['Organization'] : 'Organization'; ?></strong>, has been awarded <strong><?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Winner'; ?></strong> in <strong><?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'Category'; ?> </strong> -->
  <!--</p>-->
  <p class="award-description">
  The EPDA jury committee certifies that the project 
  <strong><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></strong> 
  designed by 
  <strong><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Designer Name'; ?></strong> 
  of 
  <strong><?php echo (isset($meta_values['Organization']) && !empty($meta_values['Organization'])) ? $meta_values['Organization'] : 'Organization'; ?></strong>, 
  has been awarded 
  <strong><?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Winner'; ?></strong> 
  in 
  <strong>
    <?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'Category'; ?>
  </strong>

  <?php if (isset($meta_values['Sub Category']) && !empty($meta_values['Sub Category'])) : ?>
    <strong> / <?php echo $meta_values['Sub Category']; ?></strong>
  <?php endif; ?>
</p>
<?php
if($meta_values['Dedication']){
?>  
  <p id="dedication" style="font-size: 12pt;line-height: 1; margin-bottom:5px; color:#050708;">Presented to <b><?php echo $meta_values['Dedication']; ?></b></p><span class="dedication-sub" style="font-size: 10pt; color:#050708;">In recognition of outstanding contribution to this project.</span>
<?php } ?>
  <div class="award-signature">
    <div class="signature" style='margin-bottom:-200px;'>
      <img src="EDPA/asset/sig.svg" style='max-width:220px;'>
    </div>
    <div class="details">
      <span class="name">Hossein Farmani, President EPDA</span>
      <span class="url">www.productdesignaward.eu</span>
    </div>
  </div>

  <div class="footer">
    <img class="logo-color" src="EDPA/asset/ePAD.svg" style="max-width:120px;height:120px;width:100%;float:right;"/>
  </div>
</div>
</body>
</html>

