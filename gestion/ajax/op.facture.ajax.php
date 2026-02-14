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
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

if(isset($idInfo)){
	$sql_info="SELECT * FROM op_factures 
				WHERE  id=$idInfo";
	$resultat_info=mysql_query($sql_info);
	echo mysql_error();
	if($retour=mysql_fetch_object($resultat_info)){
		$json['nFacture']=$retour->nFacture;
		$json['dateFacture']=$retour->date;
		$json['montantFacture']=$retour->montant;
		}
	die(json_encode($json));
	}
else if(isset($idSupp)){

	/////////////////#############   SUPPRESSION    ##################
		$rs=mysql_query("DELETE FROM op_factures  
					WHERE 
					id=$idSupp ");
	if(!$rs){
		$json["erreur"]='Erreur bd ou auccurence utilisée '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succès!!';
	}
	}
else if(isset($ligneModif) && $ligneModif!=''){
	/////////////////#############   MODIFICATION    ##################
	
	//================================================Modification 
	$rs=mysql_query("UPDATE  op_factures 
	SET nFacture='".addslashes($nFacture)."',	date='".($dateFacture)."',
		montant=$UmontantFA,	idModif='".$_SESSION['util_gda_idUser']."'
			WHERE id=".$ligneModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	//=================================Insertion 
	$rs=mysql_query("INSERT INTO op_factures 
	SET idOP=$idModif, nFacture='".addslashes($nFacture)."',date='".($dateFacture)."',
		montant=$UmontantFA,		idCreate='".$_SESSION['util_gda_idUser']."'");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
