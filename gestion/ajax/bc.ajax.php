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
if(isset($idTerminer) && $idTerminer!=''){
	$sql_ent="UPDATE commande
	SET  terminer='Oui'    
    WHERE nDocument = '".$idTerminer."'";

	$res_ent=mysql_query($sql_ent);
	echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		} else {
			$json['message']='Document ["'.$idTerminer.'"] marqué comme terminé!';
			die(json_encode($json));
		}
    //die(json_encode($json));
}
?>