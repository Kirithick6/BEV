function Menuload(menuvalue)
		{
			
			if(menuvalue == 1)
			{
				var url ="upload_photo.php";
				$('#mainForm').attr('action', url);
				document.forms["mainForm"].submit();
			}
			
			else if(menuvalue == 2)
			{
				var url ="request_listt.php";
				$('#mainForm').attr('action', url);
				document.forms["mainForm"].submit();
			}

			else if(menuvalue == 3)
			{
				var url ="logout.php";
				$('#mainForm').attr('action', url);
				document.forms["mainForm"].submit();
			}
			
		}