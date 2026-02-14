<?php
 	// récupération du contenu HTML
	ob_start();
	session_start();

    if (!isset($_SESSION['util_gda_con'])){
        die("Session terminée, veuillez vous reconnectez SVP!!");
        } 

    include('../../includes/config.var.php');
    include('../../includes/config.inc.php');
	//===================includes
	extract($_GET);
 	include($file.'.xls.res.php');
	$content = ob_get_clean();
	
	try
	{
		header("Content-type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=".$file.'_'.date("YmdHi").".csv");
		print $content;
		
		
	}
	catch(HTML2PDF_exception $e) { echo $e; }
	
?>
	
