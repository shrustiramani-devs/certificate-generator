<!DOCTYPE html>
<html>
<head>
    <title>Sample Web Page</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { 
            box-sizing: border-box; 
            outline: none; 
            margin: 0;
            padding: 0;
        } 

        body {
            color: #373535;  
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.3;
            margin: 0;
            padding: 0;
            background-color: #fff;
            position: relative;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Left side background image container */
        .left-bg-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 2.85cm;
            height: 100%;
            background: url('OPAL/assets/certs_horizontal_bg.png') no-repeat left top;
            background-size: contain;
            z-index: 1;
        }

        /* Background text in sidebar */
        .bg-text {
            position: absolute;
            top: 20px;
            left: 20px;
            transform: rotate(90deg);
            transform-origin: left top;
            color: #fff;
            font-size: 28px;
            white-space: nowrap;
        }

        /* Main content wrapper with left margin to avoid overlap with background */
        .main-content {
            position: relative;
            margin-left: 2.85cm;
            width: calc(100% - 2.85cm);
            min-height: 100vh;
            z-index: 2;
            background: #fff;
            padding: 0 2.2cm 0 1.5cm;
        }

        /* Header Section */
        .header-section {
            width: 100%;
            padding-top: 1.9cm;
            margin-bottom: 40px;
        }

        .logo-container {
            float: right;
            width: 30%;
            text-align: right;
        }

        .logo-container img {
            width: 6.2cm;
            height: auto;
            display: block;
            margin-left: auto;
        }

        .year-display {
            padding-right: 90px;
            font-size: 30px;
            line-height: 0.7;
            text-align: right;
            margin-top: 10px;
        }

        .award-header {
            float: left;
            width: 70%;
            font-size: 32px;
            text-align: left;
            padding-top: 40px;
        }

        .gold-text {
            color: #CD9B00;
        }

        /* Project Details */
        .project-details {
            margin-bottom: 40px;
        }

        .project-name {
            color: #CD9B00;
            font-size: 46px;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            line-height: 1.1;
        }

        .company-name {
            color: #373535;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .designer-name {
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* Description Section */
        .description-section {
            margin: 40px 0;
            max-width: 700px;
        }

        .award-description {
            font-size: 24px;
            line-height: 1.4;
        }

        /* Signatures Section */
        .signatures-section {
            margin: 60px 0 40px;
            max-width: 600px;
        }

        .signature-box {
            width: 40%;
            float: left;
            text-align: center;
            margin-bottom: 20px;
        }

        .signature-box:nth-child(2) {
            margin-left: 20%;
        }

        .signature-img {
            width: 100%;
            max-width: 140px;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }

        .signature-line {
            width: 80%;
            border: 1px solid #000;
            margin: 10px auto;
        }

        .signature-name {
            font-size: 16px;
            line-height: 1.3;
        }

        /* Footer Section */
        .footer-section {
            clear: both;
            text-align: right;
            padding-top: 40px;
            margin-bottom: 40px;
        }

        .footer-year {
            color: #000;
            font-size: 26px;
            margin-bottom: 5px;
        }

        .footer-website {
            color: #CE9C04;
            font-size: 16px;
        }

        /* Utility Classes */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .full-width {
            width: 100%;
        }

        /* Print Styles */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .main-content {
                margin-left: 2.85cm;
                padding: 0 2cm 0 1.5cm;
            }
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
$year = (isset($meta_values['Winner year']) && !empty($meta_values['Winner year'])) ? $meta_values['Winner year'] : '2024';
?>
    <!-- Left Background Image -->
    <div class="left-bg-container">
        <div class="bg-text"><!-- PLATINUM --></div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Header -->
        <div class="header-section clearfix">
            <div class="logo-container">
                <img src="OPAL/assets/logo.png" alt="Logo" />
                <div class="year-display"><?php echo esc_html($year); ?></div>
            </div>
            <div class="award-header">
                2024 <span class="gold-text">ARCHITECTURAL DESIGN OF THE YEAR</span>
            </div>
        </div>
        <!-- Project Information -->
        <div class="project-details">
            <h1 class="project-name"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title Goes Here'; ?></h1>
            <div class="company-name"><?php echo (isset($meta_values['Organization']) && !empty($meta_values['Organization'])) ? $meta_values['Organization'] : 'Organization'; ?></div>
            <div class="designer-name"><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Designer Name'; ?></div>
        </div>

        <!-- Award Description -->
        <div class="description-section">
            <p class="award-description">
                THE JURY PANEL OF THE OPAL AWARD CERTIFIES THAT THE PROJECT
                <span class="gold-text">CASA AV</span> IN CATEGORY OF 
                <span class="gold-text"><?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'ARCHITECTURAL DESIGN'; ?></span> HAS BEEN
                SELECTED AS A <span class="gold-text">2024 ARCHITECTURAL DESIGN OF THE YEAR</span>
            </p>
        </div>

        <!-- Signatures -->
        <div class="signatures-section clearfix">
            <div class="signature-box">
                <img src="OPAL/assets/farmaniSign_large.jpg" alt="Hossein Farmani Signature" class="signature-img" />
                <hr class="signature-line">
                <p class="signature-name">Hossein Farmani<br />Co-founder</p>
            </div>
            
            <div class="signature-box">
                <img src="OPAL/assets/jesperSign.jpg" alt="Jesper Thomsen Signature" class="signature-img" />
                <hr class="signature-line">
                <p class="signature-name">Jesper Thomsen<br />Co-founder</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-section">
            <p class="footer-year"><?php echo esc_html($year); ?> OPAL AWARD</p>
            <p class="footer-website">www.outstandingpropertyaward.com</p>
        </div>
    </div>

    <script>
        // If you need to dynamically set the year
        document.addEventListener('DOMContentLoaded', function() {
            // Replace $year with actual year if needed
            const yearElements = document.querySelectorAll('.year-display, .footer-year');
            const currentYear = new Date().getFullYear();
            
            yearElements.forEach(element => {
                if (element.textContent === '<?php echo esc_html($year); ?>') {
                    element.textContent = currentYear;
                }
            });
        });
    </script>
</body>
</html>