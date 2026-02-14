<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//====================tri
if($_SESSION['util_gda_signataire']=='de'){
	$sql_ent="UPDATE commande
	SET observationDE='".addslashes($observationDE)."'
			WHERE nDocument = '".$idModif."'";
$operation='Observation DE';
}
else if($_SESSION['util_gda_signataire']=='tg'){
	$sql_ent="UPDATE commande
	SET observationTG='".addslashes($observationTG)."'
			WHERE nDocument = '".$idModif."'";
$operation='Observation TG';
}

	$res_ent=mysql_query($sql_ent);

		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		} else {
			traceDocument($idModif,$operation);
			$json['message']='Modification avec succès!';
			die(json_encode($json));
		}

?>