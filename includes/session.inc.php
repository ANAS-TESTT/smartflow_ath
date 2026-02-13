<?php
ob_start();
session_start();
if(!isset($_SESSION['util_gda_con'])){
	//$_SESSION['ERROR_SESSION']="Session terminée!! Veuillez vous reconnectez S.V.P!!";
	header('location:login.php?id=0');
	}

	

?>