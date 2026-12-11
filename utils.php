<?php

	include_once("/var/www/html/vfseu_mioot/globalAPIs/commonFn/commonFns.php");

	/*function GenerateSessToken()
	{
		$miootToken=md5(uniqid(rand(), TRUE));
		return $miootToken;
	}

	function RESPONSE_2_CLIENT($TempResults,$aRefName)
	{
		$result_arr = array();

		if (count($TempResults)==0)
		{
			$result_arr["status"] = 204;
			$result_arr["msg"] = "NOF";
			errorlog($aRefName."-EMPTY","NO-Rec-Found");
			die (json_encode( $result_arr));
		} 

		errorlog($aRefName."-OK",count($TempResults)); 

		$result_arr["status"] = 200;
		$result_arr["msg"] = "OK";
	
		$result_arr["data"] = $TempResults;
	
		print_r(json_encode( $result_arr)); 
		
		exit; 
	}

	function RESPONSE_2_CLIENT_RESULT($TempResults,$aRefName)
	{
		
		$result_arr = array();
		if (count($TempResults)==0)
		{
			$result_arr["status"] = 204;
			$result_arr["msg"] = "NOF"; 
			errorlog($aRefName."-EMPTY","NO-Rec-Found");

			die (json_encode( $result_arr));
		}

		errorlog($aRefName."-OK",count($TempResults)); 
	
		print_r($TempResults[0]["Result"]);	
			
		exit; 
	}
	
	function XSSFilter($string1)
		{ 


		$search = array("<", '>', '&lt;','&gt;','&#x3C;','&#x3E;',"'","&apos;","&#x27;","(",")","/");
		$replace ='';

		return str_replace($search, $replace, $string1);
		}
	function getRealIpAddr()
		{
			if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
			{
			  $ip=$_SERVER['HTTP_CLIENT_IP'];
			}
			elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
			{
			  $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
			}
			else
			{
			  $ip=$_SERVER['REMOTE_ADDR'];
			}
			return $ip;
		}*/
	
