<?php
ob_start();
session_start();
//===================includes
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
include('../../includes/chifrenlettre.inc.php');
extract($_GET);
include($fichier.'.res.php');
$content = ob_get_clean();
include('../../includes/fpdfhtml/html2pdf.class.php');
try
{
	$html2pdf = new HTML2PDF('P','A4','fr', true, 'UTF-8', array(20, 5, 20, 5));
	$html2pdf->pdf->SetDisplayMode('fullpage');	
	$html2pdf->writeHTML($content, isset($_GET['vuehtml']));
	ob_end_clean();
	$html2pdf->Output($idModif.'_'.date("d").date("m").date("Y").'.pdf');
}
catch(HTML2PDF_exception $e) { echo $e; }
?>

