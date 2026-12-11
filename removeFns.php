<?php

	function removeBG($fileName)
	{
		global $uploadImageUrl,$url;
		
		$imageUrl="";
		
		if($type==1)
			$imageUrl = $uploadImageUrl."original_".$fileName;
		else
			$imageUrl = $uploadImageUrl."watermark_".$fileName;
					
		$tempUrl = $url.$imageUrl;
		
		$rtnValue=callAPI($tempUrl);
		
		return $rtnValue;
	
	}
	function b64ToImage($b64,$isWM)
	{
		global $sessionId,$fileName,$ext;
		
		$bin="";
		$IsOk=true;
		
		try
		{
		
			/*if($isWM!=0)
				$bin = base64_decode($b64);
			else
			$bin=$b64;*/
		
			$bin = base64_decode($b64);
			
			$size = getImageSizeFromString($bin);
			
			/*if (empty($size['mime']) || strpos($size['mime'], 'image/') !== 0) {
				$status=4;
				
				//errorlog("upload",$b64);
				
				return false;
			}
			else
			{*/
				
				$mime=$size['mime'];
				
				$ext = substr($size['mime'], 6);
				
				$filePath="../tempImage/".$fileName;
				
				file_put_contents($filePath,$bin);    // File Save Here
				
				//if($isWM==0)	
					//changeImageDpi($filePath);
				
				return true;
			//}
		}
		catch( Throwable $e)
		{
			$IsOk=false;
			echo $msg = $e->getMessage();
			//errorlog("uploadFile","RemoveFns Throw :".$msg);
		}
		catch(Exception $err)
		{
			$IsOk=false;
			//errorlog("uploadFile","RemoveFns Exception :".$err);
		
		}
		return $IsOk;
	
	}
	function resize_imagejpg($file, $w, $h) {
	   list($width, $height) = getimagesize($file);
	   $src = imagecreatefromjpeg($file);
	   $dst = imagecreatetruecolor($w, $h);
	   imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $width, $height);
	   return $dst;
	}
	
	
   function changeImageDpi($filename)
	{
			$dpi = 300;
			$image = file_get_contents($filename);
			$image = substr_replace($image, pack("Cnn", 0x01, $dpi, $dpi), 13, 5);
			file_put_contents($filename, $image);
			
		
	}
	











?>