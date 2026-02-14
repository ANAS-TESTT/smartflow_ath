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

if(isset($idSupp)){
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_smart_fifm_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM type_contrat  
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
	$rs=mysql_query("UPDATE type_contrat 
	SET nomContrat='".addslashes($UnomContrat)."', signataire_1='".addslashes($Usignataire_a)."', 
	signataire_2='".addslashes($Usignataire_b)."',fichier='".addslashes($Ufait_a)."',
	fonction_1='".addslashes($Ufonction_a)."',fonction_2='".addslashes($Ufonction_b)."',
	 idModif=".$_SESSION['util_gda_idUser'].",	
	 dateModif='".date('Y-m-d')."',	heureModif='".date('H:i')."'
	WHERE id=".$idModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{

	
	$rs=mysql_query("INSERT INTO  type_contrat 
	SET nomContrat='".addslashes($UnomContrat)."', signataire_1='".addslashes($Usignataire_a)."', 
	signataire_2='".addslashes($Usignataire_b)."',fichier='".addslashes($Ufait_a)."',
	fonction_1='".addslashes($Ufonction_a)."',fonction_2='".addslashes($Ufonction_b)."',
	 idCreate=".$_SESSION['util_gda_idUser'].",
	 dateCreate='".date('Y-m-d')."',	heureCreate='".date('H:i')."'
	");
	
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
