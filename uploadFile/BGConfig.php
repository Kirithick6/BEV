<?php
		
		define("COMMONUTILS_PATH", "/var/www/html/vfseu_mioot/globalAPIs/BGRemover/");
		set_include_path(COMMONUTILS_PATH);
		
		include("config.php");
		include("apiCall.php");
		include("removerFns/XSSFilter.php");
		include("removerFns/processFns.php");
		include("removerFns/BGSetToImage.php");
		
		
		
		define("UimageURL","https://vfseu.mioot.com/admin/BEV/tempImage/");
		
		define("LImgPath","/var/www/html/vfseu_mioot/admin/BEV/tempImage/");
		
		$returnArr=array();
		$errMessage="";
		$fileName="";
		
	
		
		
?>
