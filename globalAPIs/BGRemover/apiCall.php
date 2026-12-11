<?php

	function callAPI($key,$inputData)
	{
		
		
		$apiUrl= "https://api.remove.bg/v1.0/removebg";
		
		$ch = curl_init();
		
		curl_setopt($ch,CURLOPT_URL,$apiUrl);
		curl_setopt($ch,CURLOPT_HTTPHEADER,array('Content-Type: multipart/form-data','X-API-Key: '.$key)); 
		curl_setopt($ch,CURLOPT_POST, 1);
		curl_setopt($ch,CURLOPT_VERBOSE, 1);
		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch,CURLOPT_POSTFIELDS,$inputData);
		curl_setopt($ch,CURLOPT_CONNECTTIMEOUT ,3);
		curl_setopt($ch,CURLOPT_TIMEOUT, 20);
		
		// Receive server response ...
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		
		$server_output = curl_exec($ch);
		
		
		
		curl_close ($ch);
		
		return $server_output;
	}
	function callAPIDyn($apiURL,$header,$bodyData)
	{
		
		
		//$apiUrl= "https://api.remove.bg/v1.0/removebg";
		
		$ch = curl_init();
		
		curl_setopt($ch,CURLOPT_URL,$apiURL);
		//curl_setopt($ch,CURLOPT_HTTPHEADER,array('Content-Type: multipart/form-data','X-API-Key: '.$key)); 
		curl_setopt($ch,CURLOPT_HTTPHEADER,$header); 
		curl_setopt($ch,CURLOPT_POST, 1);
		curl_setopt($ch,CURLOPT_VERBOSE, 1);
		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch,CURLOPT_POSTFIELDS,$bodyData);
		curl_setopt($ch,CURLOPT_CONNECTTIMEOUT ,3);
		curl_setopt($ch,CURLOPT_TIMEOUT, 20);
		
		// Receive server response ...
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		
		$server_output = curl_exec($ch);
		
		
		
		curl_close ($ch);
		
		return $server_output;
	}

	function callAPIMioot($postFields,$url)
	{
		// Initialize cURL
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

		// Optionally set headers (Content-Type is auto-set for multipart/form-data)
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: multipart/form-data'
		]);

		// Execute and capture response
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);

		// Output
		if ($curlError) {
			$response = $curlError;
		}
		
		return $response;
	}
	
	/*function callAPI($headers,$body,$url)
	{		global $statusCode;
			$response="";
			try
			{
				$curl=curl_init();
				curl_setopt($curl, CURLOPT_URL, $url);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
				curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
				curl_setopt($curl, CURLOPT_POSTFIELDS, $body );
				
				
				$response=curl_exec($curl);
				
				if (curl_errno($curl)) {
						$response = curl_error($curl);
						
				}
				
				$statusCode=curl_getinfo($curl, CURLINFO_HTTP_CODE);
				
				//$response=$response." : ".$status;
			
				curl_close($curl);
				
				//print_r($json_response);
			}
			catch (HttpException $ex)
			{
				echo $ex;
			}
			
			return $response;
	}*/
	
	/*testBriaRemover();
	
	function testBriaRemover()
	{
		$curl = curl_init();

		$payload = array(
		  "image_url" => "https://vfseu.mioot.com/forms/UAT/BGRemover/Bria/tempImage/1742556730_642779.jpeg",
		);

		curl_setopt_array($curl, [
		  CURLOPT_HTTPHEADER => [
			"Content-Type: multipart/form-data",
			"api_token: 6aff7e0af4c34a1a85d6f4ecadeaaf18"
		  ],
		  CURLOPT_POSTFIELDS => $payload,
		  CURLOPT_URL => "https://engine.prod.bria-api.com/v1/background/remove",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_CUSTOMREQUEST => "POST",
		]);

		$response = curl_exec($curl);
		$error = curl_error($curl);

		curl_close($curl);

		if ($error) {
		  echo "cURL Error #:" . $error;
		} else {
		  echo $response;
		}
		
	}*/
		











?>