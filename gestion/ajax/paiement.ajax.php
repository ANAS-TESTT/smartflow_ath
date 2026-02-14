<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="1";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 

//==============================Config connexion  a la base de données
include('../includes/config.inc.php');
//==============================con tmp

if(isset($info)){
	$sql_info="SELECT* FROM paiement_effectue 
				WHERE 
					id=$idLigne";
	$resultat_info=mysql_query($sql_info);
	if($retour=mysql_fetch_object($resultat_info)){
		$json['nOperation']=$retour->nOperation;
		$json['refReglement']=$retour->refReglement;
		$json['regMontant']=$retour->regMontant;
		}
	die(json_encode($json));
	}
else if(isset($idSupp)){

	/////////////////#############   SUPPRESSION    ##################
		$rs=mysql_query("DELETE FROM paiement_effectue  
					WHERE 
					id=$idSupp ");
	if(!$rs){
		$json["erreur"]='Erreur bd ou auccurence utilisée '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succès!!';
	}
	}
else if(isset($idLigneModif) && $idLigneModif!=''){
	/////////////////#############   MODIFICATION    ##################
	
	//================================================Modification 
	$rs=mysql_query("UPDATE  paiement_effectue 
	SET nOperation='".addslashes($nOperation)."',	refReglement='".addslashes($refReglement)."',
		regMontant=$regMontant,	idModif='".$_SESSION['util_gda_idUser']."',
			dateModif='".date('Y-m-d')."',	heureModif='".date('H:i')."'
			WHERE id=".$idLigneModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	//=================================Insertion 
	$rs=mysql_query("INSERT INTO paiement_effectue 
	SET idOrdre=$idModif,nOperation='".addslashes($nOperation)."',	refReglement='".addslashes($refReglement)."',
		regMontant=$regMontant,	idCreate='".$_SESSION['util_gda_idUser']."',
			dateCreate='".date('Y-m-d')."',	heureCreate='".date('H:i')."'
	");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
