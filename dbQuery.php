<?php
	
	function GetToken($argSessionId)
	{
		/*
		
session_token
		*/
		return "SELECT session_token FROM user_sessions WHERE session_id = $argSessionId"; //AND session_token = $argToken";
	}
	
	function GetLoginQry($user_name,$password,$Token,$IP)
	{
		$tmpCalls = "CALL sp_loginprocess('$user_name','$password','$Token','$IP')";
		
		return $tmpCalls;
		
	}
	function GetLoginQry_Prepared()
	{
		$tmpCalls = "CALL sp_loginprocess(:user_name,:password,:Token,:IP)";
		
		return $tmpCalls;
		
	}
	function GetLoginQry_checkloginattempt($user_name,$password)
	{
		$tmpCalls = "CALL sp_loginattempt('$user_name','$password')";
		
		return $tmpCalls;
	}
	function GetLoginQry_checkloginattemp_Prepared()
	{
		$tmpCalls = "CALL sp_loginattempt(:user_name,:password)";		
		return $tmpCalls;
	}
	function GetLoginQry_block($user_id)
	{
		$tmpCalls = "CALL sp_loginblock($user_id)";		
		return $tmpCalls;		
	}
	function GetLoginQry_block_Prepared()
	{
		$tmpCalls = "CALL sp_loginblock(:userid)";		
		return $tmpCalls;		
	}
	
	function Getvaluepass($user_id)
	{
		$tmpCalls = "CALL Getvaluepass($user_id)";
		
		return $tmpCalls;
	}
	
	function GetCheckAlready_LoginQry($user_name,$password)
	{
		$tmpCalls = "CALL sp_checkAlreaylogin('$user_name','$password')";
		
		return $tmpCalls;
		
		
	}
	
	function GetCheckReloginQry($user_name,$password)
	{
		$tmpCalls = "CALL sp_relogin('$user_name','$password')";
		
		return $tmpCalls;
		
		
	}
	
	function GetAddUserQry($in_user_name,$user_password,$first_name,$last_name)
	{
		$tmpCalls = "CALL procAddUser('$in_user_name','$user_password','$first_name','$last_name')";
		
		return $tmpCalls;
	}
	function GetEditUserQry($in_user_id,$in_user_name,$user_password,$first_name,$last_name,$role_id,$maxcase,$sts)
	{
		$tmpCalls = "CALL procEditUser('$in_user_id','$in_user_name','$user_password','$first_name','$last_name', '$role_id', '$maxcase', '$sts')";
		
		return $tmpCalls;
	}
	
	function GetDelUserQry($in_user_id)
	{
		$tmpCalls = "CALL procDelUser('$in_user_id')";
		
		return $tmpCalls;
	}
	function GetLoginSessionQry($sessToken,$ip,$userId,$roleId)
	{
		return "INSERT INTO user_sessions(session_token,login_time,ip_address,user_id,last_ping,role_id,login_status) VALUES ('$sessToken',NOW(),'$ip',$userId,NOW(),$roleId,1);";
	}

	
	function GetMissonVACListQry($userId,$roleId)
	{
		return "SELECT vm.mission_id,vm.vac_id,ml.mission_name,vl.vac_name FROM vac_map vm LEFT JOIN mission_list ml ON vm.mission_id = ml.mission_id LEFT JOIN vac_list vl ON vl.vac_id = vm.vac_id WHERE vm.user_id = $userId";
	}
	

	function GetBookingQry($aPassportNumber)
	{ 
		$tmpCalls = "CALL GetPassportDetails('$aPassportNumber')";
		
		return $tmpCalls;		
	}

	function GetWaitListQry($TempSessId)
	{
		// $tmpCalls = "SELECT rd.vac_id, COUNT(IF(rd.booking_status=4,1,NULL)) AS QLen, MIN(booked_on) AS Longer,MAX(slot_time) AS LastSlot,NOW() AS UTC, vl.vac_name,'DEVTest' AS mission_name FROM request_details rd LEFT JOIN vac_list vl ON vl.vac_id = rd.vac_id GROUP BY rd.vac_id";

		// return $tmpCalls;

		$tmpCalls = "CALL GetWaitList($TempSessId)";
		
		return $tmpCalls;


		$tmpCalls = "SELECT rd.vac_id, rd.mission_id, COUNT(IF(rd.booking_status=5,1,NULL)) AS QLen, IFNULL(MIN(booked_on),'') AS Longer,IFNULL(MAX(slot_time),'') AS LastSlot,vl.vac_name,ml.mission_name FROM request_details rd LEFT JOIN mission_list ml ON ml.mission_id = rd.mission_id LEFT JOIN vac_list vl ON vl.vac_id = rd.vac_id GROUP BY rd.vac_id";
		
		return $tmpCalls;
		
	}

	function GetWaitListDetailQry($TmpMissonID,$TmpVacId)
	{
		$tmpCalls = "CALL GetWaitListDetail($TmpMissonID,$TmpVacId)";
		
		return $tmpCalls;
		 

		// $tmpCalls = "SELECT rd.request_details_id, rd.mission_id, rd.first_name , rd.last_name, rd.email_id, rd.applicant_mobile, rd.passport_number, rd.booked_on, rd.booking_status,100 as QPos, slot_time FROM request_details rd WHERE rd.mission_id = $TmpMissonID AND rd.vac_id = $TmpVacId";
		
		// return $tmpCalls;
		
	}

	function GetSlotListQry($TmpSlotListMissionID,$TmpWaitListVacID,$TmpWaitListFrom,$TmpWaitListTo)
	{ 
		$tmpCalls = "CALL GetSlotList($TmpSlotListMissionID,$TmpWaitListVacID,'$TmpWaitListFrom','$TmpWaitListTo')";
		
		return $tmpCalls; 
		
	}

	function GetSlotListDetailQry($TmpMissonID,$TmpVacId,$TmpDate)
	{
		$tmpCalls = "CALL GetSlotDetails($TmpMissonID,$TmpVacId,'$TmpDate')";
		
		return $tmpCalls; 
		
	}


	function GetPPDetailsQry($aPassportNumber,$dob)
	{ 
		$tmpCalls = "CALL GetPassportSearch('$aPassportNumber','$dob')";
		
		return $tmpCalls;		
	}

	function GetUserListQry($TmSessionID)
	{
		$tmpCalls = "CALL GetUserList($TmSessionID)";
		
		return $tmpCalls; 
	}

	function GetLogoutQry($TmSessionID,$TempSesstoken)
	{
		$tmpCalls = "CALL DoLogout($TmSessionID,'$TempSesstoken')";
		
		return $tmpCalls; 
		
	}

	function GetLogoutQry_Prepared()
	{
		$tmpCalls = "CALL DoLogout(:TmSessionID,:TempSesstoken)";
		
		return $tmpCalls; 
		
	}

	function GetSession($TmSessionID,$TempSesstoken)
	{
		$tmpCalls = "CALL GetSessionAuthenication($TmSessionID,'$TempSesstoken')";
		
		return $tmpCalls; 
		
	}

	function GetSession_Prepared()
	{
		$tmpCalls = "CALL GetSessionAuthenication(:TmSessionID,:TempSesstoken)";
		
		return $tmpCalls; 
		
	}


	function GetSession1($TmSessionID)
	{
		$tmpCalls = "CALL GetSessionAuthenication1($TmSessionID)";
		
		return $tmpCalls; 
		
	}
	
	
	
	
	
	function GetRequestList($emailid,$fromdate,$todate,$keyword,$countryId)
	{
		$tmpCalls = "CALL GetRequestList('$emailid','$fromdate','$todate','$keyword',$countryId)";
		
		return $tmpCalls; 
	}
	function GetRequestList_Prepared()
	{
		$tmpCalls = "CALL GetRequestList(:emailid,:fromdate,:todate,:keyword,:countryId)";
		
		return $tmpCalls; 
	}
	function GetUserList()
	{
		$tmpCalls = "CALL GetUserList()";
		
		return $tmpCalls; 
	}
	
	function GetEditUserList()
	{
		$tmpCalls = "CALL GetEditUserList()";
		
		return $tmpCalls; 
	}
	function GetVacList()
	{
		$tmpCalls = "CALL GetVacList()";
		
		return $tmpCalls; 
	}
	
?>