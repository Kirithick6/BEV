<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once("../AppCommonIncludes.php");
require("../../../api/DBActions.php");


$requestBody = file_get_contents('php://input');
$ReqBody = json_decode($requestBody, true);


$sessionID = isset($ReqBody['session_id']) ? (int) XSSFilter($ReqBody['session_id']) : 0;
$session_token = isset($ReqBody['session_token']) ? trim(XSSFilter($ReqBody['session_token'])) : "";
$activity_time = isset($ReqBody['activity_time']) ? trim(XSSFilter($ReqBody['activity_time'])) : "";
$user_id = isset($ReqBody['user_id']) ? (int) XSSFilter($ReqBody['user_id']) : 0;
$type = isset($ReqBody['type']) ? XSSFilter(trim($ReqBody['type'])) : 0;

$link = DBLink();
$retArr = array();



if ($sessionID > 0 && $session_token !== "" && $activity_time !== "") {
    $query_exist = "SELECT * FROM user_sessions WHERE session_id='$sessionID' AND session_token='$session_token'";
    $existing_Session = rtnRowCount($link,$query_exist);
    if($existing_Session>0){
        $updatePing = updatePing($link,$ReqBody);    

        $query_check_session = "SELECT * FROM user_sessions WHERE  session_id = '$sessionID' AND session_token = '$session_token' AND login_status = 1 
            AND last_activity IS NOT NULL AND last_activity >= NOW() - INTERVAL 30 MINUTE";
        $count = rtnRowCount($link,$query_check_session);
        if($count==0){
            $logoutq="UPDATE user_sessions SET login_status=2 WHERE  session_id='$sessionID' and session_token='$session_token'";
            $TempResults12 = ExcuteNonQuery($link,$logoutq);        
            $retArr["status"] = 4;
            $retArr["msg"] = "error";   
            die(json_encode($retArr));
        }

        if($updatePing){
            $retArr["status"] = 1;
            $retArr["msg"] = "success";    
            $retArr["updated_activity_time"] = $activity_time;
            die(json_encode($retArr));
        }
    }else{
        $retArr["status"] = 3;
        $retArr["msg"] = "invalid user";  
        die(json_encode($retArr));
    } 

}else{
    
    $retArr["status"] = 2;
    $retArr["msg"] = "error";   
    die(json_encode($retArr));
}



function ConvertDate($sql_date)
{
    $date = strtotime($sql_date);
    $return_date = date('Y-m-d', $date);
    return $return_date;
}

function ToDate($sql_date)
{
    $date = strtotime($sql_date);
    $return_date = date('d-m-Y', $date);
    return $return_date;
}

function updatePing($argLink, $ReqBody)
{
    
        //$user_id =  isset($ReqBody['user_id']) ? (int) $ReqBody['user_id'] : 0;
        $sessionID = isset($ReqBody['session_id']) ? (int) $ReqBody['session_id'] : 0;
        $session_token = isset($ReqBody['session_token']) ? $ReqBody['session_token'] : "";
        $activity_time = isset($ReqBody['activity_time']) ? $ReqBody['activity_time'] : "";

        $result_arr = array();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $result_arr["status"] = 201;
            $result_arr["msg"] = "invalid method";
            print_r(json_encode($result_arr));
        }

        if (!empty($ReqBody['session_id']) && !empty($ReqBody['session_token'])) {
            $update_ping_qry ="UPDATE user_sessions SET last_activity='$activity_time',last_ping=NOW() WHERE session_id='$sessionID' AND session_token='$session_token'";
            $updateResult = ExcuteNonQuery($argLink,$update_ping_qry);     
            return $updateResult;
        }else{
            return false;
        }            
			

}


?>