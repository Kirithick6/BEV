<?php	
    // include("../../Common.php");
	// include(DBCONNECTION);
	// include(PASSWORDPOLICYAPI);
	// include("/var/www/html/itaforms/globalAPIs/dataFilters/xss_filter.php");
	// include("/var/www/html/itaforms/globalAPIs/commonFn/utils.php");
	// include("/var/www/html/itaforms/forms/AUTDEC/api/graph_mailer.php");
	// $validator = new XSSFilter();
	// $ob = new LoginWithCaptcha($__con,$validator);
	// $ob->updatepassword(); 
	// exit;

	include("../../Common.php");
	include(DBCONNECTION);
	include("/var/www/html/vfseu_mioot/globalAPIs/admin/v1.1/password_policy.php"); 
	$validator = new XSSFilter();
	$ob = new Login($__con,$validator);
	$ob->updatepasswordEnckey(1); 
	exit;

?>

