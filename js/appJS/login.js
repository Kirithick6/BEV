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
				GetOTPNew();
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
			else if(data.status ==7)
			{//update password
				//alert(data.msg);  
				
			$("#err_msg").html(`
					<p><strong>Welcome!</strong></p>

					<p>You need to change the default password as this is your first login. Please change the password.</p>

					<p><strong>Note:</strong> Please make sure that your password has:</p>

					<ul>
						<li>Minimum length of 8</li>
						<li>Maximum length of 12</li>
						<li>At least one uppercase alphabet</li>
						<li>At least one lowercase alphabet</li>
						<li>At least one of these special characters (@, $, _, *)</li>
						<li>At least one number</li>
					</ul>
				`);
				$("#updatePasswordModal").show();
				$("#divLogin").hide();
				//$("#divCaptcha").hide();
				$("#skip_button").hide();
				HideLoading();
			}
			else if(data.status ==8) 
			{  //Reminder
				$("#updatePasswordModal").show();
				$("#divLogin").hide();
				$("#err_msg").html(`<p>${data.msg}</p>

					<p><strong>Note:</strong> Please make sure that your password has:</p>

					<ul>
						<li>Minimum length of 8</li>
						<li>Maximum length of 12</li>
						<li>At least one uppercase alphabet</li>
						<li>At least one lowercase alphabet</li>
						<li>At least one of these special characters (@, $, _, *)</li>
						<li>At least one number</li>
					</ul>
				`);
				$("#skip_button").show();
				//$("#divCaptcha").hide();
				// setTimeout(() => {
				// 	$("#updatePasswordModal").hide();
				// }, 3000);
				//alert(data.msg);
				return false;
				HideLoading();
			}
			else if(data.status ==9)
			{ // Expired
				$("#updatePasswordModal").show();
				$("#divLogin").hide();
				//$("#divCaptcha").hide();
				$("#err_msg").html(`<p>${data.msg}</p>

					<p><strong>Note:</strong> Please make sure that your password has:</p>

					<ul>
						<li>Minimum length of 8</li>
						<li>Maximum length of 12</li>
						<li>At least one uppercase alphabet</li>
						<li>At least one lowercase alphabet</li>
						<li>At least one of these special characters (@, $, _, *)</li>
						<li>At least one number</li>
					</ul>`);
				$("#skip_button").hide();
				//alert(data.msg);
				return false;
				HideLoading();
			}
        }
    });
}



function Passwordupdate(id)
{
	if(id == 1)
	{
		var userName = $("#txtUsername").val().trim();
		var pass = $("#txtPassword").val().trim();
		
		var encryptedPassword = encrypt(EncryptionKey, pass);
		//var txtCaptcha = //$("#txtCaptcha").val().trim();
        var txtCaptcha = "";
		ReminderCheckLogin(userName, encryptedPassword, txtCaptcha ,ReminderLogin);
		//$("#updatePasswordModal").hide();
	}
	else
	{  
		
		var valid = validatePassword();
		if(valid){

			var userName = $("#txtUsername").val().trim();
			var pass = $("#txtPassword").val().trim();
			var encryptedPassword = encrypt(EncryptionKey, pass);
			var newpass = $("#new_password").val().trim();
			var newPassword = encrypt(EncryptionKey, newpass);
			var conpass = $("#confirm_password").val().trim();
			var confirmPassword = encrypt(EncryptionKey, conpass);
			
			var chkObj = { session_id: SessionId, session_token: SessionToken, username: userName, old_password : encryptedPassword , new_password : newPassword , confirm_password : confirmPassword }
			var chkParameter =  JSON.stringify(chkObj);
			//////console.log("password params ",chkParameter);
			ShowLoading();
			$.ajax({
				url: UpdatePassword,
				type: 'POST',
				data: chkParameter,
				dataType: 'json',
				crossDomain: true,
				//async: false,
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
						//alert(data.msg);
						$("#err_msg").html("");
						$("#password_error").html(data.msg);
						$("#updatePasswordModal").hide();
						window.location.reload(true);
						
					}
					else {
						alert(data.msg);
						$("#updatePasswordModal").show();
						return false;
					}
				}
			});
			
		}
		
	}
}

function validatePassword()
{
    var res = true;

    var new_password = $("#new_password").val().trim();
    var confirm_password = $("#confirm_password").val().trim();

    // Password Policy
    var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&^#()_\-+=])[A-Za-z\d@$!%*?&^#()_\-+=]{8,12}$/;

    // Reset
    $("#new_password,#confirm_password").css("border-color", "");
    $("#password_error").html("");

    if(new_password == "")
    {
        $("#new_password").css("border-color","red");
        $("#new_password").focus();
        //$("#password_error").html("Please enter New Password.");
        return false;
    }

    if(!passwordRegex.test(new_password))
    {
        $("#new_password").css("border-color","red");
        $("#new_password").focus();
        //$("#password_error").html("Password must be 8-12 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.");
        return false;
    }

    if(confirm_password == "")
    {
        $("#confirm_password").css("border-color","red");
        $("#confirm_password").focus();
        //$("#password_error").html("Please enter Confirm Password.");
        return false;
    }

    if(new_password != confirm_password)
    {
        $("#confirm_password").css("border-color","red");
        $("#confirm_password").focus();
        //$("#password_error").html("New Password and Confirm Password do not match.");
        return false;
    }

    return true;
}
function ReminderCheckLogin(name, pass, txtCaptcha ,url){
    ShowLoading();
	var chkObj = { session_id: SessionId, session_token: SessionToken, username: name, password: pass  }
    var chkParameter =  JSON.stringify(chkObj);
	//////console.log(chkParameter);
    $.ajax({
        url: url,
        type: 'POST',
        data: chkParameter,
        dataType: 'json',
        crossDomain: true,
        //async: false,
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
				//$("#divCaptcha").hide();
				$("#divValOTP").show();
				timerOn = true;
				$("#updatePasswordModal").hide();
				startTimerOTP(300);
			}else{
				alert(data.msg);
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
