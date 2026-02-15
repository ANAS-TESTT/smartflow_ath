<?php
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin:*');
include("../includes/pagination.class.php");
//=============================Tableau json
$json=array();
//=============================
if(!isset($page) || $page=='') $page=1;
//===============================Session morte
//==============================Extraire les variables du post
extract($_GET); 

//==============================Config connexion  a la base de données
include('../includes/config.inc.php');

	$sql_detail="
			SELECT DISTINCT bld.*,s.RS AS societe,bl.dateda,
			bl.id AS idbl,user.nom AS user,bl.refda,bl.objetDem,
			qte*pu AS total,bl.dateValid,bl.idValid,bl.idVP,bl.idSG,bl.idTR,
			idVPRefus,idSGRefus,idTRRefus
			FROM bl_ent bl LEFT JOIN bl_detail bld ON bl.id=bld.idDA
				JOIN utilisateur user ON user.id=bl.user_creat
				JOIN utilisateur valid  ON valid.id=bl.idValid 
				JOIN societe s ON s.id=bl.idSociete
			WHERE bld.idDA LIKE '$id'
			ORDER BY id;
				
	";
	
	$result_det=$cnx->query($sql_detail);
	$json=$result_det->fetchall();
	
	

echo(json_encode($json));
?>