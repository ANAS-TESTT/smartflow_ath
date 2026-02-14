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
if(isset($demandeD) && $demandeD!=''){
	$sql_ent="UPDATE demandevisa
	SET  signer='Non' ,dateSigner=null   
    WHERE id = '".$demandeD."'";

	$res_ent=mysql_query($sql_ent);
echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		} else {
			traceDocument($demandeD,'Dévalidation','tracedemande');
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
    
}
?>