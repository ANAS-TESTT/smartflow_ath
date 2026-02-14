<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]="Session terminée, veuillez vous reconnectez SVP!!";
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

if(isset($idInfo)){
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs=mysql_query("SELECT * FROM edition  
					WHERE id='$idInfo'");
	echo mysql_error();
	$data=mysql_fetch_object($rs);
	exit(json_encode($data));
	}
else 
if(isset($idSupp)){
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	$verif=verif(array('contratcontractuel'),'idEdition',$idSupp);
	die($verif);
	if($verif!=''){
		$json["erreur"]=$verif;
		die(json_encode($json));
		}
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM edition  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
		
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'modification','contrat',$idModif,NULL,'id');	
	
	//================================================Modification perso
	$rs=mysql_query("UPDATE edition 
	SET 
	`designation`='".addslashes($Udesignation)."',
	`edition1`='$Uedition1',
	`event1`='".addslashes($Ucoupe1)."',
	`edition2`='$Uedition2',
	`event2`='".addslashes($Ucoupe2)."',
	`lieu`='".addslashes($Ulieu)."',
	`date_debut`='$Udate_debut',
	`date_fin`='$Udate_fin',
	`annee`='$Uannee'
	WHERE id=".$idModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{

	
	$rs=mysql_query("INSERT INTO   edition 
	SET 
	`designation`='".addslashes($Udesignation)."',
	`edition1`='$Uedition1',
	`event1`='".addslashes($Ucoupe1)."',
	`edition2`='$Uedition2',
	`event2`='".addslashes($Ucoupe2)."',
	`lieu`='".addslashes($Ulieu)."',
	`date_debut`='$Udate_debut',
	`date_fin`='$Udate_fin',
	`annee`='$Uannee'");
	
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'ajout','contrat',mysql_insert_id(),NULL,'id');
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
