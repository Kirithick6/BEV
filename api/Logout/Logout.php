<?php

	include("../../Common.php");
	include("../commonFns.php");
	include(DBCONNECTION);
	include(LOGINAPI);
	$login = new Login($__con,true);
	$res = json_decode($login->logOut($_POST),true);
	if($res['status']==1){
		header("Location:".REDIRECT_URL);
		exit;
	}
	exit;

?>
