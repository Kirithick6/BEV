<?php
	// ini_set('display_errors',1);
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
				
				
				$Query="SELECT * FROM admin_sessions WHERE session_id = :TmSessionID AND session_token = :TempSesstoken AND login_status=1";
				$QParam_Temp=array();
				$QParam_Temp[":TmSessionID"]=$sessionId;
				$QParam_Temp[":TempSesstoken"]=$sessionToken;
				$TempResult=ExcuteReader($dbConn,$Query,$QParam_Temp);

				if (count($TempResult)==0)
				{
					
					header("Location:index.php?id=5");
					//exit;
				}
				
				$currentTimestamp = time();
				$num = mt_rand(100000,999999); 
  
				$fileName=$currentTimestamp."_".$num.".jpeg";
				
				$userId=$TempResult[0]["user_id"];
				
				$Query="INSERT INTO adminuploadfile_log(session_id,user_id,file_name,added_on) VALUES(:sId,:userId,:fName,NOW())";
				
				ExecuteNonQuery($dbConn,$Query,["sId"=>$sessionId,"userId"=>$userId,"fName"=>$fileName]);
				
				
				$dbConn = NULL;
				
				$tempImage=isset($ReqBody["image_str"]) ? XSSFilter($ReqBody["image_str"]) : NULL;
				
				$b64 = preg_replace('#^data:image/[^;]+;base64,#', '', $tempImage);
				
				$isOk=b64ToImage($b64,2);                   // Original Image save here
				
				if($isOk)
				{
					//$rtnValue=removeBG($fileName,1);              // Working version
					
					//$rtnValue=removeBGMiootLatest($fileName,1,"JPEG");     // Mioot Latest BG Remover [ 11th Aug 2025 ]
					
					//$rtnValue=removeBGMiootAI($fileName,1,"JPG");     // Mioot AI BG Remover [ 28th Nov 2025 ]

					writeLog("StartedToCall :");

					
					$rtnValue=removeBGVFS($fileName,1);		    // VFS BG Remover [ 29th Sep 2026]

					writeLog("EndCall :");


					
					$isOk=b64ToImage($rtnValue,0);                   // Background Removed Image save here
					
					$filePath="../tempImage/".$fileName;
					
					//$isOKProceed=BGSetImage($filePath);		    // WhiteBG Set also comment 11th Aug 2025
					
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
		function writeLog($message)
		{
			$currentDate = date("dmy",strtotime('now'));
			$filename = "Logs_".$currentDate.'.txt';
			$date =@date('d-M-Y H:i:s');
			$path='logs/';
			$file= $path.$filename;
			$lineBreak = "\r\n";
			$file_open = fopen($file,"a+");
			$file_write = fwrite($file_open,$date.' :: '.$message.' :: '.$lineBreak);
	
			fclose($file_open);
		}
		
		header('Content-type: application/json');
		echo json_encode($returnArr);	
			
	
	
	
	
	
	
	
?>
