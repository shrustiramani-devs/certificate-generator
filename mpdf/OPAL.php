<!DOCTYPE html>
<html>
<head>
    <title>OPAL Award Certificate</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Reset and base styles */
        * { 
            box-sizing: border-box; 
            outline: none;
            margin: 0;
            padding: 0;
        }

        /* Print-specific styles */
        @page {
            size: 30cm 20cm landscape;
            margin: 0;
        }

        @media print {
            body {
                width: 30cm;
                height: 20cm;
                margin: 0;
                padding: 0;
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color-adjust: exact;
                overflow: hidden;
            }
            
            html, body {
                width: 100%;
                height: 100%;
                overflow: hidden;
            }
            
            .sidebar-bg {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .wrap {
                width: 100% !important;
                height: 100% !important;
            }
            
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color-adjust: exact;
            }
        }

        /* Screen styles */
        @media screen {
            body {
                width: 30cm;
                height: 20cm;
                margin: 20px auto;
                border: 1px solid #ccc;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                background: #fff;
                position: relative;
                overflow: hidden;
            }
        }

        /* Common body styles */
        body {
            color: #373535;  
            font-family: 'Source Sans Pro', 'Lato', sans-serif;
            font-size: 12px;
            line-height: 1.3;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        /* Main wrapper */
        .wrap {
            width: 30cm;
            height: 20cm;
            position: relative;
            background: #fff;
            overflow: hidden;
        }

        /* Sidebar - ONLY background image, no text */
        .sidebar-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 2.85cm;
            height: 100%;
            background: url('OPAL/assets/certs_horizontal_bg.png') no-repeat;
            background-size: 100% 100%; /* Stretch to fill top to bottom */
            background-position: center center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            z-index: 1;
        }

        /* "PLATINUM" text separate from background */
        .sidebar-text {
            position: absolute;
            top: 50%;
            left: 1.425cm; /* Half of 2.85cm */
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
            transform: translate(-50%, -50%) rotate(-90deg);
            white-space: nowrap;
            text-align: center;
            line-height: 1;
            z-index: 2;
            width: 20cm;
        }

        /* Header section */
        .head-img-container {
            position: absolute;
            top: 1.9cm;
            right: 2.2cm;
            width: auto;
            text-align: right;
            z-index: 3;
        }

        .logo-container {
            width: 100%;
            text-align: right;
            margin-bottom: 10px;
        }

        .logo {
            width: 6.2cm;
            height: auto;
        }

        .year {
            font-size: 30px;
            line-height: 0.7;
            margin-top: 5px;
            padding-right: 90px;
        }

        .award-level {
            position: absolute;
            top: 6cm;
            left: 4cm;
            font-size: 32px;
            font-weight: bold;
            color: #CD9B00;
            z-index: 3;
        }

        /* Main content */
        .contentWrap {
            position: absolute;
            left: 4cm;
            top: 5.3cm;
            width: calc(30cm - 4cm - 2.2cm);
            padding-right: 2.2cm;
            z-index: 3;
        }

        /* Project details */
        .project-name {
            color: #CD9B00;    
            font-size: 46px;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            line-height: 36px;
        }

        .project-subtitle {
            font-size: 33px;
            color: #CD9B00;
        }

        .company {
            color: #CD9B00;
            font-size: 29px;
            margin-bottom: 0px;
        }

        .lead-arch {
            color: #CD9B00;
            font-size: 29px;
            text-transform: uppercase;
        }

        /* Award description */
        .award-description {
            margin-top: 2.5cm;
            font-size: 24px;
            line-height: 1.2;
            width: 100%;
            max-width: 700px;
        }

        .highlight {
            color: #CD9B00;
            font-weight: bold;
        }

        /* Signatures container */
        .signatures-container {
            position: absolute;
            bottom: 0.5cm;
            left: 4cm;
            width: calc(100% - 4cm - 2.2cm);
            z-index: 3;
        }

        /* Signatures */
        .signatures {
            width: 300px;
            float: left;
        }

        .signature-row {
            display: flex;
            gap: 30px;
            margin-bottom: 15px;
        }

        .signature-box {
            flex: 1;
            text-align: center;
        }

        .signature-img {
            width: 100%;
            max-width: 140px;
            height: auto;
        }

        .signature-line {
            border: none;
            border-top: 1px solid #000;
            width: 80%;
            margin: 0 auto 8px;
        }

        .signature-text {
            font-size: 16px;
            margin-top: 5px;
            line-height: 1.2;
        }

        /* Footer - inside signatures container, floated right */
        .footer {
            float: right;
            text-align: right;
            margin-top: 67px;
            padding-top: 10px;
            border-top: 2px solid #CD9B00;
            white-space: nowrap;
        }

        .footer-content {
            display: inline-block;
            text-align: right;
        }

        .footer-title {
            color: #000;
            font-size: 26px;
            margin: 0;
            padding: 0;
            display: inline-block;
            vertical-align: middle;
        }

        .footer-website {
            color: #CE9C04;
            font-size: 16px;
            margin: 0;
            padding: 0;
            margin-left: 20px;
            display: inline-block;
            vertical-align: middle;
        }

        /* Clearfix */
        .signatures-container:after {
            content: "";
            display: table;
            clear: both;
        }

        /* Print-specific adjustments */
        @media print {
            .sidebar-bg {
                background-image: url('OPAL/assets/certs_horizontal_bg.png') !important;
                background-size: 100% 100% !important;
            }
        }
    </style>
    
    <!-- Add fonts -->
    <!--<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">-->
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
$year = (isset($meta_values['Winner year']) && !empty($meta_values['Winner year'])) ? $meta_values['Winner year'] : '2024';
?>
    <div class="wrap">
        <!-- Sidebar background - NO TEXT inside -->
        <div class="sidebar-bg"></div>
        
        <!-- "PLATINUM" text separate from background -->
        <div class="sidebar-text"><!--PLATINUM--></div>

        <!-- Header section -->
        <div class="head-img-container">
            <div class="logo-container">
                <img src="OPAL/assets/logo24_light.png" alt="Logo" class="logo" />
                <div class="year"><?php echo esc_html($year); ?></div>
            </div>
        </div>
        
        <!--<div class="award-level">PLATINUM</div>-->

        <!-- Main content -->
        <div class="contentWrap">
            <!-- Project details -->
            <div class="project-details">
                <h1 class="project-name">
                    <span class="project-subtitle"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></span></br>
                    <span class="project-subtitle"><?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Prize'; ?></span>
                </h1>
                
                <div class="company"><?php echo (isset($meta_values['Organization']) && !empty($meta_values['Organization'])) ? $meta_values['Organization'] : 'Organization'; ?></div>
                <div class="lead-arch"><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Designer Name'; ?></div>
            </div>

            <!-- Award description -->
            <div class="award-description">
                THE JURY PANEL OF THE OPAL AWARD CERTIFIES THAT THE PROJECT 
                <span class="highlight"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></span> 
                IN <?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'ARCHITECTURAL DESIGN'; ?> HAS BEEN SELECTED AS 
                <span class="highlight"><?php echo $year; ?> <?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Prize'; ?></span>
            </div>
        </div>

        <!-- Signatures Container with Footer inside -->
        <div class="signatures-container">
            <!-- Signatures section -->
            <div class="signatures">
                <div class="signature-row">
                    <div class="signature-box">
                        <img src="OPAL/assets/farmaniSign_large.jpg" alt="Hossein Farmani Signature" class="signature-img">
                    </div>
                    <div class="signature-box">
                        <img src="OPAL/assets/jesperSign.jpg" alt="Jesper Thomsen Signature" class="signature-img">
                    </div>
                </div>
                
                <div class="signature-row">
                    <div class="signature-box">
                        <hr class="signature-line">
                        <div class="signature-text">
                            Hossein Farmani<br />Co-founder
                        </div>
                    </div>
                    <div class="signature-box">
                        <hr class="signature-line">
                        <div class="signature-text">
                            Jesper Thomsen<br />Co-founder
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer - inside signatures container, floated right -->
            <div class="footer">
                <div class="footer-content">
                    <span class="footer-title"><?php echo esc_html($year); ?> OPAL AWARD</span>
                    <span class="footer-website">www.outstandingpropertyaward.com</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>