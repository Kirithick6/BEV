<?php
error_reporting(E_ALL); 
ini_set("display_errors",1);
	include_once("requestHandlr.php");
	include_once("utils.php");
	//include_once("dbconAdmin.php");
	include_once("DBProcess/DBConnection.php");
	include_once("DBProcess/DBActions.php");
	include_once("DBProcess/DBQueries.php");
	include_once("dbQuery.php");

//	include_once("checkSession.php");
	//$ObjRequestDataHeader2 = json_decode($ObjRequestData->HeaderData ); 
//	$TempSessId = ($ObjRequestDataHeader2->sessionid);

	$ObjRequestDataInput2 = json_decode($ObjRequestData->InputData,true );
	if(isset($ObjRequestDataInput2['emailid'])) $emailid = trim(XSSFilter($ObjRequestDataInput2['emailid'])); else $emailid = '';
	if(isset($ObjRequestDataInput2['From_Date'])) $From_Date = trim(XSSFilter($ObjRequestDataInput2['From_Date'])); else $From_Date = '';
	if(isset($ObjRequestDataInput2['To_Date'])) $To_Date = trim(XSSFilter($ObjRequestDataInput2['To_Date'])); else $To_Date = '';
	if(isset($ObjRequestDataInput2['keyword'])) $keyword = trim(XSSFilter($ObjRequestDataInput2['keyword'])); else $keyword = '';
	if(isset($ObjRequestDataInput2['sesstoken'])) $sesstoken = trim(XSSFilter($ObjRequestDataInput2['sesstoken'])); else $sesstoken = '';
	if(isset($ObjRequestDataInput2["sessid"])) $sessid=(int)XSSFilter($ObjRequestDataInput2["sessid"]); else $sessid=0;
	if(isset($ObjRequestDataInput2["countryId"])) $countryId=(int)XSSFilter($ObjRequestDataInput2["countryId"]); else $countryId=0;
    $fromdate=ConvertDate($From_Date)." 00:00:00";
    $todate=ConvertDate($To_Date)." 23:59:59"; 	
	$tempArray1 = array(); 
	$tempArray1=[];
	$result_arr = array();	
	//$Temp1 = GetDBConnection(); 
	$dbConn = GetPDOConnection();	
	// $TempQry_session = GetSession($sessid,$sesstoken);
	// $TempResults_session = GetDBData($Temp1,$TempQry_session);
	//$Query=GetSession_Prepared();
	$Query="SELECT * FROM admin_sessions WHERE session_id = :TmSessionID AND session_token = :TempSesstoken AND login_status=1";
	$QParam_Temp=array();
	$QParam_Temp[":TmSessionID"]=$sessid;
	$QParam_Temp[":TempSesstoken"]=$sesstoken;
	$TempResults_session=ExcuteReader($dbConn,$Query,$QParam_Temp);	
	if (count($TempResults_session)==0){	
		$result_arr["status"] = 440;
		$result_arr["msg"] = "session expired";
		die (json_encode( $result_arr));
	}
	// $TempQry = GetRequestList($emailid,$fromdate,$todate,$keyword,$countryId);	
	// $TempResults = GetDBData($Temp1,$TempQry);
	$Query = GetRequestList_Prepared();	
	$QParam_search=array();
	$QParam_search[":emailid"]=$emailid;
	$QParam_search[":fromdate"]=$fromdate;
	$QParam_search[":todate"]=$todate;
	$QParam_search[":keyword"]=$keyword;
	$QParam_search[":countryId"]=$countryId;
	$TempResults=ExcuteReader($dbConn,$Query,$QParam_search);		
	if (count($TempResults)==0)
	{	
		$result_arr["status"] = 204;
		$result_arr["msg"] = "nof";
		die (json_encode( $result_arr));
	}

	for ($i = 0; $i < count($TempResults); $i++) {
			$objTemp9 = new TempData1();
			$objTemp9->request_id= $TempResults[$i]['request_id'];
			$objTemp9->applicant_name= $TempResults[$i]['applicant_name'];
			$objTemp9->email_id= $TempResults[$i]['email_id'];
			$objTemp9->file_name= $TempResults[$i]['file_name'];
			$objTemp9->submittedOn= $TempResults[$i]['submitted_on'];
			$objTemp9->countryName= $TempResults[$i]['country_name'];
			$tempArray1[] = $objTemp9;  
	}

	$result_arr["status"] = 200;
	$result_arr["msg"] = "OK";	
	$result_arr["data"] = $tempArray1;
	print_r(json_encode($result_arr));

	function SendData1($argTempArray)
	{	 
		echo json_encode($argTempArray);	
	}		
		
	class TempData1
	{	
		public $request_id;
		public $applicant_name;
		public $email_id;
		public $file_name;
		public $submittedOn;
		public $countryName;
		
	}
	// function ConvertDate($sql_date)
	// {
	// 	$date=strtotime($sql_date);
	// 	$return_date=date('Y-m-d', $date);
	// 	return $return_date;
	// }
	
	?>