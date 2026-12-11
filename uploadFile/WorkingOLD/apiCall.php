<?php

	function callAPI($headers,$body,$url)
	{		
			$json_response="";
			try
			{
				$curl=curl_init();
				curl_setopt($curl, CURLOPT_URL, $url);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
				curl_setopt($curl, CURLOPT_HEADER, false);
				curl_setopt($curl, CURLOPT_POST, true);
				curl_setopt($curl, CURLOPT_POSTFIELDS, $body );
				$json_response=curl_exec($curl);
				$status=curl_getinfo($curl, CURLINFO_HTTP_CODE);
			
				curl_close($curl);
				
				//print_r($json_response);
			}
			catch (HttpException $ex)
			{
				echo $ex;
			}
			
			return $json_response;
	}
		











?>