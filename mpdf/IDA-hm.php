<!DOCTYPE html>
<html>
<head>
    <style>
        /* Reset all margins and paddings */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Common styles */
        .wrap.gold {
            width: 200mm; /* 200mm content + 8mm border (4mm each side) */
            height: 300mm; /* 300mm content + 8mm border (4mm each side) */
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        .bg-image {
            text-align: center;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
            min-height: 0;
        }
        
        .bg-image img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        
        .details {
            width: 100%;
            border-top: 3px solid#b7c09b;;
            padding-top: 15mm;
            margin-top: 15mm;
            flex-shrink: 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        td {
            vertical-align: top;
            padding: 8px 0;
        }
        
        td:first-child {
            padding-right: 25px;
        }
        
        h2 {
            font-family: 'helvetica neue', helvetica, arial, sans-serif;
            font-size: 16px;
            color: #45474a;
            text-transform: uppercase;
            margin: 0 0 5px 0;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        
        span, h4 {
            font-family: 'helvetica neue', helvetica, arial, sans-serif;
            font-size: 15px;
            color: #45474a;
            display: block;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        h4 {
            font-weight: normal;
            margin: 5px 0 15px 0;
        }
        
        .award-type {
            font-size: 16px !important;
            color: #808080 !important;
            font-weight: normal !important;
        }
        
        br {
            display: block;
            margin: 8px 0;
            content: "";
        }
        
        .wrap.gold, table, tr {
            page-break-inside: avoid;
        }
        
        .wrap.gold {
            page-break-after: always;
        }
        
        /* Screen preview */
        @media screen {
            body {
                background: #f5f5f5;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 20px;
            }
            
            .wrap.gold {
                background: white;
                border: 4mm solid#b7c09b;;
                padding: 15mm;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
        }
        
        /* Print - for EXACT 20×30cm GOLD border */
        @media print {
            @page {
                size: 200mm 300mm; /* EXACT size of the gold rectangle */
                margin: 0mm; /* No margins at all */
                padding: 0mm;
            }
            
            body {
                margin: 0;
                padding: 0;
                width: 200mm;
                height: 300mm;
                background-color:#b7c09b;; /* KEY CHANGE: Gold background fills any gaps */
                overflow: hidden;
            }
            
            /* This creates a 20×30cm GOLD border rectangle */
            .wrap.gold {
                margin: 0;
                padding: 15mm;
                background: #fff;
                border: 4mm solid#b7c09b;;
                /* The rectangle now fills the entire page */
                width: 200mm;
                height: 300mm;
                position: absolute;
                top: 0;
                left: 0;
            }
            
            body > *:not(.wrap.gold) {
                display: none;
            }
            
            .award-type {
                color: #808080 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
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
    <div class="wrap gold">
        <div class="bg-image">
            <img src="IDA/asset/ida_honourable.png" alt="Award Logo"/>
        </div>
        
        <div class="details">
            <table>
                <tr>
                    <td width="50%">
                        <h2>AWARD</h2>
                        <span class="award-type">IDA <?php echo (isset($meta_values['Year']) && !empty($meta_values['Year'])) ? $meta_values['Year'] : 'Year'; ?> <?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Prize'; ?></span>
                        
                        <h2>UNIVERSITY</h2>
                        <span class="award-type"><?php echo (isset($meta_values['Organization']) && !empty($meta_values['Organization'])) ? $meta_values['Organization'] : 'University Name'; ?></span>
                        
                        <h2>WINNING DESIGNER</h2>
                        <span class="award-type"><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Lead Design'; ?></span>
                    </td>
                    
                    <td width="50%" style="border-left: 2px solid#b7c09b;;padding-left:40px;">
                        <h2>CATEGORY</h2>
                        <span class="award-type"><?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'Category'; ?></span>
                        
                        <h2>PROJECT NAME</h2>
                        <span class="award-type"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title'; ?></span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>