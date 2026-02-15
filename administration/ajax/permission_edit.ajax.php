<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
//=============================Tableau json
$json=array();
//===============================Session morte
if (!isset($_SESSION['util_gda_con'])){
	$json["erreur"]='Session terminée !!';
	die(json_encode($json));
	} 
//==============================Extraire les variables du post
extract($_POST); 

//==============================Config connexion  a la base de données
include('../../includes/config.var.php');
include('../../includes/config.inc.php');
//==============================con tmp

if($ch=='false'){
	//die('ssssssssssssss');
	//================================================Suppression droit
	$rs=mysql_query("DELETE FROM profilePage  
					WHERE pageId=$id AND profileId=$profile
					");
	$nb=mysql_affected_rows();
	if(!$nb){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Droit retiré avec succès!!';
	}
	}
else if(isset($access)){
	$id=str_replace('perm','',$id);
	//================================================Modification user
	$rs=mysql_query("UPDATE profilePage 
	SET typePermission=".$access."
	WHERE pageId=$id AND profileId=$profile");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Modification effectue avec succes!!';
	}
	}
else{

	//=================================Insertion user
	$rs=mysql_query("INSERT INTO profilePage(pageId,profileId,typePermission) 
	values ($id,$profile,0)
	");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Droit ajouté avec succès!!';
	}
	}
echo(json_encode($json));
?>
