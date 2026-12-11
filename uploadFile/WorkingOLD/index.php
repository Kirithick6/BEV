<?php
	
	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	
	//include("../dbconAdmin.php");
	include_once("../DBProcess/DBConnection.php");
	include_once("../DBProcess/DBActions.php");
	include_once("../DBProcess/DBQueries.php");
	include("../dbQuery.php");
	include("removeFns.php");
	include("apiParam.php");
	
	
	 $returnArr=array();
	 $errMessage="";
	 $fileName="";
	
	
	try
	{
				$ReqBody = json_decode(file_get_contents("php://input"),true);
				
				
				//$link = GetDBConnection();
				$dbConn = GetPDOConnection();

				
				$sessionId=isset($ReqBody["sessionId"]) ? XSSFilter($ReqBody["sessionId"]) : NULL;
				$sessionToken=isset($ReqBody["sessionToken"]) ? XSSFilter($ReqBody["sessionToken"]) : NULL;
				
				//$TempResult = GetDBData($link,GetSession($sessionId,$sessionToken));
				//$Query=GetSession_Prepared();
				$Query="SELECT * FROM admin_sessions WHERE session_id = :TmSessionID AND session_token = :TempSesstoken";
				$QParam_Temp=array();
				$QParam_Temp[":TmSessionID"]=$sessionId;
				$QParam_Temp[":TempSesstoken"]=$sessionToken;
				$TempResult=ExcuteReader($dbConn,$Query,$QParam_Temp);

	
				if (count($TempResult)==0)
				{
					
					header("Location:index.php?id=5");
					//exit;
				}
				//mysqli_close($link);
				$dbConn = NULL;
				
				$tempImage=isset($ReqBody["image_str"]) ? XSSFilter($ReqBody["image_str"]) : NULL;
				
				$b64 = preg_replace('#^data:image/[^;]+;base64,#', '', $tempImage);
				
				$currentTimestamp = time();
				$num = mt_rand(100000,999999); 
  
				$fileName=$currentTimestamp."_".$num.".jpeg";
				
				$isOk=b64ToImage($b64,2);                   // Original Image save here
				
				if($isOk)
				{
					$rtnValue=removeBG($fileName);
					
					$isOk=b64ToImage($rtnValue,0);                   // Background Removed Image save here
					
					$filePath="../tempImage/".$fileName;
					
					$isOKProceed=BGSetImage($filePath);
					
					if($isOk)
					{
						$returnArr["status"]=1; 
						$returnArr["fileName"]=$fileName; 
						$returnArr["imageStr"]=base64_encode($rtnValue);
					}
					else
						$returnArr["status"]=2; 
				}
				else
					$returnArr["status"]=2; 
				
			
			header('Content-type: application/json');
			 echo json_encode($returnArr);	
			
		}
		catch(Exception $err)
		{
			 $returnArr["status"]=4;  //Server Error
			 //errorlog("uploadFile","RemoveFns Throw :".$err);
		}
		catch( Throwable $e)
		{
			$returnArr["status"]=4;  //Server Error
			$msg = $e->getMessage();
			//errorlog("uploadFile","RemoveFns Throw :".$msg);
		}
		
	function callAPI($headers,$body,$url)
	{		
			$json_response="";
			try
			{
				$curl=curl_init();
				curl_setopt($curl, CURLOPT_URL, $url);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
				curl_setopt($curl, CURLOPT_HEADER, false);
				curl_setopt($curl, CURLOPT_POST, true);
				curl_setopt($curl, CURLOPT_POSTFIELDS, $body );
				$json_response=curl_exec($curl);
				$status=curl_getinfo($curl, CURLINFO_HTTP_CODE);
			
				curl_close($curl);
				
				//print_r($json_response);
			}
			catch (HttpException $ex)
			{
				echo $ex;
			}
			
			return $json_response;
	}
	function BGSetImage($imagedPath)
	{
		// Load the transparent image
		$transparentImage = imagecreatefrompng($imagedPath);

		// Get the dimensions of the image
		$width = imagesx($transparentImage);
		$height = imagesy($transparentImage);

		// Create a new image with a white background
		$newImage = imagecreatetruecolor($width, $height);
		$white = imagecolorallocate($newImage, 255, 255, 255); // White color

		// Fill the new image with white
		imagefill($newImage, 0, 0, $white);

		// Copy the transparent image onto the new image with white background
		imagecopy($newImage, $transparentImage, 0, 0, 0, 0, $width, $height);

		// Save the new image with white background
		imagejpeg($newImage, $imagedPath);

		// Free up memory
		imagedestroy($transparentImage);
		imagedestroy($newImage);
	}
	function XSSFilter($string1)
	{ 
	
		$search = array("<", '>', '&lt;','&gt;','&#x3C;','&#x3E;',"'","&apos;","&#x27;","(",")");
		$replace = array('','','','','','','','','','','');
		
		return str_replace($search, $replace, $string1);
	}

	
	
	
	
	
	
	
?>
