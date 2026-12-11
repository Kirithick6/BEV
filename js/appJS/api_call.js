function GetNewSession(userName)
{
	$("#btnValLog").attr('disabled', true);
	ShowLoading();
    var chkObj = { username: userName }
    var chkParameter =  JSON.stringify(chkObj);
	
    $.ajax({
        url: VisitorLoginURL,
        type: 'POST',
        data: chkParameter,
        dataType: 'json',
        crossDomain: true,
        async: false,
        jsonp: false,
        cache: false,
        timeout: 30000,
        headers: {"Content-Type": "text/plain"},
        beforeSend: function (xhr) {

            if (xhr.overrideMimeType) {
                xhr.overrideMimeType("application/json");
            }
        },
        success: function (data) {
			console.log(data);
			
			if(data.status == 1)
			{	
				SessionId = data.session_id;
				SessionToken = data.session_token;
				EncryptionKey = data.encryption_key;
				$("#txtUsername").attr('disabled', true);
				$("#txtPassword").attr('disabled', true);
				GetOTP();
			}
			else if(data.status == 2)
			{
				$("#btnValLog").attr('disabled', false);
				alert("Invalid User");
				HideLoading();
			}
        }
    });
}
function CheckLogin(name, pass, url)
{	
    var chkObj = { session_id: SessionId, session_token: SessionToken, username: name, password: pass }
    var chkParameter =  JSON.stringify(chkObj);
	console.log(chkParameter);
    $.ajax({
        url: url,
        type: 'POST',
        data: chkParameter,
        dataType: 'json',
        crossDomain: true,
        async: false,
        jsonp: false,
        cache: false,
        timeout: 30000,
        headers: {"Content-Type": "text/plain"},
        beforeSend: function (xhr) {

            if (xhr.overrideMimeType) {
                xhr.overrideMimeType("application/json");
            }
        },
        success: function (data) {
			HideLoading();
			
			if(data.status == 1)
			{	
				$("#isMsg").show();
				$("#divOTP").show();
				$("#divLogin").hide();
				$("#divValOTP").show();
				timerOn = true;
				startTimerOTP(300);
			}
			else if(data.status == 2)
			{
			  alert("Invalid Token");
			}
			else if(data.status == 3)
			{
			  alert("Invalid Credentials");
			}
			else if(data.status == 4)
			{
				$("#myModalConfirm").modal("show");
			}
			else if(data.status == 5)
			{
				alert("Max Attempt Reached ");
				location.reload();
			}
        }
    });
}
function ValidateOTP(otp)
{
	$("#btnValOTP").attr('disabled', true);
	ShowLoading();
    var chkObj = { session_id: SessionId, session_token: SessionToken, otp_number: otp}
    var chkParameter =  JSON.stringify(chkObj);
	console.log(chkParameter);
    $.ajax({
        url: ValidateOTPURL,
        type: 'POST',
        data: chkParameter,
        dataType: 'json',
        crossDomain: true,
        async: false,
        jsonp: false,
        cache: false,
        timeout: 30000,
        headers: {"Content-Type": "text/plain"},
        beforeSend: function (xhr) {

            if (xhr.overrideMimeType) {
                xhr.overrideMimeType("application/json");
            }
        },
        success: function (data) {
			$("#btnValOTP").attr('disabled', false);
			HideLoading();
			if(data.status == 1)
			{	
				timerOn = false;			
				$("#Globalsessionid").val(SessionId);	
				$("#Globalsessiontoken").val(SessionToken);
				document.forms["mainForm"].submit();	
			}
			else if(data.status == 2)
			{
			  alert("Invalid Token");
			  location.reload();
			}
			else if(data.status == 3)
			{
			  alert("Invalid OTP");
			  $("#txtOTP").val("");
			}
			else if(data.status == 5)
			{
				alert("Max Attempt Reached ");
				location.reload();
			}
			else if(data.status == 5)
			{
				alert("OTP Expired");
				location.reload();
			}
        }
    });
}
