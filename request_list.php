<!DOCTYPE html>
<html>
<head>
<style>
ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: #333333;
  text-align:center;
}

li {
  float: left;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 12px;
  text-decoration: none;
}

li a:hover {
  background-color: #F00;
}
</style>
</head>
<body>
	<ul>
	  <li><a href="#" onclick="LoadOnce()">Request List</a></li>
	  <li><a href="#" onclick="Menuload(2)">Upload Photo</a></li>
	  <li><a href="#" onclick="Menuload(3)">Log Out</a></li>
	 </ul>
	<div id="loadData" style="margin-top:50px !important;"></div>

</body>
</html>

<link rel="stylesheet" href="css/style.css">
 <script src='js/jquery.min.js'></script>
 <script>
 function LoadOnce() 
{ 
	window.location.reload(); 
} 
</script>

<?php
//include_once("header.php");
include_once("cryptojs-aes.php");
include_once("utils.php");

include_once("DBProcess/DBConnection.php");
include_once("DBProcess/DBActions.php");
include_once("DBProcess/DBQueries.php");

//include_once("dbconAdmin.php");
include_once("dbQuery.php");
$PASSWORD1 = "QHOOA9v96nJ6fFPp";

	$buildCon_list='';

	//global $Globaluserid;
	global $Globalsessionid;
	global $Globalsessiontoken;
	
	$error_msg='';
	$message="";
	
	//$Globaluserid=isset($_POST["Globaluserid"])?(int)$_POST["Globaluserid"]:0;
	$Globalsessionid=isset($_POST["Globalsessionid"])?(int)XSSFilter($_POST["Globalsessionid"]):0;
	$Globalsessiontoken=isset($_POST["Globalsessiontoken"])? XSSFilter($_POST["Globalsessiontoken"]):"";
	$dbConn = GetPDOConnection();
	if(count($_POST)==0){
		header('Location: https://vfseu.mioot.com/admin/BEV/');
		exit();	
	}
	
	// $TempQry_session = GetSession($sessid,$sesstoken);
	// $TempResults_session = GetDBData($Temp1,$TempQry_session);
		//$Query=GetSession_Prepared();
		$Query="SELECT * FROM admin_sessions WHERE session_id = :TmSessionID AND session_token = :TempSesstoken AND login_status=1";
		$QParam_Temp=array();
		$QParam_Temp[":TmSessionID"]=$Globalsessionid;
		$QParam_Temp[":TempSesstoken"]=$Globalsessiontoken;
		$TempResults_session=ExcuteReader($dbConn,$Query,$QParam_Temp);
			if (count($TempResults_session)==0)
		{
			header('Location: https://vfseu.mioot.com/admin/BEV/');
			exit();	
		}
	
	/*if((isset($_REQUEST['username']))&&(isset($_REQUEST['password']))&&(isset($_REQUEST['p1']))&&(isset($_REQUEST['p2']))&&(isset($_REQUEST['p3'])))
	{
		if(isset($_REQUEST['username'])) $username = trim(XSSFilter($_REQUEST['username'])); else $username = '';
		if(isset($_REQUEST['password'])) $password = trim(XSSFilter($_REQUEST['password'])); else $password = '';
		if(isset($_REQUEST['p2'])) $iv = trim(XSSFilter($_REQUEST['p2'])); else $iv = '';
		if(isset($_REQUEST['p1'])) $salt = trim(XSSFilter($_REQUEST['p1'])); else $salt = '';
		if(isset($_REQUEST['p3'])) $Etext = trim(XSSFilter($_REQUEST['p3'])); else $Etext = '';
		if($iv != '' && $salt != '' && $Etext != '' && $username != '' && $password != '')
		{
			$TmpPassword = cryptoJsAesDecryptV2($PASSWORD1, $iv,$salt,$Etext);

		}
		else
		{
			header("Location:index.php?id=5");
			exit;
		}
		if(isset($TmpPassword)) $decryPassword = trim(XSSFilter($TmpPassword)); else $decryPassword = '';

		$myip=$_SERVER['REMOTE_ADDR'];			 
		$ipint = ip2long($myip);
		//$Temp1 = GetDBConnection();
		$dbConn = GetPDOConnection();
		$user_id=0;
		$attempt_count=0;
		#1
		$QParam=array();
		$QParam[":user_name"]=$username;
		$QParam[":password"]=$decryPassword;
		$TempQry_checkloginattempt = GetLoginQry_checkloginattemp_Prepared();
		$TempResults_checkloginattempt=ExcuteReader($dbConn,$TempQry_checkloginattempt,$QParam);


		if (count($TempResults_checkloginattempt)==0)
		{
			header("Location:index.php?id=3");
			exit;
		}


		for ($i = 0; $i < count($TempResults_checkloginattempt); $i++) {
			if(isset($TempResults_checkloginattempt[$i]['login_attempt'])) $attempt_count=(int)$TempResults_checkloginattempt[$i]['login_attempt']; else $attempt_count=0;
			if(isset($TempResults_checkloginattempt[$i]['user_id'])) $user_id=(int)$TempResults_checkloginattempt[$i]['user_id']; else $user_id=0;
		}


		if($attempt_count > 3)
		{
			#2
			//$TempQry_block = GetLoginQry_block($user_id); 
			$TempQry_block = GetLoginQry_block_Prepared(); 
			//$TempResults_block = GetDBData($Temp1,$TempQry_block);
			$QParam_block=array();
			$QParam_block[":userid"]=$user_id;
			$TempResults_block=ExcuteReader($dbConn,$TempQry_block,$QParam_block);

			if($TempResults_block["response"] == 1)
			{
				header("Location:index.php?id=3");
					exit;
			}
			else
			{
				header("Location:index.php?id=4");
					exit;
			}
			
		}
		else
		{
			$SessToken=GenerateSessToken();

			// $TempQry = GetLoginQry($username,$decryPassword,$SessToken,$myip);
			// $TempResults = GetDBData($Temp1,$TempQry);

			$TempQry = GetLoginQry_Prepared();
			$QParam_Login=array();
			$QParam_Login[":user_name"]=$username;
			$QParam_Login[":password"]=$decryPassword;
			$QParam_Login[":Token"]=$SessToken;
			$QParam_Login[":IP"]=$myip;
			$TempResults=ExcuteReader($dbConn,$TempQry,$QParam_Login);
			
				//print_r($TempResults);exit;

				$result_arr = array();
				
				if (count($TempResults)==0)
				{
				  header("Location:index.php?id=1");
					exit;
				}
				
				if(isset($SessToken)) $Globalsessiontoken = trim(XSSFilter($SessToken)); else $Globalsessiontoken = '';
				if(isset($TempResults[0]["session_id"])) $Globalsessionid = trim(XSSFilter($TempResults[0]["session_id"])); else $Globalsessionid = '';
				session_start();
				if(isset($SessId))
				{
						$_SESSION["sessid"] = $Globalsessionid;
						$_SESSION["sesstoken"] = $Globalsessiontoken;

						// $TempQry_Vac = GetVacList();
						// $TempResults_Vac = GetDBData($Temp1,$TempQry_Vac);

						$TempQry_Vac = GetVacList();
						$QParam_Vac=array();
						$TempResults_Vac=ExcuteReader($dbConn,$TempQry_Vac,$QParam_Vac);

						for ($i = 0; $i < count($TempResults_Vac); $i++) {
							
							$buildCon_list .='<option value="'.$TempResults_Vac[$i]['vac_id'].'">'.$TempResults_Vac[$i]['vac_name'].'</option>';
							
						}
				}
		}
	}
	else
	{
		//$link = GetDBConnection();
		$dbConn = GetPDOConnection();

		
		//$TempResult = GetDBData($link,GetSession_Prepared($Globalsessionid,$Globalsessiontoken));

		$Query=GetSession_Prepared();
		$QParam_Temp=array();
		$QParam_Temp[":TmSessionID"]=$Globalsessionid;
		$QParam_Temp[":TempSesstoken"]=$Globalsessiontoken;
		$TempResult=ExcuteReader($dbConn,$Query,$QParam_Temp);
			
	
		if (count($TempResult)==0)
		{
			
			header("Location:index.php?id=5");
			exit;
		}
		mysqli_close($dbConn);
	}



*/


		
	
?>


<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="css/default1.css">
<link rel="stylesheet" href="css/default_calendar.css">

 <script src='js/bootstrap.min.js'></script>
 <script src='js/calendermioot.js'></script>
 <form id="mainForm" name="mainForm" action="" method="post" enctype="multipart/form-data">  
  <input type="hidden"  id="Globalsessionid" name="Globalsessionid" value="<?php echo $Globalsessionid; ?>">
  <input type="hidden"  id="Globalsessiontoken" name="Globalsessiontoken" value="<?php echo $Globalsessiontoken; ?>">
</form>	
<table width="99%" border="0" align="center" cellpadding="0" cellspacing="0">
 <tbody><tr>
      <td class="paddingleft" id="contenttop_bg"><h1> Request List </h1>
  </td>
  </tr>
  
  <tr>
      <td><table width="70%" border="0" cellpadding="2" cellspacing="0">
             <tr>
          <td height="25" colspan="6" align="right">
	
		  </td>
        </tr>
		<tr class="formheader">
          <td height="25" colspan="6" align="right">
		  <input type="textbox" name="search" value="" id="email_id">
		   <select name="keyword" id="keyword">
		  <option value=" ">select keyword</option>
		  <option value="email_id">Email Id</option>
		  <option value="request_id">Request Id</option>
		   
		  </select>
		  <select name="countryId"  id="countryId" >
			    <option value="0" >------ Select Country ------</option>
                <option value="1">Canada</option>
				<option value="2">Australia</option>
				<option value="3">United States of America</option>
            </select>
                  
          From<input type="text" id="from" name="from" value=" size="15" />
            To<input type="text" id="to" name="to" value="" size="15"/>
<input type="button" name="search1" value="Go" class="searchButton" onclick="search()">
<!--<a href="javascript:openPopupPage('myPopupView','obama@gmail.com', 25 )">myPopupLink</a>-->

</td>
          </tr>
	 
        <tr>
          <td height="25" colspan="5" align="right">
            
          </tr>
       <tr class="formheader">
          <td align="center">Request id</td>
          <td height="25" align="center">Applicant name</td>
          <td align="center">Email</td>
		  <td align="center">CountryName</td>
		  <td align="center">Download</td>
		  <td align="center">SubmittedOn</td>
        </tr>			
			         
         <tbody id="body_table"></tbody>
		</table>
	</td>
    </tr>
        </tbody></table>
	
		<script>
		function ValidateXss(aInput, errorField) {
        var reg = /<|>/g;
        if (aInput != "" && reg.test(aInput)) {
           // alert("Invalid "+ errorField +"");
            return false;
        } else {
            return true;
        }
    }
		function search()
		{
			
			
			
			
			/**if($("#email_id").val().trim() === '') {
			alert("Enter value");
			return false;
		}
		
		if($("#keyword").val() === ' ') {
			alert("Select Keyword");
			return false;
		}**/
		
			if($("#keyword").val() != ' ') {
					if($("#email_id").val().trim() === '') {
					alert("Enter value");
					return false;
				}
			}		
		
		    var argfromDate = document.getElementById('from').value;
			var argtoDate = document.getElementById('to').value;			
			argfromDate = argfromDate.replace(/^\s+|\s+$/g,'');
			argtoDate = argtoDate.replace(/^\s+|\s+$/g,'');			
			if(argfromDate==''){				
				alert('Please select date');	
				return false;	
			}
			
		
		var defaultxss =ValidateXss($("#email_id").val().trim(),"email id");
	if(!defaultxss)
	{
		alert("Invalid email id values");
		return false;
	}
		 var sesstokenval = <?php echo json_encode($Globalsessiontoken); ?>;
		 var sessid = <?php echo json_encode($Globalsessionid); ?>;
			
			 var request = $.ajax({
	url: "request_list_ajax.php",
	method: "POST",
	
 // beforeSend: function(request) {
  //  request.setRequestHeader("Authority", "authorizationToken");
 // },
   data: JSON.stringify({emailid : $("#email_id").val().trim(),sessid:sessid,sesstoken:sesstokenval,From_Date : $("#from").val(),To_Date :$("#to").val(),keyword:$("#keyword").val(),countryId:$("#countryId").val()}),
	 contentType: 'application/json; charset=utf-8',
	
});

request.done(function( msg ) {  

  try {
	
	   var res = JSON.parse(msg);
	    
		 
		 var row1;
   body_table.innerHTML = "";
 
	   var divNameeveent2 = $('#body_table');
	row1='';
	 console.log(res["status"]);
	 if(res["status"] == "440")
	{
		window.location.href = "https://vfseu.mioot.com/admin/BEV/";
	}
	else{
	 
	 
	if(res["status"] == "204")
	{
		
		row1 += '<tr class="normal" >';
		 row1 += '<td colspan="6" align="center">No Records found</td>'
		 row1 += '</tr>';
	}
	else{
		var data21 = res["data"];
		for(var i = 0; i < data21.length; i++)
		{
			row1 += '<tr class="normal">';
			row1 += '<td align="center">'+data21[i].request_id+'</td>';
			row1 += '<td align="left">'+data21[i].applicant_name+'</td>';
			row1 += '<td align="left">'+data21[i].email_id+'</td>';
			row1 += '<td align="left">'+data21[i].countryName+'</td>';
			
			row1 += '<td align="left"> <a href ="#" onClick="openPopupPage(\''+data21[i].file_name+'\','+<?=$Globalsessionid;?>+',\''+sesstokenval+'\')">'+data21[i].file_name+'</a></td>'; 
				row1 += '<td align="left">'+data21[i].submittedOn+'</td>';
			
			
			// row1 += '<td align="left"> <a href ="https://vfsforms.mioot.com/admin/BEV/download/?docName='+data21[i].file_name+'" target="_blank">'+data21[i].file_name+'</a></td>';
			
			// row1 += '<td align="left"> <a href ="#" onClick="downloadImage(\'https://vfsforms.mioot.com/admin/PRS/download/?docName='+data21[i].file_name+'\')">'+data21[i].file_name+'</a></td>';
			row1 += '</tr>';
		}
	}
	}
	
		divNameeveent2.append(row1);
	  }
  catch(err) {
	 //$('#loadingmessage').hide();
}
	
 
});



 
request.fail(function( jqXHR, textStatus ) {

  alert( "Request failed: " + textStatus );
});
  }
  
  $(document).ready(function() {
	
	    search()

        var monthNames = [
       "Jan", "Feb", "Mar",
       "Apr", "May", "Jun", "Jul",
       "Aug", "Sep", "Oct",
       "Nov", "Dec"
        ];
        var currentTime = new Date();
        var month = currentTime.getMonth();
        var day = currentTime.getDate();
        var year = currentTime.getFullYear();
        var fulldate = day + "-" + monthNames[month] + "-" + year;
        document.getElementById('from').value = fulldate;
        document.getElementById('to').value = fulldate;
	var d = new Date();
	var CurrDate = d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate() ;
	
	$('#from').Zebra_DatePicker({
		format: "d-M-Y" //,
	//	 direction: -1 
		// direction: ['2012-08-01', '2012-08-12']
	});
	$('#to').Zebra_DatePicker({
		format: "d-M-Y"
	});
	});	
	
	



function downloadImage(url) {
	
  fetch(url, {
    mode : 'no-cors',
  })
    .then(response => response.blob())
    .then(blob => {
    let blobUrl = window.URL.createObjectURL(blob);
	console.log(blobUrl);
    let a = document.createElement('a');
    a.download = url.replace(/^.*[\\\/=]/, '');
    a.href = blobUrl;
    document.body.appendChild(a);
    a.click();
    a.remove();
  })
}

function openPopupPage(relativeUrl, emailId, age)
{
 var param = { 'sess_id' : emailId, 'sess_token': age,'docName': relativeUrl};
 OpenWindowWithPost(relativeUrl, "width=1000, height=600, left=100, top=100, resizable=yes, scrollbars=yes", "NewFile", param);
}


function OpenWindowWithPost(url, windowoption, name, params)
{
	
 var form = document.createElement("form");
 form.setAttribute("method", "post");
 form.setAttribute("action", 'https://vfseu.mioot.com/admin/BEV/ImageDownload/?docName='+url+'\'');
 form.setAttribute("target", name);
 for (var i in params)
 {
   if (params.hasOwnProperty(i))
   {
     var input = document.createElement('input');
     input.type = 'hidden';
     input.name = i;
     input.value = params[i];
     form.appendChild(input);
   }
 }
 document.body.appendChild(form);
 //note I am using a post.htm page since I did not want to make double request to the page 
 //it might have some Page_Load call which might screw things up.
 var popup = window.open("post.htm", name, windowoption);
 setTimeout(function() {
    popup.close();
}, 3000);
 form.submit();
 document.body.removeChild(form);

}

function Menuload(menuvalue)
{
	var APIURL='https://vfseu.mioot.com/admin/BEV/api/';
	if(menuvalue == 1)
	{
		var url ="request_list.php";
		$('#mainForm').attr('action', url);
		document.forms["mainForm"].submit();
	}
	if(menuvalue == 2)
	{
		var url ="upload_photo.php";
		$('#mainForm').attr('action', url);
		document.forms["mainForm"].submit();
	}
	else if(menuvalue == 3)
	{
		var url = APIURL+"Logout/";
		$('#mainForm').attr('action', url);
		document.forms["mainForm"].submit();
	}
	
}

		</script>