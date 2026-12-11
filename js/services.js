var PreviewProcessURL = "uploadFile/";
var APIURL='https://vfseu.mioot.com/admin/BEV/api/';
function PreviewProcess(str)
{	
	//ShowLoading();
	var chkObj = {sessionId:sessionId,sessionToken:sessionTkn,image_str: str }
	console.log(JSON.stringify(chkObj));
    var chkParameter =  JSON.stringify(chkObj);
    $.ajax({
        url: PreviewProcessURL,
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
			if(data.status == 1)
			{
				LoadWatermarkImage(data.imageStr);
				fileName=data.fileName;
				//$("#divMainForm").html('');
				$("#divBtnCropped").hide();
				$("#InsDiv").hide();
				$("#photoDiv").hide();
				$("#myImage").hide();
				$("#divDownload").show();
			}			
        }
    });
}