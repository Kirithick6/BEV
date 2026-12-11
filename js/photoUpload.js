var resolutionImage = "";

var myImage;
var isUpload = 0;
var rotateNode;
var rotateTextNode;
var zoomNode;
var zoomTextNode;
var fileName="";


$(function(){
  
	
	
});

function onChangeUpload(file)
{
	var str = "Upload " + file;	
	$("#lblUpload").html(str);
}

function chkBFSubmission()
{
	
	var resImg = "";
	resImg = $("#resultImage").attr("src");	
	
	if(resImg == "" || resImg == undefined)
	{
		alert("Upload Image");
		return false;
	}		
	
	$("#spanChk1").hide();
	if($('#Chk1').is(':checked'))
	{
		$("#spanChk1").hide();
		return true;
	}
	else
	{
		$("#spanChk1").show();
		return false;
	}
	return true;
}
function SubmitValues()
{
	var imgStr = "";
	imgStr = $("#resultImage").attr("src");	
	
	var obj = {
		session_id: sessionId,
		session_token: sessionToken,
		image_str: imgStr
		
	}
	var Parameter = JSON.stringify(obj);
	$("#btnContinue").prop('disabled', true);
	
	FormSubmission(Parameter);
	
}
function DownloadImage()
{
	   var NewTicketFileName = $("#imgCrop")[0].files[0];
	   
}
function ValidateXSS(aInput, errorField)
{
    var reg = /[<|>()'"\*;:={}]/g;
	var DefaultMsg = "alert_invalid ";
    if (aInput != "" && reg.test(aInput)) {
        alert(DefaultMsg + errorField + ".");
        return false;
    }
    else {
        return true;
    }
}
function ShowFileUpload(id) 
{
	currentId = id;
    
    var str = "";

    str += '<input type="file" name="file" id ="NewTicketFileInput" onchange="OnNewTicketSubmit()" style="display:none;"  />';

    str += '<input type="button" value="Upload File 2" class="btn-primary2" onclick="ShowFileUpload()" />';
    
    str += '<input type="hidden" name="locations" value="downloads" />';
    str += '<input type="hidden" name="tab" value="newticket" />';
	
	str += '<input type="hidden" name="session_id" value="'+ SessionId+'" />';
	str += '<input type="hidden" name="session_token" value="'+ sessionToken+'" />';

    var divObj = document.getElementById("NewTicketUploadFile");
    divObj.innerHTML = str;
    document.getElementById("NewTicketFileInput").click();
}
function OnNewTicketSubmit() 
{	
	ShowLoading();
    var NewTicketFileName = $("#NewTicketFileInput")[0].files[0];
    var fileName = NewTicketFileName.name;
	
    if (!CheckUploadFileExtn(fileName)) 
    {
        HideLoading();
		var msg = "Invalid File Format !" + "\n" + "Allowed Formats are .jpg|.jpeg|.bmp|.gif|.png";
		alert(msg);
    }
    else
    {
		DoNewTicketSubmit();
    }
}
function CheckUploadFileExtn(obj) 
{	
    //var Extn =  /(.pdf)$/i;
	var Extn = /(.jpg|.jpeg|.bmp|.gif|.png)$/i;
	
    if (obj) {
        if (Extn.test(obj)) {
            return true;
        } else {
            return false;
        }
    } else {
        return true;
    }
}
function DoNewTicketSubmit() 
{
    document.forms["form1"].submit();
}
function NewTicketAttachment(response)
{
	if(response.return.status == 1)
	{
		UploadFile(response.return.imageData);
	}
}
function CheckUploadFileExtn(obj) 
{
    var Extn =  /(.jpg|.jpeg)$/i;
	
    if (obj) {
        if (Extn.test(obj)) {
            return true;
        } else {
            return false;
        }
    } else {
        return true;
    }
}
function loadFile(event)
{
	var UploadFileName = event.target.files[0];
	var fileName = UploadFileName.name;
	if (CheckUploadFileExtn(fileName))
	{
	$("#divBtnCropped").show();
	if(isUpload == 0)
	{
		 rotateNode = document.createElement("p");
       rotateTextNode = document.createTextNode("Rotate Slider");
      rotateNode.appendChild(rotateTextNode);

      setTimeout(() => {
        document.querySelector('.cropme-rotation-slider').appendChild(rotateNode)
      }, 100);

       zoomNode = document.createElement("p");
       zoomTextNode = document.createTextNode("Zoom Slider");
      zoomNode.appendChild(zoomTextNode);

      setTimeout(() => {
        document.querySelector('.cropme-slider').appendChild(zoomTextNode)
      }, 100);
	  
		myImage = $('#myImage').cropme();
	}

     myImage.cropme('reload', {
        zoom: {
          slider: true
        },
        rotation: {
          slider: true,
          position: 'right'
        },
        container: {
          width: 700,
          height: 700
        },
        viewport: {
          width: 413,
          height: 531,
          border: {
            enable: true,
            width: 2,
            color: '#fff'
          }
        }
      });
	  
	  myImage.cropme('bind', {
        url: URL.createObjectURL(event.target.files[0])
      })
	  
	   /*document.getElementById('cropImage').addEventListener('click', function () {
        myImage.cropme('crop', {
          type: 'base64',
          width: 600
        }).then(function (output) {
          resultContainer.src = output
        });
      })*/
		
		
	  myImage.cropme('rotate', 180);
	  isUpload = 1;
	}
	else
	{
		alert("Invalid File Format !");
	}
}
function UploadFile(data)
{  
	 
	HideLoading();
	$("#divBtnCropped").show();
	var str = "data:image/jpg;base64," + data;
	if(isUpload == 0)
	{
		 rotateNode = document.createElement("p");
       rotateTextNode = document.createTextNode("Rotate Slider");
      rotateNode.appendChild(rotateTextNode);

      setTimeout(() => {
        document.querySelector('.cropme-rotation-slider').appendChild(rotateNode)
      }, 100);

       zoomNode = document.createElement("p");
       zoomTextNode = document.createTextNode("Zoom Slider");
      zoomNode.appendChild(zoomTextNode);

      setTimeout(() => {
        document.querySelector('.cropme-slider').appendChild(zoomTextNode)
      }, 100);
	  
		myImage = $('#myImage').cropme();
	}

     myImage.cropme('reload', {
        zoom: {
          slider: true
        },
        rotation: {
          slider: true,
          position: 'right'
        },
        container: {
          width: 700,
          height: 700
        },
        viewport: {
          width: 413,
          height: 531,
          border: {
            enable: true,
            width: 2,
            color: '#fff'
          }
        }
      });
	  
	  myImage.cropme('bind', {
        url: str
      })
	  
	  myImage.cropme('rotate', 180);
	  isUpload = 1;
}

function GetCroppedImage()
{
	var imgStr = "";
	//var resultContainer = document.querySelector('#resultImage');
	
        myImage.cropme('crop', {
          type: 'base64',
		  width: 413
        }).then(function (output) {          
		  PreviewProcess(output);
        });	
}
function LoadWatermarkImage(data)
{
	var str = "data:image/jpg;base64," + data;
	var resultContainer = document.querySelector('#resultImage');
	
        myImage.cropme('crop', {
          type: 'base64'
        }).then(function (output) {
			resultContainer.src = str
        });	
	HideLoading();
	
	$("#divContinue").show();		
}

function GetCroppedImage1()
{
	var resultContainer = document.querySelector('#resultImage');
	
        myImage.cropme('crop', {
          type: 'base64'
        }).then(function (output) {
			
          resultContainer.src = output
		  $('#resultImage').watermark({
            text: 'VFS Global',
            textWidth: 60,
            textSize: 10
          });
        });
		
		$("#divContinue").show();
}
function ShowLoading()
{
	var loader=	$('#loader');
	loader.show();
}
function HideLoading()
{	
	var loader=	$('#loader');
	loader.hide();
}
function dwnladImg()
{
	var url = "https://vfseu.mioot.com/admin/BEV/ImageDownload/?docName='" + fileName + "'";
	window.open(url);
	Menuload(2);
}