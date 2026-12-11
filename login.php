<?php
ini_set("display_errors",1);
	include_once("requestHandlr.php");
	include_once("utils.php");
	include_once("dbconAdmin.php");
	include_once("dbQuery.php");
	//include_once("../errorLogFile.php");

	
	
	$ObjRequestDataHeader2 = json_decode($ObjRequestData->HeaderData );
	

	//print_r($ObjRequestDataHeader2->sessionToken);
	//echo ",2<hr/>";   
	 
	$ObjRequestDataInput2 = json_decode($ObjRequestData->InputData,true );
	if(isset($ObjRequestDataInput2['username'])) $TmpUserName = trim(XSSFilter($ObjRequestDataInput2['username'])); else $TmpUserName = '';
	if(isset($ObjRequestDataInput2['password'])) $TmpPassword = trim(XSSFilter($ObjRequestDataInput2['password'])); else $TmpPassword = '';
	// print_r($ObjRequestDataInput2["session_id"]);
	//$TmpUserName = $ObjRequestDataInput2["username"];
	//$TmpPassword = $ObjRequestDataInput2["password"];
	
	
	
	//echo ",4<hr/>"; 
	$myip=$_SERVER['REMOTE_ADDR'];			 
	$ipint = ip2long($myip); 
	//$TmpUserName = "dev3"; 
	//errorlog("Login:23",$myip.",".print_r($ObjRequestDataInput2,true));
	// errorlog("Login:23",$myip.",".$TmpUserName.",".$TmpPassword);
	$Temp1 = GetDBConnection();
	
	//print_r($Temp1);
	//exit;
	//echo "<hr/>";	 
	
	//echo "SSID".
	$SessToken=GenerateSessToken();


	$TempQry = GetLoginQry($TmpUserName,$TmpPassword,$SessToken,$myip); 
	

	//echo "<hr/>";
	$TempResults = GetDBData($Temp1,$TempQry);
	//errorlog("Login:35",var_dump("data",$TempResults));

	$result_arr = array();
	
	if (count($TempResults)==0)
	{
		//errorlog("Login:51",'NO-Rec-Found');

		$result_arr["status"] = 204;
		$result_arr["msg"] = "NOF";
		die (json_encode( $result_arr));
	}



	// if ($TempResults[0]["password"]!=$TmpPassword)
	// {
	// 	$result_arr["status"] = 3;
	// 	$result_arr["msg"] = "INVALID";
	// 	die (json_encode( $result_arr));
	// }

	
	 //print_r($TempResults[0]["user_id"]);
	
	
	$result_arr["status"] = 1;
	$result_arr["msg"] = "OK";
	$result_arr["SessTkn"] = $SessToken;
	$TempUserId = $TempResults[0]["user_id"];
	
	$result_arr["UsrId"] = $TempUserId;
	//$result_arr["fName"] = $TempResults[0]["first_name"];
	//$result_arr["lName"] = $TempResults[0]["last_name"]; 
	$result_arr["SessId"] = $TempResults[0]["session_id"];

	print_r(json_encode( $result_arr));
	
	

?>