<?php

ob_start();

session_start();
header('Content-Type: application/json; charset=UTF-8');


//=============================Tableau json

$json=array();


//==============================Extraire les variables du post

extract($_POST); 

//==============================Config connexion  a la base de données

include('../includes/config.inc.php');

//==============================Récupérer la liste des codebudget de Sage 

	$req_select_temp="select Lib, Code from dbo.test ";
	$res_liste=odbc_exec($con_odbc,$req_select_temp);
	while($table=odbc_fetch_object($res_liste)){
	$req_update_enum=" UPDATE F_ENUMLIBRECIAL
					   SET El_intitule= '".$table->Lib."' where El_intitule = '".$table->Code."'";
	$res=odbc_exec($con_odbc,$req_update_enum);
	$json['erreur']="\n".mysql_error();
	}
	
	
	$json['msg']= "Modification des codes budget effectuée avec succès ";
echo(json_encode($json));

?>