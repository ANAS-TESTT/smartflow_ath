<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
extract($_POST);		
//===devalidation BC
if(isset($doc) && isset($idModif)){
	if($doc=='da'){
		$sql_ent="UPDATE `bl_ent` SET termine='Non',
		`idSignerDE`=0,`dateSignerDE`='0000-00-00 00:00:00',`ipSignerDE`='',`statut`='signerRP' WHERE id='$idModif'";
		//die($sql_ent);
		$res_ent=mysql_query($sql_ent);
		echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		}else{
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
	}
	
	if($doc=='contrat'){
		$sql_ent="UPDATE `contratcontractuel` SET 
		`dateSignerDE`='0000-00-00 00:00:00',`ipSignerDE`='',`signerDE`='Non' WHERE id='$idModif'";
		//die($sql_ent);
		$res_ent=mysql_query($sql_ent);
		echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		}else{
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
	}
	
	if($doc=='bc'){
		$sql_ent="UPDATE `commande` SET terminer='Non',etat='signerTG',
		`idSignerDE`=0,`dateSignerDE`='0000-00-00 00:00:00',`ipSignerDE`='' WHERE nDocument='$idModif'";
		//die($sql_ent);
		$res_ent=mysql_query($sql_ent);
		echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		}else{
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
	}
	
	if($doc=='om'){
		$sql_ent="UPDATE `ordre_mission` SET validDe='0',statut='Valide RA',
		`idValidDe`=0,`dateValidDe`='0000-00-00 00:00:00' WHERE id='$idModif'";
		//die($sql_ent);
		$res_ent=mysql_query($sql_ent);
		echo mysql_error();
		if(!$res_ent) {
		   $json['erreur']='Erreur : '. mysql_error();
			die(json_encode($json));
		}else{
			$json['message']='Dévalidation effectuée avec succès!';
			die(json_encode($json));
		}
	}
	
}
		
?>

