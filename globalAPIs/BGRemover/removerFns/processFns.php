<?php
	
	function ToSaveImage($b64,$fileName)
	{
		$isOk=b64ToImage($b64,2);                   // Original Image save here
		
		if($isOk)
		{
			$rtnValue=removeBG($fileName,1);
		
			$isOk=b64ToImage($rtnValue,0);                   // Background Removed Image save here
			
			return $isOk;
		}
		else
			return false;
	}
	function getExtensionFromBase64($base64String) {
			
			if (preg_match('/^data:(.*);base64,/', $base64String, $matches)) {
				$mimeType = $matches[1];
			$mimeMap = [
					'image/jpeg' => 'jpg',
					'image/png' => 'png',
					'image/gif' => 'gif',
					'image/bmp' => 'bmp'
				];
				
				if($mimeMap[$mimeType])
					return true;
			}

			return false; // Not a valid data URI format
	}
	function removeBG($fileName,$type)
	{
		global $uploadImageUrl,$statusCode;
		
		$imageData="";
		
		if($type==1)
			$imageUrl = UimageURL."original_".$fileName;
		else
			$imageUrl = UimageURL."watermark_".$fileName;
		
		//errorlog("uploadFile","FilePath : ".$imageUrl);
		
		//$imageUrl=UimageURL.$fileName;
				
		$payload = array("image_url" => $imageUrl);
		
		$rtnValue=callAPI(KEY,$payload);
		
		return $rtnValue;
		
		
	
	}
	function removeBGMiootLatest($fileName,$type,$extFormat)
	{
		//global $LImgPath;
		$imageData="";
		
		$apiURL="http://pgr.mioot.com:8000/remove-background/";
		
		if($type==1)
			$imageUrl = LImgPath."original_".$fileName;
		else
			$imageUrl = LImgPath."watermark_".$fileName;
		
		$params=["bg_color" => "white","width" => null,"height" => null,"dpi" => 512,"output_format" => $extFormat];
		
		$payload = [
			'file' => new CURLFile($imageUrl, mime_content_type($imageUrl), basename($imageUrl)),
			'params' => json_encode($params)
			];
		
		$rtnValue=callAPIMioot($payload,$apiURL);
		
		return $rtnValue;
		
	}
	function removeBGMiootAI($fileName,$type,$extFormat,$bgColour="white")
	{
		//global $LImgPath;  //28th Nov 2025
		$imageData="";
		
		$apiURL="http://34.192.113.24/remove-background/";
		
		if($type==1)
			$imageUrl = LImgPath."original_".$fileName;
		else
			$imageUrl = LImgPath."watermark_".$fileName;
		
		/*$params=["background" => $bgColour,"width" => null,"height" => null,"dpi" => 512,"output_format" => $extFormat];
		
		$payload = [
			'file' => new CURLFile($imageUrl, mime_content_type($imageUrl), basename($imageUrl)),
			'params' => json_encode($params)
			]; */
			
		$payload = [
			'file' => new CURLFile($imageUrl, mime_content_type($imageUrl), basename($imageUrl)),
			'background' => 'white'
			
		];
			
		
		
		$rtnValue=callAPIMioot($payload,$apiURL);
		
		return $rtnValue;
		
	}
	function removeBGVFS($fileName,$type,$bgColour="WHITE")
	{
		
		$imageData="";
		$imageUrl="";
		
		//$apiURL="https://idp-uat.vfsai.com:9443/eta/v2/photo/modify?stakeholder=mioot&remove_background=true&bg_color=".$bgColour."&from_country=MIO&to_country=MIO";


		$apiURL="https://idp-prod.vfsai.com:9443/evisa/v1/photo/modify?stakeholder=MIOOT&bg_color=WHITE";

		
		if($type==1)
			$imageUrl = LImgPath."original_".$fileName;
		else
			$imageUrl = LImgPath."watermark_".$fileName;
		
		//$header=['Authorization: Bearer EgL2icGjUFEdSHY3pSSZDTEX@5i6Mz%q','Content-Type: multipart/form-data'];  // UAT

		//echo $imageUrl;

		$header=['Authorization: Bearer WKeMQPcwCgwkHKxB5K42ZJHYC54XCmkm'];

		
		$payload = ['file' => new CURLFile($imageUrl, mime_content_type($imageUrl), basename($imageUrl))];
		
		//print_r($payload);
			
		$rtnValue=callAPIDyn($apiURL,$header,$payload);
		
		//print_r($rtnValue);
		
		$b64Str="";
		
		$JSON=json_decode($rtnValue,true);
		
		//print_r($JSON);
		
		if($JSON["success"]==true)
		{
			$b64Str=$JSON["image"];
			$b64Str = preg_replace('/^data:[^;]+;base64,/', '', $b64Str);
			$b64Str = base64_decode($b64Str);
			
		}
		
		return $b64Str;
		
	}
	function removeBGMioot($fileName,$type)
	{
		global $uploadImageUrl,$headers,$statusCode;
		
		$imageData="";
		
		if($type==1)
			$imageUrl = LImgPath."original_".$fileName;
		else
			$imageUrl = LImgPath."watermark_".$fileName;
		
		$payload = [
			'file' => new CURLFile($imageUrl, mime_content_type($imageUrl), basename($imageUrl)),
			'max_size_mb' => '',
			'bg_color' => '',
			'resolution_dpi' => '',
			'output_format' => 'PNG',
		];
		
		$rtnValue=callAPI($payload,apiUrl);
		
		return $rtnValue;
		
		
	
	}

	function removeBGBira($fileName,$type)
	{
		global $uploadImageUrl,$headers,$statusCode;
		
		$imageData="";
		
		if($type==1)
			$imageUrl = UimageURL."original_".$fileName;
		else
			$imageUrl = UimageURL."watermark_".$fileName;
		
		//errorlog("uploadFile","FilePath : ".$imageUrl);
		
		//$imageUrl=UimageURL.$fileName;
				
		$payload = array("image_url" => $imageUrl);
		
		$rtnValue=callAPI($headers,$payload,apiUrl);
		
		if($type!=1)
			errorlog("uploadFile","ApiResponse : ".$rtnValue." : ".$statusCode);
		
		//if($statusCode==OK)
		//{
			$json=json_decode($rtnValue,true);
			
			$rUrl=$json["result_url"];
			
			$imageData = file_get_contents($rUrl);
			
			if($type!=1)
				errorlog("uploadFile","ApiResponse : ".$imageData);
		//}
		
					
		return $imageData;
	
	}
	function b64ToImage($b64,$isWM)
	{
		global $fileName;
		
		$bin="";
		$IsOk=true;
		
		try
		{
		
			
			if($isWM>0)
				$bin = base64_decode($b64);
			else
				$bin=$b64;
			
			$filePath="";
			
			if($isWM==1)
				$filePath="../tempImage/watermark_".$fileName;
			else if($isWM==2)
				$filePath="../tempImage/original_".$fileName;
			else
				$filePath="../tempImage/".$fileName;
			
			if(file_put_contents($filePath,$bin))    // File Save Here
				return true;
			else
				return false;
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
		return $isOk;
	
	}
	function removeExtrasFromBase64($imgStr)
	{
		return  preg_replace('#^data:image/[^;]+;base64,#', '', $imgStr);
	}
	











?>