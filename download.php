<?php

	ini_set("display_errors",1);
	require '../../vendor/autoload.php';		
	require("../api/commonFns.php");
	require("../api/DBConnection.php");
	require '../api/bucketDetails.php';
	
	
	use Aws\S3\S3Client;
	use Aws\S3\Exception\S3Exception;
	
	
	DocumentOpen("12-1234567890_Renuga.png");
	
	function DocumentOpen($docname)
	{
		
	try {
				
				
					$s3 = new S3Client([
					'version' => VERSION,
					'region'  => REGION,
					'credentials' => [
								'key'    => KEY,
								'secret' => SECRET,
							]
						]);
				
					// Get the object.
					$result = $s3->getObject([
						'Bucket' => BUCKET,
						'Key'    => $docname
					]);
				
					// Display the object in the browser.
					header("Content-Type: {$result['ContentType']}");
					header('Content-Disposition: attachment; filename="'.$docname.'"');
					
					echo $result['Body'];
		} catch (S3Exception $e) {
			//errorlog('download',$e->getMessage());
			
			//echo $e;
		}
		
	}
					

	
	
	
	
	
	
	
?>