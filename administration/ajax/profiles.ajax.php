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
	$verif=verif(array('utilisateur'),'profile',$idSupp);
	if($verif!=''){
		$json["erreur"]=$verif;
		die(json_encode($json));
		}
	//================================================Suppression casting
	$rs=mysql_query("DELETE FROM profile  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuee avec succe!!';
	}
	}
else if(isset($idModif) && $idModif!=''){
	
	//================================================Modification user
	$rs=mysql_query("UPDATE profile 
	SET nomProfile='".$Unom."',observation='$Uobservation'
	WHERE id=".$idModif."");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectue avec succe!!';
	}
	}
else{

	//=================================Insertion user
	$rs=mysql_query("INSERT INTO profile 
	(nomProfile,observation) values('".$Unom."','$Uobservation')
	");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_errno();
	}else{
		$json['message']='Insertion effectue avec succe!!';
	}
	}
echo(json_encode($json));
?>
