<?php
		$watermark="";
		$im="";
		$dest_image="";
		$posx="";
		$posy="";
		$width="";
		$height="";
		
		
		function setdsaveImage($tempImage,$sessionId)
		{
			global $status,$fileName;
			global $watermark;
			global $im;
			global $dest_image,$posx,$posy,$width,$height;
			
		
			$isContinue=b64ToImage($tempImage,1);
			
			//errorlog("upload","File Name : ".$fileName);
			
			if($isContinue)
			{
				
					// Load the stamp and the photo to apply the watermark to
					//$watermark = imagecreatefrompng('watermark_vfs.png');
					
					$watermark = imagecreatefrompng(WMImage);
					
					$filePath="../tempImage/watermark_".$fileName;
					
					//$filePath=WMImage;
					
					$im = imagecreatefromjpeg($filePath);
					
					//$im = imagecreatefrompng($filePath);
					
					/*if(($ext=="jpeg")||($ext=="jpg"))
						$im = imagecreatefromjpeg($filePath);
					else if($ext=="png")
						$im = imagecreatefrompng($filePath);
					else if($ext=="gif")
						$im = imagecreatefromgif($filePath);
					else if($ext=="bmp")
						$im = imagecreatefrombmp($filePath);*/
					
					
					calculatedsetSize(2,2,5);   // Top Print
			
					# Copy the resized stamp image onto the photo
					imagecopy( $im, $dest_image, round( $posx ), round( $posy ), 0, 0, $width, $height );
					
					
					calculatedsetSize(2,5,2);   // Middle Print
					
					imagecopy( $im, $dest_image, round( $posx ), round( $posy ), 0, 0, $width, $height );
					
					
					/*if(($ext=="jpeg")||($ext=="jpg"))
						imagejpeg($im,$filePath);
					else if($ext=="png")
						imagepng($im,$filePath);
					else if($ext=="gif")
						imagegif($im,$filePath);
					else if($ext=="bmp")
						imagebmp($im,$filePath);*/
						
					//imagepng($im,$filePath);
					
					imagejpeg($im,$filePath);
					imagedestroy($im);
					imagedestroy($watermark); 
							
					return true;
				}
				else
					return false;
			}
			
		function calculatedsetSize($position,$position1,$position2)
		{
			global $watermark;
			global $im;
			global $dest_image,$posx,$posy,$width,$height;
			
			# get the height/width of the watermark image
			$sx = imagesx( $watermark );
			$sy = imagesy( $watermark );
			$sximg = imagesx( $im );
			
			
			# very important - aspect ratio of the watermark!!!
			$ratio=$sx / $sy;
			
			# percentage of the size( 5% )
			$percent = 50 / 100; # 5% as per question     // Increase size of the water mark image
			
			
			
			# Determine new sizes for the watermark.
			# The width will be 5% of the background width
			# but the height will be the respective proportion
			# of the background height based upon the aspect
			# ratio of the watermark!
			
			$width = $sximg * $percent;
			$height = $width / $ratio;
			
			//2,5
			
			# Determine the position the watermark on the background image and
			# use the new sizes of watermark as part of the centre calculations!
			$posx = round( imagesx( $im ) / $position ) - round( $width / $position1 );
			$posy = round( imagesy( $im ) / $position2 ) - round( $height / $position1 );
			
			
			# Create the final resized watermark stamp
			$dest_image = imagecreatetruecolor( $width, $height );
			
			# keeps the transparency of the picture
			imagealphablending( $dest_image, false );
			imagesavealpha( $dest_image, true );
			
			
			# resizes the stamp
			imagecopyresampled( $dest_image, $watermark, 0, 0, 0, 0, $width, $height, $sx, $sy );
		
		}
		
?>