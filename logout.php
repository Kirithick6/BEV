	<?php
	
	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

	session_start();
    //include_once("dbconAdmin.php");
	
	include_once("DBProcess/DBConnection.php");
	include_once("DBProcess/DBActions.php");
	include_once("DBProcess/DBQueries.php");
	include_once("dbQuery.php");
	include_once("utils.php");
	
	if(isset($_POST["Globalsessionid"])) $sessid=(int)$_POST["Globalsessionid"]; else $sessid=0;
    if(isset($_POST["Globalsessiontoken"])) $sesstoken = trim(XSSFilter($_POST["Globalsessiontoken"])); else $sesstoken = '';
		
	
	
	if(!isset($_POST["Globalsessionid"]))
	{
	header('Location: https://vfseu.mioot.com/admin/BEV/');
	exit();	
	}
	
	//$Temp1 = GetDBConnection(); 
	$dbConn = GetPDOConnection();
	// $TempQry_session = GetSession($sessid,$sesstoken);
	// $TempResults_session = GetDBData($Temp1,$TempQry_session);
	$Query=GetSession_Prepared();
	$QParam_Temp=array();
	$QParam_Temp[":TmSessionID"]=$sessid;
	$QParam_Temp[":TempSesstoken"]=$sesstoken;
	$TempResults_session=ExcuteReader($dbConn,$Query,$QParam_Temp);
	
	if (count($TempResults_session)==0)
	{
		
        session_destroy();
		header('Location: https://vfseu.mioot.com/admin/BEV/');
	}

	$LogoutQry = GetLogoutQry_Prepared();
	$QParam_upattempt = [];
	$QParam_upattempt[":TmSessionID"] = $sessid;
	$QParam_upattempt[":TempSesstoken"] = $sesstoken;
	$Result=ExecuteNonQuery($dbConn,$LogoutQry,$QParam_upattempt);
	
	// $TempQry = GetLogoutQry($sessid,$sesstoken);
	// $TempResults = UpdateQry($Temp1,$TempQry); 

	session_destroy();
	header('Location: https://vfseu.mioot.com/admin/BEV/');
	exit();
	
	
	

	?>