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
//================================================Suppression 
	$sel=mysql_query("SELECT fichier FROM documents_contrat  
					WHERE id=$idSupp
					");
	if($ret=mysql_fetch_object($sel)){
		if(unlink("../../data/documents/contrat/".$ret->fichier)){
			$json['message1']='OKI';
			}
		}
	//================================================Suppression 
	$rs=mysql_query("DELETE FROM documents_contrat  
					WHERE id=$idSupp
					");
	if(!$rs){
		$json["erreur"]='Erreur bd : '.mysql_error();
	}else{
		$json['message']='Suppression effectuée avec succés!!';
	}
	}	
		
echo(json_encode($json));
?>
