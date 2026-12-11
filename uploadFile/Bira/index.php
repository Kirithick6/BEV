<?php
	include("BGConfig.php");
	include_once("../DBProcess/DBConnection.php");
	include_once("../DBProcess/DBActions.php");
	
	
	
	
	try
	{
				$ReqBody = json_decode(file_get_contents("php://input"),true);
				
				
				
				$dbConn = GetPDOConnection();
				
				//print_r($ReqBody);

				
				$sessionId=isset($ReqBody["sessionId"]) ? (int) $ReqBody["sessionId"] : NULL;
				$sessionToken=isset($ReqBody["sessionToken"]) ? XSSFilter($ReqBody["sessionToken"]) : NULL;
				
				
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
				
				$dbConn = NULL;
				
				$tempImage=isset($ReqBody["image_str"]) ? XSSFilter($ReqBody["image_str"]) : NULL;
				
				$b64 = preg_replace('#^data:image/[^;]+;base64,#', '', $tempImage);
				
				$currentTimestamp = time();
				$num = mt_rand(100000,999999); 
  
				$fileName=$currentTimestamp."_".$num.".jpeg";
				
				$isOk=b64ToImage($b64,2);                   // Original Image save here
				
				if($isOk)
				{
					$rtnValue=removeBG($fileName,1);
					
					$isOk=b64ToImage($rtnValue,0);                   // Background Removed Image save here
					
					$filePath="../tempImage/".$fileName;
					
					$isOKProceed=BGSetImage($filePath);
					
					$imageData = file_get_contents($filePath);
					
					$returnArr["status"]=1; 
					$returnArr["fileName"]=$fileName; 
					$returnArr["imageStr"]=base64_encode($imageData);
					
					
					
					/*if($isOk)
					{
						$returnArr["status"]=1; 
						$returnArr["fileName"]=$fileName; 
						$returnArr["imageStr"]=base64_encode($rtnValue);
					}
					else
						$returnArr["status"]=2; */
				}
				else
					$returnArr["status"]=2; 
				
			
			
		}
		catch(Exception $err)
		{
			 $returnArr["status"]=4;  //Server Error
			 //errorlog("uploadFile","RemoveFns Throw :".$err);
		}
		catch( Throwable $e)
		{
			$returnArr["status"]=4;  //Server Error
			echo $msg = $e->getMessage();
			//errorlog("uploadFile","RemoveFns Throw :".$msg);
		}
		
		header('Content-type: application/json');
		echo json_encode($returnArr);	
			
	
	
	
	
	
	
	
?>
