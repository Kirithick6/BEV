<?php 
//ini_set("display_errors",1);
include_once("requestHandlr.php");
	include_once("utils.php");
	include_once("dbconAdmin.php");
	include_once("dbQuery.php");

//	include_once("checkSession.php");
	//$ObjRequestDataHeader2 = json_decode($ObjRequestData->HeaderData ); 
//	$TempSessId = ($ObjRequestDataHeader2->sessionid);

$ObjRequestDataInput2 = json_decode($ObjRequestData->InputData,true );


	if(isset($ObjRequestDataInput2['sesstoken'])) $sesstoken = trim(XSSFilter($ObjRequestDataInput2['sesstoken'])); else $sesstoken = '';

	if(isset($ObjRequestDataInput2["sessid"])) $sessid=(int)$ObjRequestDataInput2["sessid"]; else $sessid=0;
     
	 if(isset($ObjRequestDataInput2["missid"])) $missid=(int)$ObjRequestDataInput2["missid"]; else $missid=0;
	 
	  
  
 
	
	 $tempArray1 = array(); 
	 $tempArray1=[];
		$result_arr = array();
		$result_arr=[];
	$Temp1 = GetDBConnection(); 
	
	$TempQry_session = GetSession($sessid,$sesstoken);
	$TempResults_session = GetDBData($Temp1,$TempQry_session);
	
	if (count($TempResults_session)==0)
	{
		

		$result_arr["status"] = 440;
		$result_arr["msg"] = "session expired";
		die (json_encode( $result_arr));
	}
	

	$TempQry = GetCountryList($missid);



	
	$TempResults = GetDBData($Temp1,$TempQry);
	
	
	

		
	if (count($TempResults)==0)
	{
		

		$result_arr["status"] = 204;
		$result_arr["msg"] = "nof";
		die (json_encode( $result_arr));
	}


	
	
		
		
		for ($i = 0; $i < count($TempResults); $i++) {
			 $objTemp9 = new TempData1();
			 $objTemp9->country_id= $TempResults[$i]['country_id'];
			 $objTemp9->country_name= $TempResults[$i]['country_name'];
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
	
	public $country_id;
	public $country_name;
}



	
	?>