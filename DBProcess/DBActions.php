<?php


function ExecuteNonQuery($argConn,$sql,$params)
{
    try {
			$argConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$stmt = $argConn->prepare($sql);

			foreach ($params as $pName => $pValue) {
				
				$stmt->bindValue($pName, $pValue);
			}
			
			//$stmt->debugDumpParams(); 
		  
			$stmt->execute();
			return true;

    } catch (PDOException $e) {
        echo $e->getMessage();
       
    }

    return false;

}
function ExecuteQueryRtnId($argConn,$sql,$params)
{
    $id=0;
	try {
			
			
		$argConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$stmt = $argConn->prepare($sql);

        foreach ($params as $pName => $pValue) {
            
            $stmt->bindValue($pName, $pValue);
        }
		
		//$stmt->debugDumpParams(); 
      
        $stmt->execute();
		$id = $argConn->lastInsertId();
      

    } catch (PDOException $e) {
        //$e->getMessage();
		
       
    }

    return  $id;

}


function ExcuteReader($argConn,$sql,$params)
{
    try {
        
		$stmt = $argConn->prepare($sql);

        foreach ($params as $pName => $pValue) {
           
            $stmt->bindValue($pName, $pValue);
        }
		
		//$stmt->debugDumpParams(); 

		$stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
		//print_r($results);
      
		/*if ( false===$results ) {
		  echo $stmt->error;
		}*/

        return $results;
        
    } catch (PDOException $e) {
       echo  $e->getMessage();
    }
}



function ExecuteScalar($argConn,$sql,$params,$columnGet)
{
    $rGetValue=0;
	try {

        
        $argConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $argConn->prepare($sql);

        foreach ($params as $pName => $pValue) {
            $stmt->bindValue($pName, $pValue);
        }
		
		
		
		$result=$stmt->execute();
		
		if ( false===$result ) {
		  echo $stmt->error;
		}
		
		//$stmt->debugDumpParams(); 

        if ($stmt->rowCount() > 0){
			$check = $stmt->fetch(PDO::FETCH_ASSOC);
			$rGetValue = $check[$columnGet];
			
		}

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
	
	return $rGetValue;
}

?>