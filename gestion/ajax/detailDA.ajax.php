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


	$sql_ent="
			
			SELECT DISTINCT s.RS AS societe,bl.dateda,bl.id AS idbl,
			user.nom AS user,bl.refda,bl.objetDem
			,bl.dateValid,bl.idValid,bl.idVP,bl.idSG,bl.idTR,
			case when bl.idVPRefus<>0 THEN 'img/notok.png'  
			WHEN bl.idVP=0 THEN 'img/wait.png' ELSE  'img/ok.png' END AS VP,
			case when  bl.idTRRefus<>0 THEN 'img/notok.png'
			WHEN bl.idTR=0 THEN 'img/wait.png' ELSE  'img/ok.png' END AS TR,
			case when  bl.idSGRefus<>0 THEN 'img/notok.png'  
			WHEN bl.idSG=0 THEN 'img/wait.png' ELSE  'img/ok.png' END AS SG,
			idVPRefus,idSGRefus,idTRRefus
			FROM bl_ent bl 
				JOIN utilisateur user ON user.id=bl.user_creat
				JOIN utilisateur valid  ON valid.id=bl.idValid 
				JOIN societe s ON s.id=bl.idSociete
			WHERE bl.id LIKE '$id'";
	
	//$cnx=new PDO("mysql:host=localhost;dbname=bl","root","");
	$result=$cnx->query($sql_ent);
	$json =$result->fetchall();
	//$json['lignes']=$result_det->fetchall();
	
	

echo(json_encode($json));
?>