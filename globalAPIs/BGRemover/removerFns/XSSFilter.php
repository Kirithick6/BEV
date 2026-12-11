<?php
		
	function XSSFilter($string1)
	{ 
		$search = array("<", '>', '&lt;','&gt;','&#x3C;','&#x3E;',"'","&apos;","&#x27;","(",")","%");
		$replace = '';
			
		return str_replace($search, $replace, $string1);
	}

		
?>