<?php
ob_start();
session_start();
header('Content-Type: application/json; charset=UTF-8');
extract($_POST);
include("../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================

//==============================Config connexion  a la base de données
include('../includes/config.inc.php');

//=========== societe filtre
$sql="SELECT * FROM contrat WHERE id='".$contrat."'";
//die($sql);
$sql_nbre=mysql_query($sql);
		///=======================Afficher les 
 if($c=mysql_fetch_object($sql_nbre))
	  {
	$json["support"]=$c->designation;	
	$json["date_contrat"]=$c->date;	
	$json["montantBrut"]=$c->mnt_total;	
	$json["ir"]=$c->ir;	
	$json["montantIR"]=$c->mnt_total*($c->ir/100);
	$json["montantNet"]=$c->mnt_total-$json["montantIR"];
	$json["entite"]=$c->entite_concerne;
	$json["type_engagement"]=$c->type_engagement;
	  	
		}
		

echo(json_encode($json));
?>