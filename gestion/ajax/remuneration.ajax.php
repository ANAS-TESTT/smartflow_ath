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
	$sql_info="SELECT ir AS irRum,montantBrut,montantBrut*ir/100 AS remMontantIR  ,
	montantBrut-(montantBrut*ir/100) AS remMontantNet
	 FROM remunerations 
				WHERE 
					id=$idLigne";
	$resultat_info=mysql_query($sql_info);
	if($retour=mysql_fetch_object($resultat_info)){
		$json['montantBrutRem']=$retour->montantBrut;
		$json['irRum']=$retour->irRum;
		$json['remMontantIR']=$retour->remMontantIR;
		$json['remMontantNet']=$retour->remMontantNet;
		}
	die(json_encode($json));
	}
else if(isset($idSupp)){

	/////////////////#############   SUPPRESSION    ##################
		$rs=mysql_query("DELETE FROM remunerations  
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
	$rs=mysql_query("UPDATE  remunerations 
	SET montantBrut=".($montantBrutRem).",	ir=".($irRum).",
			idModif='".$_SESSION['util_gda_idUser']."',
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
	$rs=mysql_query("INSERT INTO remunerations 
	SET idOrdre=$idModif,montantBrut=".($montantBrutRem).",	ir=".($irRum).",
		idCreate='".$_SESSION['util_gda_idUser']."',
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
