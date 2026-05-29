<!DOCTYPE html>
<html>
	<head>
		<title></title>
		<meta charset="utf-8">
		
		<!-- Outlook Spacing control -->
		<style>
		 .ExternalClass * {line-height: 100%} 
		</style>
		<!-- Outlook Spacing control -->
		
	</head>
	<body style="margin:0;padding:0;">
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
		<table border="0" cellpadding="0" cellspacing="0" width="100%">
			<tbody>
				<tr>
					<td valign="top">
						<table border="0" cellpadding="0" cellspacing="0" width="600px" align="center" style="font-family:Arial;background:#FFFFFF;border:2px solid #000000;padding:15px;margin-top:15px;margin-bottom:15px;">
							<tbody>
								<tr>
									<td valign="top" style="text-align:center;color:#404040;font-size:16px;">
										CERTIFICATE of ACCOMPLISHMENT
									</td>
								</tr>
								<tr>
									<td valign="top" align="center">
										<a href="#"><img src="MIFA/images/cert_logo.png" alt="MITA" width="450px" style="display:block;padding-top:30px;"/></a>
									</td>
								</tr>
								<tr>
									<td valign="top" style="text-align:center;font-family:Arial;font-size:14px;color:#000000;font-weight:bold;padding-top:35px;padding-bottom:35px;">
										2024 <span style="color:#fa0000;"><?php echo (isset($meta_values['Prize']) && !empty($meta_values['Prize'])) ? $meta_values['Prize'] : 'Prize'; ?> </span> Awarded to:<br/>
										<br/>
										<span style="color:#fa0000;font-size:22px;font-weight:normal;"><?php echo (isset($meta_values['Lead Design']) && !empty($meta_values['Lead Design'])) ? $meta_values['Lead Design'] : 'Lead Design'; ?></span><br/>
										<br/>
										Title: <span style="color:#fa0000;"><?php echo (isset($meta_values['Title']) && !empty($meta_values['Title'])) ? $meta_values['Title'] : 'Title'; ?></span><br/>
										<br/>
										CATEGORY: <span style="color:#fa0000;"><?php echo (isset($meta_values['Category']) && !empty($meta_values['Category'])) ? $meta_values['Category'] : 'Category'; ?></span>
									</td>
								</tr>
								<tr>
									<td valign="top" style="font-family:Arial;font-size:18px;color:#000000;text-align:center;padding-bottom:25px;">
										BY THE JURY OF<br/>
										MOSCOW INTERNATIONAL FOTO AWARDS
									</td>
								</tr>
								<tr>                                    
									
                                    <td valign="top">
										<table border="0" cellpadding="0" cellspacing="0" width="100%">
											<tbody>	
												<tr>
													<td valign="bottom" width="280px" align="center" style="font-size:12px;color:#000000;font-weight:bold;">
														<img src="MIFA/images/signature.png" alt="Signature" width="130px" style="display:block;padding-left:40px;"/>	<br/>
														Hossein Farmani
													</td>
													<td valign="bottom" width="280px" style="text-align:center;font-size:12px;font-weight:bold;">
														 
                                                                Date: 02 June 2020
                                                            
													</td>
												</tr>
											</tbody>
										</table>
									</td>
                                    
								</tr>
								<tr>
									<td valign="top" align="center" style="font-size:16px;color:#000000;padding-top:8px;padding-bottom:30px;">
										
										<a href="http://www.Moscowfotoawards.com" style="text-decoration:none;color:#000000;">www.Moscowfotoawards.com</a>
									</td>
								</tr>

                                

							</tbody>
						</table>
					</td>
				</tr>
			</tbody>
			
		</table>
	</body>
</html>