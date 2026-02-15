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
$sql="SELECT * FROM contrat WHERE idFrs='".$frs."'";
//die($sql);
$sql_nbre=mysql_query($sql);
$liste='<option></option>';	
		///=======================Afficher les 
 while($c=mysql_fetch_object($sql_nbre))
	  {
		
	  $liste.='<option value="'.$c->id.'" >'.$c->designation.'</option>';
	  	
		}
//======================================================Envoyer les lignes trouvées
	$json['liste']=$liste;

echo(json_encode($json));
?>