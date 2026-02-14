<?php 

ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json

$json=array();

//==============================Config connexion  a la base de données

include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//===============================Session morte

if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 

if(isset($idModif) && isset($idZone)){
	$rs_check = mysql_query("SELECT * FROM grille_tarifaire 
							WHERE idCategorie = $idModif AND idZone =$idZone
		");
	
	if($util = mysql_fetch_object($rs_check)){
		$rs_update = mysql_query("UPDATE grille_tarifaire SET  petit_dej='$pet_dej',dej='$dej',
		diner='$dinner', indem_avec_pec='$indem_avec_pec',indem_depl_sans_pec='$indem_depl_sans_pec'
		WHERE idCategorie = '$idModif' AND idZone='$idZone'
		");
		if(!$rs_update){
		$json["erreur"]='Erreur bd : '.mysql_error();
		}else{
			$json['message']='Opération effectuée avec succès!!';
		}
	}else{
		$rs_insert = mysql_query("INSERT INTO grille_tarifaire SET idCategorie = '$idModif',idZone='$idZone' , petit_dej='$pet_dej',dej='$dej',
		diner='$dinner', indem_avec_pec='$indem_avec_pec',indem_depl_sans_pec='$indem_depl_sans_pec'
		
		");
		if(!$rs_insert){
		$json["erreur"]='Erreur bd : '.mysql_error();
		}else{
			$json['message']='Opération effectuée avec succès!!';
		}
		
	}
	
}

echo json_encode($json);


?>