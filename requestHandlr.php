<?php

header("Access-Control-Allow-Origin: https://vfseu.mioot.com/");
header("Access-Control-Allow-Headers: https://vfseu.mioot.com/");

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (
	// $_SERVER["REQUEST_METHOD"] != "GET" ||
	$_SERVER["REQUEST_METHOD"] != "POST" &&
	$_SERVER["REQUEST_METHOD"] != "OPTIONS"
	)
	 {

	http_response_code(500);
	die($_SERVER["REQUEST_METHOD"]."::"." ");
	//exit;
}

$ObjRequestData = new RequestData();

$headers = apache_request_headers();

$myHeader = [];
foreach ($headers as $header => $value) {
	$myHeader[$header] = $value;
}

$ObjRequestData->HeaderData = json_encode($myHeader);


$ReqBody = file_get_contents("php://input");


$ObjRequestData->InputData = $ReqBody;

?>

<?
class RequestData
{
	public $HeaderData;
	public $InputData;
}
?>