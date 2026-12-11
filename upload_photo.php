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
	  <li><a href="#" onclick="Menuload(1)">Request List</a></li>
	  <li><a href="#"onclick="Menuload(2)" >Upload Photo</a></li>
	  <li><a href="#" onclick="Menuload(3)">Log Out</a></li>
	 </ul>
	<div id="loadData" style="margin-top:50px !important;"></div>
</body>
</html>
<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="css/bootstrap.min.css">	
<link type="text/css" rel="stylesheet" href="css/base.css"> 
<link type="text/css" rel="stylesheet" href="css/styles.css"> 
<link type="text/css" rel="stylesheet" href="css/cropme.min.css">	

<script src='js/jquery.min.js'></script>  
<script type="text/javascript" src="js/photoUpload.js"></script>
<script type="text/javascript" src="js/services.js"></script> 
<script src="js/cropme.js"></script>
<script>
	function LoadOnce() 
	{ 
		window.location.reload(); 
	} 
</script>

<? 
	//ini_set("display_errors",1);
	//include_once("header.php");
	include_once("cryptojs-aes.php");
	include_once("utils.php");
	//include_once("dbconAdmin.php");
	include_once("DBProcess/DBConnection.php");
	include_once("DBProcess/DBActions.php");
	include_once("DBProcess/DBQueries.php");

	include_once("dbQuery.php");
	$PASSWORD1 = "QHOOA9v96nJ6fFPp";
	
	//$link = GetDBConnection();
	$dbConn = GetPDOConnection();
	
	//global $Globaluserid;
	global $Globalsessionid;
	global $Globalsessiontoken;
	
	$error_msg='';
	$message="";
	
	//$Globaluserid=isset($_POST["Globaluserid"])?(int)$_POST["Globaluserid"]:0;
	$Globalsessionid=isset($_POST["Globalsessionid"])?(int)XSSFilter($_POST["Globalsessionid"]):0;
	$Globalsessiontoken=isset($_POST["Globalsessiontoken"])? XSSFilter($_POST["Globalsessiontoken"]):"";

	//print_r($_POST);;

	if(count($_POST)==0){
		header('Location: https://vfseu.mioot.com/admin/BEV/');
		exit();	
	}
	
	if((isset($_POST["Globalsessionid"]))&&(isset($_POST["Globalsessiontoken"])))
	{
		// //$TempResult = GetDBData($link,GetSession($Globalsessionid,$Globalsessiontoken));
		// $Query=GetSession_Prepared();
		// $QParam_Temp=array();
		// $QParam_Temp[":TmSessionID"]=$Globalsessionid;
		// $QParam_Temp[":TempSesstoken"]=$Globalsessiontoken;
		// $TempResult=ExcuteReader($dbConn,$Query,$QParam_Temp);
	
		// if (count($TempResult)==0)
		// {
			
		// 	header("Location:index.php?id=5");
		// 	exit;
		// }
		// //mysqli_close($link);
		// $dbConn = NULL;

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

	}

	
	

?>


<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="css/default1.css">
<link rel="stylesheet" href="css/default_calendar.css">

 <script src='js/bootstrap.min.js'></script>
 <form id="mainForm" name="mainForm" action="" method="post" enctype="multipart/form-data"> 
		<input type="hidden"  id="Globaluserid" name="Globaluserid" value="<?php echo $Globaluserid; ?>">
		<input type="hidden"  id="Globalsessionid" name="Globalsessionid" value="<?php echo $Globalsessionid; ?>">
		<input type="hidden"  id="Globalsessiontoken" name="Globalsessiontoken" value="<?php echo $Globalsessiontoken; ?>">
  </form>	
<table width="99%" border="0" align="center" cellpadding="0" cellspacing="0">
	<tbody>
	<tr>
      <div class="popup-wrapper container d-flex">
     <div class="form-body row justify-content-center">
       <div class="popup-form form-border">
        <div id="fullform" class="popup-cont-form fullform">	
		<form id="form1" autocomplete="off" method="post" name="form1" enctype="multipart/form-data" target="upload_target" method="POST" >
		<div id="NewTicketUploadFile" name="NewTicketUploadFile" style="display:none">File Browse1</div>
		
		<div>
               <span id="finalMsg1"></span>
        </div>
	    <div class="example" id="lower-right"></div>
	    <div id="divMainForm" class="popup-cont-form" style="padding-top: 0px;padding-bottom: 0px;">
            <div class="form-group row" id="InsDiv">
			<div class="col-sm-12">
				  <span style="color:red;">
				  <!--To ensure that the photographs meet the specified requirements, please adhere to the photo upload guidelines. You can use a high-resolution camera to capture the photograph and upload it.-->
				  <br/><br/>
				  <b>File requirements:</b>
				  <br/>
				  1.Minimum image dimensions: 130x200 pixels
				  <br/>
				  2.Maximum image dimensions: 10000x10000 pixels
				  <br/>
				  3.Acceptable file formats: .JPG, .JPEG

				  </span>
			</div>
			</div>
				<div class="form-group row" id="photoDiv">
					<div class="form-group row" >
						<label class="col-sm-12 col-form-label">Upload Photo</label>
						<div class="form-group col-md-4" style="margin-right: -138px;">
							<input type="file"  accept="image/*" name="image" id="file"  onchange="loadFile(event)">
						</div>
					</div>
					<div class="form-group row" style="font-size: 16px; color: #666666;margin-bottom: .5rem;margin-top: 0px;font-weight: 600;padding-top: 30px;" >
						<h5>You can zoom in / out using the zoom bar and move the picture to fit the required image in the selection area.</h5>
					</div>
				</div>
				
				<div id="myImage"></div>
				
				<div class="form-group row" id="cropMeContainer" > 
					<img id="resultImage"/>	
                </div>
				
				
				
				<div id="divBtnCropped" class="form-group row" style="display:none;padding-top: 30px;" >                    
                    <div class="form-group col-md-4" style="margin-right: -138px;">
                        <input type="button" class="btn1" value="Process and Preview" onclick="GetCroppedImage()"/>
                    </div>
                </div>
				
			</div>
			<div id="divDownload" class="frm-button" style="text-align: center;margin-top: 20px;display:none;">
					<input type="button" value="Download Image" class="btn1" id="btnDwnlad" onClick="dwnladImg()">        
			</div>
		</form>
		
		</div>
	    </div>
	   </div>
	 </div>
    </tr>
    </tbody></table>
	<script>
	function Menuload(menuvalue)
	{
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
	var sessionId=<?php echo json_encode($Globalsessionid); ?>;
	var sessionTkn=<?php echo json_encode($Globalsessiontoken); ?>;
	</script>
	
	