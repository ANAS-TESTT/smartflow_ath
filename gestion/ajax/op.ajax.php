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
	//======================verification utilisation occurence
	//=======================Tracabilite
	//traceUtilisateur($_SESSION['util_gda_idUser'],'suppression','contrat',$idSupp,array('nomContrat'),'id');
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM ordre_paiement  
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
	//traceUtilisateur($_SESSION['util_gda_idUser'],'modification','contrat',$idModif,NULL,'id');
	//================================================Modification perso
	$sql="UPDATE ordre_paiement 
	SET `reference`='',`date`='$Udate',
	`supportEngagement`='".addslashes($Usupport)."',`nSupportEngagement`='".addslashes($UnSupportEngagement)."',
	`modeReglement`='".addslashes($UmodeReglement)."',`nReglement`='".addslashes($UnReglement)."',
	`idFrs`='$Ufrs',`montant`='$Umontant',
	`idDevise`='$Udevise',`objetDepense`='".addslashes($UobjetDepense)."',
	`devis`='$Udevis',`nDevis`='".addslashes($UnDevis)."',`da`='$Uda',`nDA`='".addslashes($UnDA)."',
	`bc`='$Ubc',`nBC`='".addslashes($UnBC)."',`br`='$Ubr',`nBR`='".addslashes($UnBR)."',
	 idModif=".$_SESSION['util_gda_idUser']."
	WHERE id=".$idModif." ";
	//echo $sql;
	$rs=mysql_query($sql);

	$json["idModif"]=$idModif;

	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectuée avec succès!!';
	}
	}
else{
	
	$rs=mysql_query("INSERT INTO  ordre_paiement 
	SET `reference`='',`date`='$Udate',`supportEngagement`='".addslashes($Usupport)."',
	`modeReglement`='".addslashes($UmodeReglement)."',`nReglement`='".addslashes($UnReglement)."',
	`idFrs`='$Ufrs',`nSupportEngagement`='".addslashes($UnSupportEngagement)."',`montant`='$Umontant',
	`idDevise`='$Udevise',`objetDepense`='".addslashes($UobjetDepense)."',
	`devis`='$Udevis',`nDevis`='".addslashes($UnDevis)."',`da`='$Uda',`nDA`='".addslashes($UnDA)."',
	`bc`='$Ubc',`nBC`='".addslashes($UnBC)."',`br`='$Ubr',`nBR`='".addslashes($UnBR)."',
	 idCreate=".$_SESSION['util_gda_idUser']."");
	$json["idModif"]=mysql_insert_id();
	//=======================Tracabilite
	
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Insertion effectuée avec succès!!';
	}
	}
echo(json_encode($json));
?>
