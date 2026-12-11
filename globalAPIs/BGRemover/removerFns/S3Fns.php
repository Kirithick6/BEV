<?php

		use Aws\S3\S3Client;
	    use Aws\S3\Exception\S3Exception;
	
		function documentMoveToS3($savefileName,$filePath)
		{
			global $s3;
			$isOk=true;
			
			try
			{
				$s3 = new S3Client([
						'version' => VERSION,
						'region'  => REGION,
						'credentials' => [
									'key'    => KEY,
									'secret' => SECRET,
								]
						]);
			
			
				 $result=$s3->putObject(array(
						'Bucket' => BUCKET,
						'Key' => 'input/'.$savefileName,
						'StorageClass' => 'STANDARD_IA',
						'SourceFile'   => $filePath,
						'ContentType'=>"image/jpeg"					
						
					));
					
					//print_r($result);
					
					$data=$result->toArray();
					
					
					$object_url=$data['ObjectURL'];
					
					if($object_url!="")
						$isOk=true;				// Ok
					else
					{
						$isOk=false;					// Not Ok
						
					}
					
					//unlink($filePath);
					
				
			}
			catch (S3Exception $e) {
				// Catch an S3 specific exception.
				echo $e->getMessage();
			}
			catch( Throwable $e)
			{
				echo $msg = $e->getMessage();
				$isOk=false;
				
			}
			return $isOk;		
		}
		











?>