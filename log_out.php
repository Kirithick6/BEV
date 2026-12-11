	<?php
	
	session_start();
    include_once("dbconAdmin.php");
	include_once("dbQuery.php");
	include_once("utils.php");
		if(isset($_SESSION["sesstoken"])) $sesstoken = trim(XSSFilter($_SESSION["sesstoken"])); else $sesstoken = '';

	if(isset($_SESSION["sessid"])) $sessid=(int)$_SESSION["sessid"]; else $sessid=0;
	
	
	if(!isset($_SESSION["sessid"]))
	{
	header('Location: https://vfseu.mioot.com/admin/BEV/');
	exit();	
	}
	
	$Temp1 = GetDBConnection(); 
	
	$TempQry_session = GetSession($sessid,$sesstoken);
	$TempResults_session = GetDBData($Temp1,$TempQry_session);
	
	if (count($TempResults_session)==0)
	{
		
        session_destroy();
		header('Location: https://vfseu.mioot.com/admin/BEV/');
	}
	
	$TempQry = GetLogoutQry($sessid,$sesstoken); 

	$TempResults = UpdateQry($Temp1,$TempQry); 
	session_destroy();
	header('Location: https://vfseu.mioot.com/admin/BEV/');
	exit();
	
	
	

	?>