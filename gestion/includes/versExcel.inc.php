<?php
 	// récupération du contenu HTML
	ob_start();
	session_start();
	//===================
	extract($_GET);
	//===================includes
	include('config.inc.php'); 
	header("Content-type: application/vnd.ms-excel");
	header("Content-Disposition: attachment; filename=".$filename.'.xls');
	include($file.'.res.xls.php');
	$content = ob_get_clean();
try
	{
		
	print  $content ;
		
	}
	catch(HTML2PDF_exception $e) { echo $e; }
?>