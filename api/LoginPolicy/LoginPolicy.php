<?php
	include("../../Common.php");
	include(DBCONNECTION);
	include("/var/www/html/vfseu_mioot/globalAPIs/admin/v1.1/password_policy.php"); 
	//include("/var/www/html/vfseu_mioot/globalAPIs/dataFilters/xss_filter.php");
	//include("/var/www/html/vfseu_mioot/globalAPIs/commonFn/utils.php");
	$validator = new XSSFilter();
	$ob = new Login($__con,$validator);
	//$ob->sendOTP(); 
	$ob->adminLogin_password_policy_bev(); 
	exit;
?>


