const APIURL = '/admin/BEV/api/'; 
const REDIRECTURL = '/admin/BEV/';


var VisitorLoginURL = APIURL + "GetSession/";
var ValidateOTPURL = APIURL + "ValidateOtp/";


var checkEncryptionKey = APIURL + "GetSession/";
var LoginURL = APIURL +"Login/";
var ReLoginURL = APIURL +"ReLogin/";
var LogoutURL = APIURL +"Logout/";
var requestListAPI = APIURL +"Requestlist/";
var detailListAPI = APIURL +"Detaillist/";
var changeStatusAPI = APIURL +"Changestatus/";
var manifestAPI = APIURL +"Manifest/";
var bookSlotProcess = APIURL +"SlotProcess/";
var bookSlotList = APIURL +"SlotList/";
var HolidayListAPI = APIURL +"HolidayList/";

var Listredirect = REDIRECTURL + "list/";
var IamLiveAPI = APIURL + "IamLive/";
var CheckSessionAPI = APIURL + "CheckSession/";
var ValidateOtpApi = APIURL+"ValidateOtp/";

var UpdatePassword = APIURL +"updatepassword/";
var ReminderLogin = APIURL +"ReminderLogin/";
var LoginPolicyURL = APIURL +"LoginPolicy/";

function menuloading(menu)
{
	
	if(menu==1)
	{   
		let result = confirm("Are you sure want to logout session!");
               if (result === true) {				
					var url = LogoutURL;
					$('#mainForm').attr('action', url);
					document.forms["mainForm"].submit();
			   }
	}

	if(menu==2)
	{
		var url = REDIRECTURL +"list/";
		$('#mainForm').attr('action', url);
		document.forms["mainForm"].submit();
	}
	
	if(menu==3)
	{
	var url = REDIRECTURL +"manifest/";
	$('#mainForm').attr('action', url);
	document.forms["mainForm"].submit();
	}
	if(menu==4)
	{
	var url = REDIRECTURL +"addslot/";
	$('#mainForm').attr('action', url);
	document.forms["mainForm"].submit();
	}
	if(menu==5)
	{
	var url = REDIRECTURL +"slotlist/";
	$('#mainForm').attr('action', url);
	document.forms["mainForm"].submit();
	}
	if(menu==6)
	{
	var url = REDIRECTURL +"holiday/";
	$('#mainForm').attr('action', url);
	document.forms["mainForm"].submit();
	}
}
