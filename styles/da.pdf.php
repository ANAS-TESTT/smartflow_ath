<?php

 	// récupération du contenu HTML

	ob_start();

	session_start();

	//===================includes

	include('includes/config.inc.php');

 	include('da.res.php');

	$content = ob_get_clean();

	// conversion HTML => PDF

	require_once(dirname(__FILE__).'/includes/fpdfhtml/html2pdf.class.php');

	try

	{

		$html2pdf = new HTML2PDF('P','A4','fr', false, 'ISO-8859-15', array(5, 5, 5, 5));

		//$html2pdf->pdf->SetDisplayMode('fullpage');		

		$html2pdf->writeHTML($content, isset($_GET['vuehtml']));
		ob_end_clean();
		$html2pdf->Output('da_'.date("d").date("m").date("Y").'.pdf');

	}

	catch(HTML2PDF_exception $e) { echo $e; }

?>

